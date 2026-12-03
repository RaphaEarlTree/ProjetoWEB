<?php
/**
 * Recebe o formulário do painel, valida e grava o produto no banco.
 * Também trata o upload da foto.
 */

require_once __DIR__ . "/_verificar.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

$id           = isset($_POST["id"]) ? (int) $_POST["id"] : 0;
$nome         = trim(isset($_POST["nome"]) ? $_POST["nome"] : "");
$categoria_id = isset($_POST["categoria_id"]) ? (int) $_POST["categoria_id"] : 0;
$preco        = trim(isset($_POST["preco"]) ? $_POST["preco"] : "");

// aceita "49,90", "1.234,56" e "49.90"
if (strpos($preco, ",") !== false) {
    $preco = str_replace(".", "", $preco);
    $preco = str_replace(",", ".", $preco);
}
$estoque      = isset($_POST["estoque"]) ? (int) $_POST["estoque"] : 0;
$descricao    = trim(isset($_POST["descricao"]) ? $_POST["descricao"] : "");
$destaque     = isset($_POST["destaque"]) ? 1 : 0;
$ativo        = isset($_POST["ativo"]) ? 1 : 0;

$erros = array();

if (strlen($nome) < 3) {
    $erros["nome"] = "Informe o nome do produto (mínimo 3 letras).";
}

$categoria_existe = mysqli_query($conexao, "SELECT id FROM categorias WHERE id = " . $categoria_id);
if ($categoria_id <= 0 || mysqli_num_rows($categoria_existe) == 0) {
    $erros["categoria_id"] = "Escolha uma categoria.";
}

if (!is_numeric($preco) || (float) $preco <= 0) {
    $erros["preco"] = "Informe um preço maior que zero (use ponto ou vírgula).";
}

if ($estoque < 0) {
    $erros["estoque"] = "O estoque não pode ser negativo.";
}

if (strlen($descricao) < 10) {
    $erros["descricao"] = "Escreva uma descrição com pelo menos 10 caracteres.";
}

/* ---------------- Foto ---------------- */

$imagem = null;

if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] !== UPLOAD_ERR_NO_FILE) {
    $arquivo = $_FILES["imagem"];

    if ($arquivo["error"] !== UPLOAD_ERR_OK) {
        $erros["imagem"] = "Falha no envio da imagem. Tente novamente.";
    } elseif ($arquivo["size"] > 2 * 1024 * 1024) {
        $erros["imagem"] = "A imagem passa de 2 MB.";
    } else {
        $informacoes = @getimagesize($arquivo["tmp_name"]);

        $tipos = array(
            IMAGETYPE_JPEG => "jpg",
            IMAGETYPE_PNG  => "png",
            IMAGETYPE_WEBP => "webp",
        );

        if (!$informacoes || !isset($tipos[$informacoes[2]])) {
            $erros["imagem"] = "Envie uma imagem JPG, PNG ou WEBP.";
        } else {
            $extensao = $tipos[$informacoes[2]];
            $base = strtolower(trim(preg_replace("/[^A-Za-z0-9]+/", "-", $nome), "-"));
            $base = $base == "" ? "produto" : substr($base, 0, 40);

            $nome_arquivo = $base . "-" . time() . "." . $extensao;
            $destino = __DIR__ . "/../img/produtos/" . $nome_arquivo;

            if (move_uploaded_file($arquivo["tmp_name"], $destino)) {
                $imagem = "img/produtos/" . $nome_arquivo;
                @chmod($destino, 0644);
            } else {
                $erros["imagem"] = "Não foi possível salvar a imagem. Dê permissão de escrita "
                    . "na pasta img/produtos (chmod 777 img/produtos) e tente de novo.";
            }
        }
    }
}

if (!empty($erros)) {
    $_SESSION["erros_produto"] = $erros;
    $_SESSION["dados_produto"] = $_POST;

    header("Location: produto.php" . ($id > 0 ? "?id=" . $id : ""));
    exit;
}

/* ---------------- Gravação ---------------- */

if ($id > 0) {
    // Mantém a foto atual quando nenhuma nova foi enviada
    if ($imagem === null) {
        $consulta = mysqli_query($conexao, "SELECT imagem FROM produtos WHERE id = $id");
        $atual = mysqli_fetch_assoc($consulta);
        $imagem = $atual ? $atual["imagem"] : "img/produtos/sem-foto.svg";
    }

    $atualizar = mysqli_prepare(
        $conexao,
        "UPDATE produtos
            SET nome = ?, descricao = ?, preco = ?, estoque = ?, categoria_id = ?,
                imagem = ?, destaque = ?, ativo = ?
          WHERE id = ?"
    );

    $preco = (float) $preco;
    mysqli_stmt_bind_param(
        $atualizar,
        "ssdiisiii",
        $nome,
        $descricao,
        $preco,
        $estoque,
        $categoria_id,
        $imagem,
        $destaque,
        $ativo,
        $id
    );
    mysqli_stmt_execute($atualizar);

    header("Location: index.php?ok=2");
    exit;
}

$inserir = mysqli_prepare(
    $conexao,
    "INSERT INTO produtos (nome, descricao, preco, estoque, categoria_id, imagem, destaque, ativo)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);

$preco = (float) $preco;
$imagem = $imagem === null ? "img/produtos/sem-foto.svg" : $imagem;

mysqli_stmt_bind_param(
    $inserir,
    "ssdiisii",
    $nome,
    $descricao,
    $preco,
    $estoque,
    $categoria_id,
    $imagem,
    $destaque,
    $ativo
);
mysqli_stmt_execute($inserir);

header("Location: index.php?ok=1");
exit;
