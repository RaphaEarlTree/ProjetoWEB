<?php
/**
 * Cartão de produto usado na home.
 * Precisa da variável $produto (id, nome, preco, imagem, categoria, estoque).
 */
$link = "produto.php?id=" . $produto["id"];
$voltar = e($_SERVER["REQUEST_URI"]);
?>
<article class="product-card" onclick="location.href='<?php echo $link; ?>'">
    <div class="product-image">
        <img src="<?php echo e($produto["imagem"]); ?>" alt="<?php echo e($produto["nome"]); ?>" loading="lazy">
    </div>

    <div class="product-info">
        <div>
            <h3><?php echo e($produto["nome"]); ?></h3>
            <p>12 meses de garantia</p>
        </div>

        <div class="product-bottom">
            <strong><?php echo dinheiro($produto["preco"]); ?></strong>

            <form action="carrinho.php" method="post" onclick="event.stopPropagation()">
                <input type="hidden" name="acao" value="adicionar">
                <input type="hidden" name="id" value="<?php echo $produto["id"]; ?>">
                <input type="hidden" name="quantidade" value="1">
                <input type="hidden" name="voltar" value="<?php echo $voltar; ?>">
                <button type="submit" <?php echo $produto["estoque"] < 1 ? "disabled" : ""; ?>>
                    <?php echo $produto["estoque"] < 1 ? "Esgotado" : "Comprar " . icone("avancar", 15); ?>
                </button>
            </form>
        </div>
    </div>
</article>
