<?php
/**
 * Login do cliente (popup do topo envia para cá).
 */

require_once "funcoes.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

$email  = trim(isset($_POST["email"]) ? $_POST["email"] : "");
$senha  = isset($_POST["senha"]) ? $_POST["senha"] : "";
$voltar = isset($_POST["voltar"]) ? $_POST["voltar"] : "";

$consulta = mysqli_prepare($conexao, "SELECT id, senha_hash FROM clientes WHERE email = ?");
mysqli_stmt_bind_param($consulta, "s", $email);
mysqli_stmt_execute($consulta);
$resultado = mysqli_stmt_get_result($consulta);
$cliente = mysqli_fetch_assoc($resultado);

if (!$cliente || !password_verify($senha, $cliente["senha_hash"])) {
    $_SESSION["erro_login"] = "E-mail ou senha incorretos.";
    voltar($voltar, "logar=1");
}

$_SESSION["cliente_id"] = (int) $cliente["id"];

voltar($voltar);
