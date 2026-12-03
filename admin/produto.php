<?php
/**
 * Formulário de produto (novo ou edição).
 * Sem ?id= cria um novo; com ?id= carrega o produto para editar.
 */

require_once __DIR__ . "/_verificar.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$produto = null;

if ($id > 0) {
    $consulta = mysqli_query($conexao, "SELECT * FROM produtos WHERE id = $id");
    $produto = mysqli_fetch_assoc($consulta);

    if (!$produto) {
        header("Location: index.php");
        exit;
    }
}

// Erros e valores voltam do salvar.php
$erros = isset($_SESSION["erros_produto"]) ? $_SESSION["erros_produto"] : array();
$dados = isset($_SESSION["dados_produto"]) ? $_SESSION["dados_produto"] : null;
unset($_SESSION["erros_produto"], $_SESSION["dados_produto"]);

$valor = function ($campo, $padrao = "") use ($produto, $dados) {
    if (is_array($dados) && array_key_exists($campo, $dados)) {
        return $dados[$campo];
    }

    $valor = $produto ? $produto[$campo] : $padrao;

    // preço no formato brasileiro: 689,90
    if ($campo == "preco" && $valor !== "" && $valor !== null) {
        return number_format((float) $valor, 2, ",", "");
    }

    return $valor;
};

$categorias = mysqli_query($conexao, "SELECT id, nome FROM categorias ORDER BY nome");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $produto ? "Editar produto" : "Novo produto"; ?> | Painel Nexo Tech</title>
    <link rel="icon" href="../img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../css/estilo.css?v=<?php echo filemtime(__DIR__ . "/../css/estilo.css"); ?>">
</head>
<body class="admin-corpo">

<main class="admin-pagina">
    <div class="admin-caixa admin-caixa--form">

        <header class="admin-topo">
            <a class="logo logo--escuro" href="../index.php">
                <span class="logo-mark"><span></span><span></span></span>
                <span>NEXO TECH</span>
            </a>

            <h1><?php echo $produto ? "Editar produto" : "Novo produto"; ?></h1>

            <div class="admin-topo-acoes">
                <a href="index.php">Voltar</a>
            </div>
        </header>

        <form class="admin-form" action="salvar.php" method="post" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?php echo (int) $id; ?>">

            <?php if (isset($erros["geral"])) { ?>
                <p class="alerta"><?php echo e($erros["geral"]); ?></p>
            <?php } ?>

            <div class="admin-campos">
                <label class="admin-campo admin-campo--largo">Nome do produto
                    <input type="text" name="nome" value="<?php echo e($valor("nome")); ?>"
                           placeholder="Ex.: Headset Pulse Pro" required>
                    <?php if (isset($erros["nome"])) { ?>
                        <span class="erro-campo"><?php echo e($erros["nome"]); ?></span>
                    <?php } ?>
                </label>

                <label class="admin-campo admin-campo--largo">Categoria
                    <select name="categoria_id" required>
                        <option value="">Selecione</option>
                        <?php while ($cat = mysqli_fetch_assoc($categorias)) { ?>
                            <option value="<?php echo $cat["id"]; ?>"
                                <?php echo (int) $valor("categoria_id") === (int) $cat["id"] ? "selected" : ""; ?>>
                                <?php echo e($cat["nome"]); ?>
                            </option>
                        <?php } ?>
                    </select>
                    <?php if (isset($erros["categoria_id"])) { ?>
                        <span class="erro-campo"><?php echo e($erros["categoria_id"]); ?></span>
                    <?php } ?>
                </label>

                <label class="admin-campo">Preço (R$)
                    <input type="text" name="preco" inputmode="decimal" required
                           value="<?php echo e($valor("preco")); ?>" placeholder="0,00">
                    <?php if (isset($erros["preco"])) { ?>
                        <span class="erro-campo"><?php echo e($erros["preco"]); ?></span>
                    <?php } ?>
                </label>

                <label class="admin-campo">Estoque
                    <input type="number" name="estoque" min="0" required
                           value="<?php echo e($valor("estoque", "0")); ?>">
                    <?php if (isset($erros["estoque"])) { ?>
                        <span class="erro-campo"><?php echo e($erros["estoque"]); ?></span>
                    <?php } ?>
                </label>

                <label class="admin-campo admin-campo--largo">Descrição
                    <textarea name="descricao" rows="5" placeholder="Duas linhas em branco separam os parágrafos."><?php echo e($valor("descricao")); ?></textarea>
                    <?php if (isset($erros["descricao"])) { ?>
                        <span class="erro-campo"><?php echo e($erros["descricao"]); ?></span>
                    <?php } ?>
                </label>

                <label class="admin-campo admin-campo--largo">Foto do produto
                    <input type="file" name="imagem" accept="image/jpeg,image/png,image/webp">
                    <span class="admin-ajuda">
                        JPG, PNG ou WEBP até 2 MB.
                        <?php if ($produto) { ?>Envie outra apenas se quiser trocar a atual.<?php } ?>
                    </span>
                    <?php if (isset($erros["imagem"])) { ?>
                        <span class="erro-campo"><?php echo e($erros["imagem"]); ?></span>
                    <?php } ?>
                </label>

                <?php if ($produto) { ?>
                    <div class="admin-campo admin-campo--largo admin-foto-atual">
                        <span>Foto atual</span>
                        <img src="../<?php echo e($produto["imagem"]); ?>" alt="">
                    </div>
                <?php } ?>
            </div>

            <div class="admin-opcoes">
                <label class="admin-check">
                    <input type="checkbox" name="destaque" value="1"
                        <?php echo $valor("destaque") == 1 ? "checked" : ""; ?>>
                    Mostrar em "Recomendados"
                </label>

                <label class="admin-check">
                    <input type="checkbox" name="ativo" value="1"
                        <?php echo $id == 0 || $valor("ativo") == 1 ? "checked" : ""; ?>>
                    Produto ativo na loja
                </label>
            </div>

            <footer class="admin-form-acoes">
                <a class="admin-link" href="index.php">Cancelar</a>
                <button type="submit" class="admin-botao">Salvar produto</button>
            </footer>
        </form>

    </div>
</main>

</body>
</html>
