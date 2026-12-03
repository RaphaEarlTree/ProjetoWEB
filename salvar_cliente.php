<?php
/**
 * Recebe o formulário de cadastro, valida e grava no banco.
 */

require_once "funcoes.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: cadastro.php");
    exit;
}

$nome  = trim(isset($_POST["nome"]) ? $_POST["nome"] : "");
$email = trim(isset($_POST["email"]) ? $_POST["email"] : "");
$cep   = limpar_cep(isset($_POST["cep"]) ? $_POST["cep"] : "");
$senha = isset($_POST["senha"]) ? $_POST["senha"] : "";

$erros = array();

if (strlen($nome) < 3) {
    $erros["nome"] = "Informe o nome completo.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros["email"] = "Informe um e-mail válido.";
}

if (strlen($cep) != 8) {
    $erros["cep"] = "O CEP precisa ter 8 números.";
}

if (strlen($senha) < 6) {
    $erros["senha"] = "A senha precisa ter no mínimo 6 caracteres.";
}

// Verifica se o e-mail já existe
if (!isset($erros["email"])) {
    $consulta = mysqli_prepare($conexao, "SELECT id FROM clientes WHERE email = ?");
    mysqli_stmt_bind_param($consulta, "s", $email);
    mysqli_stmt_execute($consulta);
    mysqli_stmt_store_result($consulta);

    if (mysqli_stmt_num_rows($consulta) > 0) {
        $erros["email"] = "Este e-mail já está cadastrado.";
    }
}

// Se deu erro, volta para o formulário mantendo os valores digitados
if (!empty($erros)) {
    $_SESSION["erros_cadastro"] = $erros;
    $_SESSION["dados_cadastro"] = array("nome" => $nome, "email" => $email, "cep" => $cep);

    header("Location: cadastro.php");
    exit;
}

// Grava no banco
$senha_hash    = password_hash($senha, PASSWORD_DEFAULT);
$cep_formatado = formatar_cep($cep);

$inserir = mysqli_prepare(
    $conexao,
    "INSERT INTO clientes (nome, email, cep, senha_hash) VALUES (?, ?, ?, ?)"
);
mysqli_stmt_bind_param($inserir, "ssss", $nome, $email, $cep_formatado, $senha_hash);

if (!mysqli_stmt_execute($inserir)) {
    $_SESSION["erros_cadastro"] = array("geral" => "Não foi possível salvar o cadastro.");
    header("Location: cadastro.php");
    exit;
}

// Já deixa o cliente logado
$_SESSION["cliente_id"] = mysqli_insert_id($conexao);

header("Location: index.php?cadastrado=1");
exit;
