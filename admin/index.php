<?php
/**
 * Painel do administrador — lista de produtos cadastrados.
 */

require_once __DIR__ . "/_verificar.php";

$mensagens = array(
    "1" => "Produto cadastrado com sucesso.",
    "2" => "Produto atualizado.",
    "3" => "Produto desativado (não aparece mais na loja).",
    "4" => "Produto reativado.",
);

$mensagem = isset($_GET["ok"], $mensagens[$_GET["ok"]]) ? $mensagens[$_GET["ok"]] : "";

$produtos = mysqli_query(
    $conexao,
    "SELECT p.*, c.nome AS categoria
       FROM produtos p
  LEFT JOIN categorias c ON c.id = p.categoria_id
   ORDER BY p.ativo DESC, p.id DESC"
);

$ativos   = 0;
$inativos = 0;
$linhas   = array();

while ($linha = mysqli_fetch_assoc($produtos)) {
    $linhas[] = $linha;

    if ((int) $linha["ativo"] === 1) {
        $ativos++;
    } else {
        $inativos++;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produtos | Painel Nexo Tech</title>
    <link rel="icon" href="../img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../css/estilo.css?v=<?php echo filemtime(__DIR__ . "/../css/estilo.css"); ?>">
</head>
<body class="admin-corpo">

<main class="admin-pagina">
    <div class="admin-caixa">

        <header class="admin-topo">
            <a class="logo logo--escuro" href="../index.php">
                <span class="logo-mark"><span></span><span></span></span>
                <span>NEXO TECH</span>
            </a>

            <h1>Produtos</h1>

            <div class="admin-topo-acoes">
                <span><?php echo e($_SESSION["admin_nome"]); ?></span>
                <a href="../index.php">Ver site</a>
                <a href="sair.php">Sair</a>
            </div>
        </header>

        <?php if ($mensagem != "") { ?>
            <div class="admin-aviso"><?php echo e($mensagem); ?></div>
        <?php } ?>

        <div class="admin-tabela">
            <div class="admin-linha admin-linha--cabecalho">
                <span>Foto</span>
                <span>Produto</span>
                <span>Categoria</span>
                <span>Preço</span>
                <span>Estoque</span>
                <span>Ações</span>
            </div>

            <?php if (empty($linhas)) { ?>
                <p class="admin-vazio">Nenhum produto cadastrado ainda.</p>
            <?php } ?>

            <?php foreach ($linhas as $produto) { ?>
                <div class="admin-linha <?php echo $produto["ativo"] == 1 ? "" : "admin-linha--inativa"; ?>">
                    <div class="admin-foto">
                        <img src="../<?php echo e($produto["imagem"]); ?>" alt="">
                    </div>

                    <div class="admin-produto">
                        <strong><?php echo e($produto["nome"]); ?></strong>
                        <span>
                            #<?php echo $produto["id"]; ?>
                            <?php if ((int) $produto["destaque"] === 1) { ?> · destaque<?php } ?>
                            <?php if ((int) $produto["ativo"] === 0) { ?> · inativo<?php } ?>
                        </span>
                    </div>

                    <span class="admin-celula"><?php echo e($produto["categoria"] ? $produto["categoria"] : "Sem categoria"); ?></span>
                    <strong class="admin-preco"><?php echo dinheiro($produto["preco"]); ?></strong>
                    <span class="admin-celula"><?php echo (int) $produto["estoque"]; ?> un.</span>

                    <div class="admin-acoes">
                        <a href="produto.php?id=<?php echo $produto["id"]; ?>">Editar</a>

                        <?php if ((int) $produto["ativo"] === 1) { ?>
                            <a class="admin-acao--perigo" href="excluir.php?id=<?php echo $produto["id"]; ?>">Desativar</a>
                        <?php } else { ?>
                            <a href="excluir.php?id=<?php echo $produto["id"]; ?>&reativar=1">Reativar</a>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>

        <footer class="admin-rodape">
            <span>
                <?php echo $ativos; ?> ativo(s), <?php echo $inativos; ?> inativo(s)
            </span>

            <a class="admin-botao" href="produto.php"><?php echo icone("mais", 16); ?> Novo produto</a>
        </footer>

    </div>
</main>

</body>
</html>
