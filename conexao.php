<?php
/**
 * Conexão com o MySQL do XAMPP.
 * No XAMPP o usuário padrão é "root" e a senha é vazia.
 * Se você colocou senha no MySQL, altere a linha $senha.
 */

$servidor = "localhost";
$usuario  = "root";
$senha    = "";
$banco    = "projetoweb";

$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

if (!$conexao) {
    die("Erro ao conectar no banco de dados: " . mysqli_connect_error());
}

mysqli_set_charset($conexao, "utf8mb4");
