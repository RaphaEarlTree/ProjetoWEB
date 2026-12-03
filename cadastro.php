<?php
/**
 * TELA 2 — CADASTRO DE USUÁRIO
 * Logo no topo central, botão Home no topo esquerdo e formulário
 * no painel claro à direita.
 */

require_once "funcoes.php";

$erros = isset($_SESSION["erros_cadastro"]) ? $_SESSION["erros_cadastro"] : array();
$dados = isset($_SESSION["dados_cadastro"]) ? $_SESSION["dados_cadastro"] : array("nome" => "", "email" => "", "cep" => "");

unset($_SESSION["erros_cadastro"], $_SESSION["dados_cadastro"]);

$titulo = "Cadastro";
$pagina = "cadastro";

require "partes/topo.php";
?>

<div class="signup-page">

    <a class="signup-home" href="index.php">
        <?php echo icone("casa", 18); ?> Home
    </a>

    <div class="signup-logo">
        <a class="logo" href="index.php">
            <span class="logo-mark"><span></span><span></span></span>
            <span>NEXO TECH</span>
        </a>
    </div>

    <div class="signup-shell">

        <div class="signup-message">
            <span>Bem-vindo à Nexo Tech</span>
            <h1>Conecte-se<br>ao futuro.</h1>
            <p>Cadastre-se para salvar seus favoritos, receber ofertas e acompanhar seus pedidos.</p>

            <div class="abstract-art" aria-hidden="true">
                <span class="art-arch"></span>
                <span class="art-circle"></span>
                <span class="art-line"></span>
            </div>
        </div>

        <form class="signup-form" action="salvar_cliente.php" method="post">

            <span class="form-step">CRIAR CONTA</span>
            <h2>Seus dados</h2>
            <p>Preencha os campos abaixo para continuar.</p>

            <?php if (isset($erros["geral"])) { ?>
                <p class="alerta"><?php echo e($erros["geral"]); ?></p>
            <?php } ?>

            <label for="nome">Nome
                <input type="text" id="nome" name="nome" placeholder="Como podemos chamar você?"
                       value="<?php echo e($dados["nome"]); ?>" required>
                <?php if (isset($erros["nome"])) { ?>
                    <span class="erro-campo"><?php echo e($erros["nome"]); ?></span>
                <?php } ?>
            </label>

            <label for="email">Email
                <input type="email" id="email" name="email" placeholder="voce@email.com"
                       value="<?php echo e($dados["email"]); ?>" required>
                <?php if (isset($erros["email"])) { ?>
                    <span class="erro-campo"><?php echo e($erros["email"]); ?></span>
                <?php } ?>
            </label>

            <label for="cep">CEP
                <input type="text" id="cep" name="cep" placeholder="00000-000" maxlength="9"
                       inputmode="numeric" value="<?php echo e($dados["cep"]); ?>" required>
                <?php if (isset($erros["cep"])) { ?>
                    <span class="erro-campo"><?php echo e($erros["cep"]); ?></span>
                <?php } ?>
            </label>

            <label for="senha">Senha
                <span class="password-field">
                    <input type="password" id="senha" name="senha" placeholder="Mínimo de 6 caracteres" required>
                    <button type="button" onclick="mostrarSenha()" aria-label="Mostrar ou ocultar senha">
                        <?php echo icone("olho", 19); ?>
                    </button>
                </span>
                <?php if (isset($erros["senha"])) { ?>
                    <span class="erro-campo"><?php echo e($erros["senha"]); ?></span>
                <?php } ?>
            </label>

            <button type="submit" class="register-button">
                Registre-se <?php echo icone("avancar", 18); ?>
            </button>

            <small>
                Ao se registrar, você concorda com nossos Termos e Política de Privacidade.<br>
                Já tem conta? <a href="index.php?logar=1" style="color:#4f46e5;font-weight:600">Entrar</a>
            </small>
        </form>

    </div>
</div>

<?php require "partes/rodape.php"; ?>
