<?php
/**
 * TELA 3 — PRODUTO
 * Miniaturas à esquerda da foto grande, descrição embaixo e,
 * à direita, preço, infos, frete e botões de compra.
 */

require_once "funcoes.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$resultado = mysqli_query($conexao, "SELECT * FROM produtos WHERE id = $id AND ativo = 1");
$produto   = mysqli_fetch_assoc($resultado);

$titulo = $produto ? $produto["nome"] : "Produto não encontrado";
$pagina = "produto";

if ($produto) {
    $fotos = array();
    $consulta = mysqli_query($conexao, "SELECT caminho FROM produto_imagens WHERE produto_id = $id ORDER BY ordem");

    while ($foto = mysqli_fetch_assoc($consulta)) {
        $fotos[] = $foto["caminho"];
    }

    if (empty($fotos)) {
        $fotos[] = $produto["imagem"];
    }

    $nome_categoria = "Sem categoria";
    $categoria_id = (int) $produto["categoria_id"];

    if ($categoria_id > 0) {
        $consulta = mysqli_query($conexao, "SELECT nome FROM categorias WHERE id = $categoria_id");
        $categoria = mysqli_fetch_assoc($consulta);

        if ($categoria) {
            $nome_categoria = $categoria["nome"];
        }
    }

    // Descrição em até dois parágrafos (como no layout)
    $paragrafos = preg_split('/\n\s*\n/', trim($produto["descricao"]));
    $resumo = $paragrafos[0];

    // Frete do CEP já informado
    $frete = null;
    $endereco = isset($_SESSION["endereco_cep"]) ? $_SESSION["endereco_cep"] : null;

    if (!empty($_SESSION["cep_frete"])) {
        // base do cálculo: o carrinho atual ou o valor deste produto
        $base_frete = max(subtotal_carrinho($conexao), (float) $produto["preco"]);
        $frete = frete_por_cep($_SESSION["cep_frete"], $base_frete);
    }
}

require "partes/topo.php";
?>

