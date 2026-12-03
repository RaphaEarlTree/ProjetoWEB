<?php
/**
 * Funções usadas em todas as páginas.
 */

session_start();

require_once __DIR__ . "/conexao.php";

// Valor mínimo para o frete sair de graça
define("FRETE_GRATIS", 1500.00);

/* ============================================================
   FORMATAÇÃO
   ============================================================ */

// Escapa o texto antes de mostrar na tela (evita problemas com HTML)
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, "UTF-8");
}

// 129.9 -> "R$ 129,90"
function dinheiro($valor)
{
    return "R$ " . number_format((float) $valor, 2, ",", ".");
}

/* ============================================================
   CEP E FRETE
   ============================================================ */

// Deixa apenas os números do CEP
function limpar_cep($cep)
{
    return preg_replace("/[^0-9]/", "", (string) $cep);
}

// 01310100 -> 01310-100
function formatar_cep($cep)
{
    $numeros = limpar_cep($cep);

    if (strlen($numeros) != 8) {
        return $cep;
    }

    return substr($numeros, 0, 5) . "-" . substr($numeros, 5);
}

// Consulta o ViaCEP.
// Devolve o endereço, false quando o CEP não existe e null quando não há conexão.
function buscar_endereco($cep)
{
    $url = "https://viacep.com.br/ws/" . $cep . "/json/";
    $resposta = @file_get_contents($url);

    if ($resposta === false) {
        return null;
    }

    $dados = json_decode($resposta, true);

    if (!is_array($dados)) {
        return null;
    }

    if (isset($dados["erro"])) {
        return false;
    }

    return $dados;
}

/**
 * Calcula o frete pela região (primeiro número do CEP).
 * Devolve um array com valor, prazo e região, ou null se o CEP for inválido.
 * O valor depende da região; acima de FRETE_GRATIS o frete sai de graça.
 */
function frete_por_cep($cep, $subtotal = 0)
{
    $cep = limpar_cep($cep);

    if (strlen($cep) != 8) {
        return null;
    }

    $tabela = array(
        "0" => array("São Paulo (capital e interior)", 12.90, 3),
        "1" => array("São Paulo (interior)",           14.90, 4),
        "2" => array("Rio de Janeiro / Espírito Santo", 18.90, 4),
        "3" => array("Minas Gerais",                    17.90, 4),
        "4" => array("Bahia / Sergipe",                 24.90, 6),
        "5" => array("Pernambuco / Alagoas / Paraíba",  27.90, 7),
        "6" => array("Ceará / Piauí / Maranhão / Norte", 32.90, 9),
        "7" => array("Distrito Federal / Centro-Oeste", 29.90, 8),
        "8" => array("Paraná / Santa Catarina",         19.90, 5),
        "9" => array("Rio Grande do Sul",               21.90, 6),
    );

    $regiao = $cep[0];
    $dados  = $tabela[$regiao];
    $gratis = $subtotal >= FRETE_GRATIS;

    return array(
        "valor"  => $gratis ? 0 : $dados[1],
        "prazo"  => $dados[2],
        "regiao" => $dados[0],
        "gratis" => $gratis,
    );
}

// Guarda o CEP que o cliente digitou (para o carrinho e a compra)
if (isset($_GET["cep_frete"]) && $_GET["cep_frete"] != "") {
    $cep_digitado = limpar_cep($_GET["cep_frete"]);

    if (strlen($cep_digitado) == 8) {
        $endereco_consultado = buscar_endereco($cep_digitado);

        if ($endereco_consultado === false) {
            // O ViaCEP respondeu que o CEP não existe
            unset($_SESSION["cep_frete"], $_SESSION["endereco_cep"]);
            $_SESSION["erro_cep"] = "CEP não encontrado. Confira os números.";
        } else {
            // Sem internet o endereço vem null, mas o frete por região continua valendo
            $_SESSION["cep_frete"] = $cep_digitado;
            $_SESSION["endereco_cep"] = $endereco_consultado;
            unset($_SESSION["erro_cep"]);
        }
    } else {
        $_SESSION["erro_cep"] = "Digite um CEP com 8 números.";
    }
}

/* ============================================================
   CARRINHO (fica guardado na sessão)
   ============================================================ */

// Quantidade total de produtos no carrinho
function total_itens_carrinho()
{
    $total = 0;

    if (isset($_SESSION["carrinho"])) {
        foreach ($_SESSION["carrinho"] as $quantidade) {
            $total += (int) $quantidade;
        }
    }

    return $total;
}

