<?php
/**
 * Finaliza a compra: grava a compra, os itens, baixa o estoque
 * e limpa o carrinho.
 */

require_once "funcoes.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

$cliente = cliente_logado($conexao);

if (!$cliente) {
    voltar("/index.php", "logar=1");
}

$itens = itens_carrinho($conexao);

if (empty($itens)) {
    voltar("/index.php", "carrinho=1");
}

// CEP de entrega: o que o cliente digitou ou o CEP do cadastro
$cep_entrega = !empty($_SESSION["cep_frete"]) ? $_SESSION["cep_frete"] : $cliente["cep"];
$subtotal    = subtotal_carrinho($conexao);
$frete       = frete_por_cep($cep_entrega, $subtotal);
$valor_frete = $frete["valor"];
$total       = $subtotal + $valor_frete;

// Confere o estoque antes de gravar
foreach ($itens as $item) {
    $resultado = mysqli_query($conexao, "SELECT estoque FROM produtos WHERE id = " . $item["id"]);
    $produto = mysqli_fetch_assoc($resultado);

    if (!$produto || $produto["estoque"] < $item["quantidade"]) {
        $_SESSION["erro_compra"] = "Estoque insuficiente para \"" . $item["nome"] . "\".";
        voltar("/index.php", "carrinho=1");
    }
}

$cliente_id              = (int) $cliente["id"];
$cep_formatado           = formatar_cep($cep_entrega);

// 1) Grava a compra
$inserir_compra = mysqli_prepare(
    $conexao,
    "INSERT INTO compras (cliente_id, cep_entrega, subtotal, frete, total, status)
     VALUES (?, ?, ?, ?, ?, 'pago')"
);
mysqli_stmt_bind_param(
    $inserir_compra,
    "isddd",
    $cliente_id,
    $cep_formatado,
    $subtotal,
    $valor_frete,
    $total
);

if (!mysqli_stmt_execute($inserir_compra)) {
    $_SESSION["erro_compra"] = "Não foi possível registrar a compra.";
    voltar("/index.php", "carrinho=1");
}

$compra_id = mysqli_insert_id($conexao);

// 2) Grava os itens e baixa o estoque
foreach ($itens as $item) {
    $produto_id   = (int) $item["id"];
    $quantidade   = (int) $item["quantidade"];
    $preco        = (float) $item["preco"];

    $inserir_item = mysqli_prepare(
        $conexao,
        "INSERT INTO compra_itens (compra_id, produto_id, quantidade, preco_unitario)
         VALUES (?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($inserir_item, "iiid", $compra_id, $produto_id, $quantidade, $preco);
    mysqli_stmt_execute($inserir_item);

    mysqli_query(
        $conexao,
        "UPDATE produtos SET estoque = estoque - $quantidade WHERE id = $produto_id"
    );
}

// 3) Limpa o carrinho
$_SESSION["carrinho"] = array();
unset($_SESSION["cep_frete"], $_SESSION["endereco_cep"], $_SESSION["erro_cep"]);

header("Location: index.php?pedido=" . $compra_id);
exit;
