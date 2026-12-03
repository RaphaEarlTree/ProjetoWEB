<?php
/**
 * Confere e-mail e senha no banco e libera o painel.
 * Apenas os e-mails da lista $emails_admin podem entrar.
 */

require_once __DIR__ . "/../funcoes.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: login.php");
    exit;
}

$email = trim(isset($_POST["email"]) ? $_POST["email"] : "");
$senha = isset($_POST["senha"]) ? $_POST["senha"] : "";

// Quem pode acessar o painel
$emails_admin = array("demo@nexus.test");

$consulta = mysqli_prepare($conexao, "SELECT id, nome, email, senha_hash FROM clientes WHERE email = ?");
mysqli_stmt_bind_param($consulta, "s", $email);
mysqli_stmt_execute($consulta);
$cliente = mysqli_fetch_assoc(mysqli_stmt_get_result($consulta));

$liberado = $cliente
    && password_verify($senha, $cliente["senha_hash"])
    && in_array(mb_strtolower($cliente["email"]), $emails_admin, true);

if (!$liberado) {
    $_SESSION["erro_admin"] = "E-mail ou senha sem permissão para o painel.";
    header("Location: login.php");
    exit;
}

session_regenerate_id(true);
$_SESSION["admin_id"]   = (int) $cliente["id"];
$_SESSION["admin_nome"] = $cliente["nome"];

header("Location: index.php");
exit;
