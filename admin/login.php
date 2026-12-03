<?php
/**
 * Login do painel administrativo.
 * Só entram os e-mails listados em $emails_admin (abaixo).
 */

require_once __DIR__ . "/../funcoes.php";

if (!empty($_SESSION["admin_id"])) {
    header("Location: index.php");
    exit;
}

$erro = isset($_SESSION["erro_admin"]) ? $_SESSION["erro_admin"] : "";
unset($_SESSION["erro_admin"]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel do administrador | Nexo Tech</title>
    <link rel="icon" href="../img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../css/estilo.css?v=<?php echo filemtime(__DIR__ . "/../css/estilo.css"); ?>">
</head>
<body class="admin-corpo">

<main class="admin-pagina admin-pagina--centro">
    <div class="admin-caixa admin-caixa--login">

        <div class="admin-topo">
            <a class="logo logo--escuro" href="../index.php">
                <span class="logo-mark"><span></span><span></span></span>
                <span>NEXO TECH</span>
            </a>
            <span class="admin-etiqueta">ADMIN</span>
        </div>

        <form class="admin-form admin-form--login" action="autenticar.php" method="post">
            <h1>Entrar no painel</h1>
            <p class="admin-subtitulo">Área restrita para cadastro de produtos.</p>

            <label>E-mail
                <input type="email" name="email" placeholder="voce@email.com" required>
            </label>

            <label>Senha
                <span class="password-field">
                    <input type="password" name="senha" placeholder="Sua senha" required>
                </span>
            </label>

            <?php if ($erro != "") { ?>
                <p class="alerta"><?php echo e($erro); ?></p>
            <?php } ?>

            <button type="submit" class="admin-botao">Entrar <?php echo icone("avancar", 16); ?></button>

            <p class="admin-dica">Acesso de teste: <strong>demo@nexus.test</strong> · senha <strong>123456</strong></p>
        </form>
    </div>
</main>

</body>
</html>
