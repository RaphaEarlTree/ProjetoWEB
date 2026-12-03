<?php
/**
 * TELA 1 — HOME
 * Cabeçalho com logo, menu de categorias, busca, carrinho e login;
 * hero + "Recomendados" + "Atualize o seu setup".
 */

require_once "funcoes.php";

$busca     = isset($_GET["q"]) ? trim($_GET["q"]) : "";
$categoria = isset($_GET["categoria"]) ? (int) $_GET["categoria"] : 0;

$sql = "SELECT p.id, p.nome, p.preco, p.imagem, p.estoque, p.destaque, c.nome AS categoria
          FROM produtos p
     LEFT JOIN categorias c ON c.id = p.categoria_id
         WHERE p.ativo = 1";

if ($categoria > 0) {
    $sql .= " AND p.categoria_id = " . $categoria;
}

if ($busca != "") {
    $busca_segura = mysqli_real_escape_string($conexao, $busca);
    $sql .= " AND (p.nome LIKE '%$busca_segura%' OR p.descricao LIKE '%$busca_segura%')";
}

$sql .= " ORDER BY p.id ASC";

$resultado = mysqli_query($conexao, $sql);
$produtos  = array();

while ($linha = mysqli_fetch_assoc($resultado)) {
    $produtos[] = $linha;
}

$filtrando = ($busca != "" || $categoria > 0);

$recomendados = array();
$outros       = array();

if (!$filtrando) {
    foreach ($produtos as $item) {
        if ($item["destaque"] == 1 && count($recomendados) < 4) {
            $recomendados[] = $item;
        } else {
            $outros[] = $item;
        }
    }

    // Garante 4 produtos na primeira fileira
    while (count($recomendados) < 4 && !empty($outros)) {
        $recomendados[] = array_shift($outros);
    }
}

$nome_categoria = "Produtos";
if ($categoria > 0) {
    $consulta = mysqli_query($conexao, "SELECT nome FROM categorias WHERE id = " . $categoria);
    $nome_categoria = mysqli_fetch_row($consulta)[0] ?? "Produtos";
}

$titulo = $busca != "" ? "Busca: " . $busca : "Home";
$pagina = "home";

require "partes/topo.php";
?>

<main>
    <section class="hero">
        <div class="eyebrow">Tecnologia sem limites</div>
        <h1>O futuro começa<br>no seu setup.</h1>
        <p>Performance, design e inovação em uma seleção feita para elevar sua experiência.</p>
    </section>

    <?php if ($filtrando) { ?>

        <div class="filter-bar">
            <span>
                <?php echo count($produtos); ?> produto(s) em
                <strong style="color:#fff"><?php echo e($busca != "" ? "“" . $busca . "”" : $nome_categoria); ?></strong>
            </span>
            <a href="index.php">Limpar filtros</a>
        </div>

        <section class="product-section">
            <div class="section-heading">
                <div>
                    <h2>Resultados</h2>
                </div>
            </div>

            <?php if (empty($produtos)) { ?>
                <div class="empty-state">
                    Nenhum produto encontrado.<br>
                    <a href="index.php">Ver todos os produtos</a>
                </div>
            <?php } else { ?>
                <div class="product-grid">
                    <?php foreach ($produtos as $produto) { require "partes/cartao.php"; } ?>
                </div>
            <?php } ?>
        </section>

    <?php } else { ?>

        <section class="product-section section-recommended">
            <div class="section-heading">
                <div>
                    <h2>Recomendados</h2>
                </div>

                <div class="carousel-buttons">
                    <button type="button" data-rolar="-1" aria-label="Anterior"><?php echo icone("voltar", 18); ?></button>
                    <button type="button" data-rolar="1" aria-label="Próximo"><?php echo icone("avancar", 18); ?></button>
                </div>
            </div>

            <div class="product-row" id="linha-recomendados">
                <?php foreach ($recomendados as $produto) { require "partes/cartao.php"; } ?>
            </div>
        </section>

        <?php if (!empty($outros)) { ?>
            <section class="product-section category-section" id="categoria">
                <div class="section-heading">
                    <div>
                        <h2>Atualize o seu setup</h2>
                    </div>
                    <a href="index.php">Ver coleção <?php echo icone("avancar", 17); ?></a>
                </div>

                <div class="product-grid">
                    <?php foreach ($outros as $produto) { require "partes/cartao.php"; } ?>
                </div>
            </section>
        <?php } ?>

    <?php } ?>
</main>

<?php require "partes/rodape.php"; ?>
