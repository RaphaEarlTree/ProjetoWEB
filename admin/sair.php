<?php
/**
 * Saída do painel. Não encerra a sessão do site: o cliente continua
 * logado na loja, apenas perde o acesso de administrador.
 */

require_once __DIR__ . "/../funcoes.php";

unset($_SESSION["admin_id"], $_SESSION["admin_nome"]);

header("Location: login.php");
exit;