<?php if (!$produto) { ?>

    <main class="detail-main">
        <div class="not-found">
            <h1>Produto não encontrado</h1>
            <p>Este produto não existe ou saiu do catálogo.</p>
            <a href="index.php">Voltar para a home</a>
        </div>
    </main>

<?php } else { ?>

    <main class="detail-main">

        <p class="breadcrumbs">
            <a href="index.php">Início</a>
            <span>/</span>
            <a href="index.php?categoria=<?php echo $categoria_id; ?>"><?php echo e($nome_categoria); ?></a>
            <span>/</span>
            <?php echo e($produto["nome"]); ?>
        </p>

        <section class="product-detail">

            <div class="gallery">
                <div class="thumbnails">
                    <?php foreach ($fotos as $posicao => $foto) { ?>
                        <button type="button" class="<?php echo $posicao == 0 ? "active" : ""; ?>"
                                onclick="trocarFoto(this, '<?php echo e($foto); ?>')">
                            <img src="<?php echo e($foto); ?>" alt="">
                        </button>
                    <?php } ?>
                </div>

                <div class="main-image">
                    <span class="product-number"><?php echo str_pad(count($fotos), 2, "0", STR_PAD_LEFT); ?> fotos</span>
                    <img src="<?php echo e($fotos[0]); ?>" alt="<?php echo e($produto["nome"]); ?>" id="foto-principal">
                </div>
            </div>

            <div class="detail-content">
                <span class="detail-category"><?php echo e($nome_categoria); ?></span>
                <h1><?php echo e($produto["nome"]); ?></h1>
                <p class="detail-lead"><?php echo e($resumo); ?></p>

                <div class="detail-price">
                    <strong><?php echo dinheiro($produto["preco"]); ?></strong>
                    <span>ou 10x de <?php echo dinheiro($produto["preco"] / 10); ?> sem juros</span>
                </div>

                <div class="info-block">
                    <h2>Infos</h2>
                    <dl>
                        <div>
                            <dt>Categoria</dt>
                            <dd><?php echo e($nome_categoria); ?></dd>
                        </div>
                        <div>
                            <dt>Disponibilidade</dt>
                            <dd><?php echo $produto["estoque"] > 0
                                ? $produto["estoque"] . " unidades em estoque"
                                : "Sem estoque"; ?></dd>
                        </div>
                        <div>
                            <dt>Garantia</dt>
                            <dd>12 meses</dd>
                        </div>
                        <div>
                            <dt>Entrega</dt>
                            <dd>Todo o Brasil</dd>
                        </div>
                    </dl>
                </div>

                <div class="compra-extra">

                    <form class="frete-box" action="produto.php" method="get">
                        <span class="extra-label">Calcular frete e prazo</span>
                        <input type="hidden" name="id" value="<?php echo $id; ?>">

                        <div class="frete-linha">
                            <input type="text" name="cep_frete" maxlength="9" placeholder="00000-000"
                                   inputmode="numeric" aria-label="CEP para calcular o frete"
                                   value="<?php echo isset($_SESSION["cep_frete"]) ? formatar_cep($_SESSION["cep_frete"]) : ""; ?>">
                            <button type="submit">Calcular</button>
                        </div>

                        <?php if (isset($_SESSION["erro_cep"])) { ?>

                            <div class="frete-resultado erro">
                                <p><?php echo e($_SESSION["erro_cep"]); ?></p>
                            </div>

                        <?php } elseif ($frete) { ?>

                            <div class="frete-resultado">
                                <div class="frete-destaque">
                                    <strong class="<?php echo $frete["gratis"] ? "frete-gratis" : "frete-valor"; ?>"><?php echo $frete["gratis"] ? "Grátis" : dinheiro($frete["valor"]); ?></strong>
                                    <span>em até <?php echo $frete["prazo"]; ?> dias úteis</span>
                                </div>
                                <small>
                                    <?php if ($endereco) { ?>
                                        <?php echo e($endereco["localidade"]); ?>/<?php echo e($endereco["uf"]); ?>
                                    <?php } else { ?>
                                        <?php echo e($frete["regiao"]); ?>
                                    <?php } ?>
                                </small>
                            </div>

                        <?php } else { ?>

                            <div class="frete-resultado vazio">
                                <p>Informe seu CEP para ver o valor e o prazo da entrega.</p>
                            </div>

                        <?php } ?>
                    </form>

                    <form class="detail-actions" action="carrinho.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="hidden" name="quantidade" id="quantidade-enviada" value="1">
                        <input type="hidden" name="voltar" value="<?php echo e($_SERVER["REQUEST_URI"]); ?>">

                        <div class="quantity-box">
                            <button type="button" onclick="mudarQuantidade(-1)" aria-label="Diminuir">−</button>
                            <input type="number" id="quantidade" value="1" min="1"
                                   max="<?php echo max(1, (int) $produto["estoque"]); ?>" aria-label="Quantidade">
                            <button type="button" onclick="mudarQuantidade(1)" aria-label="Aumentar">+</button>
                        </div>

                        <button type="submit" name="acao" value="comprar" class="buy-button"
                                <?php echo $produto["estoque"] < 1 ? "disabled" : ""; ?>>
                            Comprar
                        </button>

                        <button type="submit" name="acao" value="adicionar" class="add-button"
                                <?php echo $produto["estoque"] < 1 ? "disabled" : ""; ?>>
                            <?php echo icone("mais", 18); ?> Adicionar
                        </button>
                    </form>

                    <p class="delivery-note">Frete calculado pelo CEP para todo o Brasil.</p>
                </div>
            </div>

        </section>

        <section class="description-section">
            <div>
                <span>Conheça a peça</span>
                <h2>Descrição</h2>
            </div>

            <div>
                <?php foreach ($paragrafos as $paragrafo) { ?>
                    <p><?php echo nl2br(e(trim($paragrafo))); ?></p>
                <?php } ?>
            </div>
        </section>

    </main>

<?php } ?>

<?php require "partes/rodape.php"; ?>
