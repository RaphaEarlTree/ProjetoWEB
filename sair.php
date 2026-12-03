<?php
/**
 * Logout — encerra a sessão do cliente, mas mantém o carrinho.
 */

require_once "funcoes.php";

unset($_SESSION["cliente_id"]);

header("Location: index.php");
exit;
