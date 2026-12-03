<?php
/**
 * Guarda de acesso: inclua este arquivo no topo de toda página do painel.
 * Além de bloquear quem não está logado, mantém o nome do administrador
 * atualizado com o que está no banco.
 */

require_once __DIR__ . "/../funcoes.php";

if (empty($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$id_admin = (int) $_SESSION["admin_id"];

$consulta = mysqli_prepare($conexao, "SELECT id, nome FROM clientes WHERE id = ?");
mysqli_stmt_bind_param($consulta, "i", $id_admin);
mysqli_stmt_execute($consulta);
$admin = mysqli_fetch_assoc(mysqli_stmt_get_result($consulta));

// A conta foi apagada do banco: derruba o acesso
if (!$admin) {
    unset($_SESSION["admin_id"], $_SESSION["admin_nome"]);
    header("Location: login.php");
    exit;
}

$_SESSION["admin_nome"] = $admin["nome"];
