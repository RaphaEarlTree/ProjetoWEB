<?php
/**
 * Desativa um produto (o histórico de compras continua intacto)
 * ou reativa com ?reativar=1.
 */

require_once __DIR__ . "/_verificar.php";

$id       = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$reativar = isset($_GET["reativar"]) && $_GET["reativar"] == "1";

if ($id > 0) {
    $ativo = $reativar ? 1 : 0;
    mysqli_query($conexao, "UPDATE produtos SET ativo = $ativo WHERE id = $id");
}

header("Location: index.php?ok=" . ($reativar ? "4" : "3"));
exit;
