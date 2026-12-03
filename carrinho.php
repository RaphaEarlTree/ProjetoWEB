<?php
/**
 * Adicionar, alterar a quantidade, remover e limpar o carrinho.
 * O carrinho fica guardado na sessão: $_SESSION["carrinho"][id] = quantidade
 */

require_once "funcoes.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

$acao       = isset($_POST["acao"]) ? $_POST["acao"] : "";
$id         = isset($_POST["id"]) ? (int) $_POST["id"] : 0;
$quantidade = isset($_POST["quantidade"]) ? (int) $_POST["quantidade"] : 1;
$pagina     = isset($_POST["voltar"]) ? $_POST["voltar"] : "";

if (!isset($_SESSION["carrinho"])) {
    $_SESSION["carrinho"] = array();
}

// Consulta o estoque do produto
$estoque = 0;

if ($id > 0) {
    $resultado = mysqli_query($conexao, "SELECT estoque FROM produtos WHERE id = $id AND ativo = 1");
    $produto = mysqli_fetch_assoc($resultado);

    if ($produto) {
        $estoque = (int) $produto["estoque"];
    }
}

switch ($acao) {

    case "adicionar":
    case "comprar":
        // Não adiciona produto inexistente ou sem estoque
        if ($id <= 0 || $estoque < 1) {
            voltar($pagina, "carrinho=1");
        }

        $atual = isset($_SESSION["carrinho"][$id]) ? (int) $_SESSION["carrinho"][$id] : 0;
        $nova_quantidade = $atual + max(1, $quantidade);

        if ($nova_quantidade > $estoque) {
            $nova_quantidade = $estoque;
        }

        $_SESSION["carrinho"][$id] = $nova_quantidade;
        break;

    case "alterar":
        if ($quantidade < 1 || $estoque < 1) {
            unset($_SESSION["carrinho"][$id]);
        } else {
            if ($quantidade > $estoque) {
                $quantidade = $estoque;
            }

            $_SESSION["carrinho"][$id] = $quantidade;
        }
        break;

    case "remover":
        unset($_SESSION["carrinho"][$id]);
        break;

    case "limpar":
        $_SESSION["carrinho"] = array();
        break;
}

voltar($pagina, "carrinho=1");
