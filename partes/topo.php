<?php
/**
 * Topo do site.
 * A página deve definir antes:
 *   $titulo -> texto da aba
 *   $pagina -> "home", "produto" ou "cadastro"
 */

$cliente         = cliente_logado($conexao);
$qtd_carrinho    = total_itens_carrinho();
$categoria_ativa = isset($_GET["categoria"]) ? (int) $_GET["categoria"] : 0;
$busca           = isset($_GET["q"]) ? trim($_GET["q"]) : "";

// Categorias com a quantidade de produtos de cada uma
$lista_categorias = array();

if ($pagina != "cadastro") {
    $resultado = mysqli_query(
        $conexao,
        "SELECT c.id, c.nome, COUNT(p.id) AS total
           FROM categorias c
      LEFT JOIN produtos p ON p.categoria_id = c.id AND p.ativo = 1
       GROUP BY c.id, c.nome
       ORDER BY c.nome"
    );

    while ($cat = mysqli_fetch_assoc($resultado)) {
        $lista_categorias[] = $cat;
    }
}

$mensagem = "";

if (isset($_GET["cadastrado"])) {
    $mensagem = "Cadastro realizado com sucesso. Bem-vindo à Nexo Tech!";
}

if (isset($_GET["pedido"])) {
    $mensagem = "Compra nº " . (int) $_GET["pedido"] . " registrada. Veja o histórico em “Meus pedidos”.";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($titulo); ?> | Nexo Tech</title>
    <link rel="icon" href="img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="css/estilo.css?v=<?php echo filemtime("css/estilo.css"); ?>">
</head>
<body class="<?php echo $pagina == "produto" ? "detail-page" : ($pagina == "home" ? "home-page" : ""); ?>">

<?php if ($pagina == "home") { ?>

    <header class="site-header">
        <div class="header-inner">

            <a class="logo" href="index.php" aria-label="Nexo Tech — início">
                <span class="logo-mark"><span></span><span></span></span>
                <span>NEXO TECH</span>
            </a>

            <div class="header-center">
                <div class="category-menu">
                    <button type="button" class="category-trigger" onclick="alternarCategorias()" aria-expanded="false">
                        Produtos <?php echo icone("seta-baixo", 16); ?>
                    </button>

                    <div class="category-dropdown" id="dropdown-categorias" hidden>
                        <span class="dropdown-kicker">Navegue por</span>

                        <?php foreach ($lista_categorias as $cat) { ?>
                            <a href="index.php?categoria=<?php echo $cat["id"]; ?>">
                                <?php echo e($cat["nome"]); ?>
                                <span><?php echo str_pad($cat["total"], 2, "0", STR_PAD_LEFT); ?></span>
                            </a>
                        <?php } ?>

                        <a class="dropdown-all" href="index.php">Ver todos os produtos</a>
                    </div>
                </div>

                <form class="search-box" action="index.php" method="get">
                    <?php echo icone("busca", 19); ?>
                    <input type="search" name="q" value="<?php echo e($busca); ?>"
                           placeholder="Busca" aria-label="Buscar produtos">
                    <?php if ($categoria_ativa > 0) { ?>
                        <input type="hidden" name="categoria" value="<?php echo $categoria_ativa; ?>">
                    <?php } ?>
                    <kbd>⌘ K</kbd>
                </form>
            </div>

            <nav class="header-actions" aria-label="Ações">
                <button type="button" onclick="abrirCarrinho()">
                    <span class="action-icon">
                        <?php echo icone("sacola", 18); ?>
                        <i><?php echo $qtd_carrinho; ?></i>
                    </span>
                    <span>Carrinho</span>
                </button>

                <?php if ($cliente) { ?>
                    <a href="index.php?pedidos=1">
                        <span class="action-icon"><?php echo icone("usuario", 18); ?></span>
                        <span>Pedidos</span>
                    </a>
                <?php } else { ?>
                    <button type="button" onclick="abrirLogin()">
                        <span class="action-icon"><?php echo icone("usuario", 18); ?></span>
                        <span>Entrar</span>
                    </button>
                <?php } ?>
            </nav>

        </div>
    </header>

<?php } elseif ($pagina == "produto") { ?>

    <header class="detail-header">
        <a class="back-button" href="index.php"><?php echo icone("voltar", 18); ?> Voltar</a>

        <a class="logo" href="index.php" aria-label="Nexo Tech — início">
            <span class="logo-mark"><span></span><span></span></span>
            <span>NEXO TECH</span>
        </a>

        <?php if ($cliente) { ?>
            <a class="detail-user" href="index.php?pedidos=1">Meus pedidos</a>
        <?php } ?>

        <button type="button" class="detail-cart" onclick="abrirCarrinho()" aria-label="Abrir carrinho">
            <?php echo icone("sacola", 18); ?>
            <span><?php echo $qtd_carrinho; ?></span>
        </button>
    </header>

<?php } ?>

<?php if ($mensagem != "") { ?>
    <div class="mensagem"><?php echo e($mensagem); ?></div>
<?php } ?>