// Busca no banco os produtos que estão no carrinho
function itens_carrinho($conexao)
{
    $itens = array();

    if (empty($_SESSION["carrinho"])) {
        return $itens;
    }

    foreach ($_SESSION["carrinho"] as $id => $quantidade) {
        $id = (int) $id;
        $quantidade = (int) $quantidade;

        $resultado = mysqli_query(
            $conexao,
            "SELECT id, nome, preco, imagem, estoque FROM produtos WHERE id = $id AND ativo = 1"
        );
        $produto = mysqli_fetch_assoc($resultado);

        if ($produto) {
            $preco = (float) $produto["preco"];

            $itens[] = array(
                "id"         => $produto["id"],
                "nome"       => $produto["nome"],
                "imagem"     => $produto["imagem"],
                "preco"      => $preco,
                "quantidade" => $quantidade,
                "subtotal"   => $preco * $quantidade,
            );
        }
    }

    return $itens;
}

// Soma dos produtos do carrinho
function subtotal_carrinho($conexao)
{
    $subtotal = 0;

    foreach (itens_carrinho($conexao) as $item) {
        $subtotal += $item["subtotal"];
    }

    return $subtotal;
}

// Frete do carrinho, baseado no CEP guardado na sessão
function frete_carrinho($conexao)
{
    if (empty($_SESSION["cep_frete"])) {
        return null;
    }

    return frete_por_cep($_SESSION["cep_frete"], subtotal_carrinho($conexao));
}

/* ============================================================
   CLIENTE LOGADO
   ============================================================ */

function cliente_logado($conexao)
{
    if (empty($_SESSION["cliente_id"])) {
        return null;
    }

    $id = (int) $_SESSION["cliente_id"];
    $resultado = mysqli_query($conexao, "SELECT id, nome, email, cep FROM clientes WHERE id = $id");
    $cliente = mysqli_fetch_assoc($resultado);

    if (!$cliente) {
        unset($_SESSION["cliente_id"]);
        return null;
    }

    return $cliente;
}

/* ============================================================
   ÍCONES (SVG simples usados no topo e no carrinho)
   ============================================================ */

function icone($nome, $tamanho = 18)
{
    $desenhos = array(
        "busca"  => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
        "sacola" => '<path d="M3 4h2l2.2 10.2a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 1.9-1.4L21 8H6"/><circle cx="9.5" cy="20" r="1"/><circle cx="18" cy="20" r="1"/>',
        "usuario" => '<circle cx="12" cy="8" r="4"/><path d="M4.8 21a7.5 7.5 0 0 1 14.4 0"/>',
        "seta-baixo" => '<path d="m7 10 5 5 5-5"/>',
        "voltar" => '<path d="m15 18-6-6 6-6"/><path d="M9 12h12"/>',
        "avancar" => '<path d="m9 18 6-6-6-6"/><path d="M15 12H3"/>',
        "fechar" => '<path d="m6 6 12 12"/><path d="m18 6-12 12"/>',
        "lixeira" => '<path d="M4 7h16"/><path d="m9 7 .7-3h4.6l.7 3"/><path d="m6.5 7 1 14h9l1-14M10 11v6M14 11v6"/>',
        "casa"   => '<path d="m3 11 9-8 9 8"/><path d="M5.5 9.5V21h13V9.5M9.5 21v-7h5v7"/>',
        "olho"   => '<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/>',
        "mais"   => '<path d="M5 12h14"/><path d="M12 5v14"/>',
    );

    return '<svg viewBox="0 0 24 24" width="' . (int) $tamanho . '" height="' . (int) $tamanho . '"'
        . ' fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"'
        . ' stroke-linejoin="round" aria-hidden="true">' . $desenhos[$nome] . '</svg>';
}

/* ============================================================
   NAVEGAÇÃO
   ============================================================ */

/**
 * Volta para a página de onde o cliente veio e, se preciso,
 * já abre o popup do carrinho (carrinho=1) ou o de login (logar=1).
 */
function voltar($endereco, $parametro = "")
{
    // Aceita só endereços do próprio site
    if ($endereco == "" || $endereco[0] != "/" || substr($endereco, 0, 2) == "//") {
        $endereco = "/index.php";
    }

    if ($parametro != "") {
        $separador = strpos($endereco, "?") === false ? "?" : "&";
        $endereco .= $separador . $parametro;
    }

    header("Location: " . $endereco);
    exit;
}
