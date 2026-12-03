<?php
/**
 * Rodapé + popup do carrinho + popup de login + popup de pedidos.
 */

$itens    = itens_carrinho($conexao);
$subtotal = 0;

foreach ($itens as $item) {
    $subtotal += $item["subtotal"];
}

$frete = frete_carrinho($conexao);
$total = $subtotal + ($frete ? $frete["valor"] : 0);
$voltar = e($_SERVER["REQUEST_URI"]);

$endereco = isset($_SESSION["endereco_cep"]) ? $_SESSION["endereco_cep"] : null;
?>

<?php if ($pagina != "cadastro") { ?>
<footer class="footer">
    <div class="footer-brand">
        <a class="logo" href="index.php">
            <span class="logo-mark"><span></span><span></span></span>
            <span>NEXO TECH</span>
        </a>
        <p>Tecnologia selecionada para deixar você sempre à frente.</p>
    </div>

    <div class="footer-column">
        <span>Sobre nós</span>
        <a href="index.php">Nossa história</a>
        <a href="index.php">Lojas e parceiros</a>
    </div>

    <div class="footer-column">
        <span>Empresa</span>
        <a href="index.php">Atendimento</a>
        <a href="index.php">Trocas e devoluções</a>
        <a href="admin/">Painel do administrador</a>
    </div>

    <div class="footer-column">
        <span>CNPJ</span>
        <p>00.000.000/0000-00</p>
        <p>Ratanabá — Amazônia</p>
    </div>
</footer>
<?php } ?>

<!-- ================= CARRINHO ================= -->
<div class="overlay" id="overlay-carrinho">
    <section class="cart-modal" role="dialog" aria-modal="true" aria-labelledby="titulo-carrinho">

        <div class="cart-header">
            <button type="button" onclick="fecharCarrinho()">
                <?php echo icone("fechar", 16); ?> Fechar carrinho
            </button>
            <h2 id="titulo-carrinho">Carrinho</h2>
            <span><?php echo str_pad(total_itens_carrinho(), 2, "0", STR_PAD_LEFT); ?> itens</span>
        </div>

        <?php if (empty($itens)) { ?>

            <div class="empty-cart">
                <div class="empty-icon"><?php echo icone("sacola", 34); ?></div>
                <span>SEU CARRINHO ESTÁ VAZIO</span>
                <h3>Seu próximo upgrade<br>está a poucos cliques.</h3>
                <p>Explore nossa seleção de tecnologia e acessórios.</p>
                <button type="button" onclick="fecharCarrinho()">
                    Explorar produtos <?php echo icone("avancar", 18); ?>
                </button>
            </div>

        <?php } else { ?>

            <div class="cart-table">
                <div class="cart-table-head">
                    <span>Produto</span><span>Nome</span><span>Quantidade</span><span></span><span>Preço</span>
                </div>

                <?php foreach ($itens as $item) { ?>
                    <div class="cart-row">
                        <div class="cart-photo">
                            <img src="<?php echo e($item["imagem"]); ?>" alt="<?php echo e($item["nome"]); ?>">
                        </div>

                        <div class="cart-name">
                            <strong><?php echo e($item["nome"]); ?></strong>
                        </div>

                        <form class="cart-qtd" action="carrinho.php" method="post">
                            <input type="hidden" name="acao" value="alterar">
                            <input type="hidden" name="id" value="<?php echo $item["id"]; ?>">
                            <input type="hidden" name="voltar" value="<?php echo $voltar; ?>">
                            <input type="number" name="quantidade" min="1"
                                   value="<?php echo $item["quantidade"]; ?>"
                                   onchange="this.form.submit()" aria-label="Quantidade">
                        </form>

                        <form class="cart-remove" action="carrinho.php" method="post">
                            <input type="hidden" name="acao" value="remover">
                            <input type="hidden" name="id" value="<?php echo $item["id"]; ?>">
                            <input type="hidden" name="voltar" value="<?php echo $voltar; ?>">
                            <button type="submit" class="remove-item"
                                    aria-label="Remover <?php echo e($item["nome"]); ?>">
                                <?php echo icone("lixeira", 17); ?>
                            </button>
                        </form>

                        <strong class="cart-value"><?php echo dinheiro($item["preco"]); ?></strong>
                    </div>
                <?php } ?>
            </div>

            <div class="cart-footer">
                <div class="cart-total">
                    <div class="cart-frete">
                        <?php
                        // mantém os parâmetros da página atual (id, categoria, busca…)
                        $parametros_cep = $_GET;
                        unset($parametros_cep["cep_frete"]);
                        $parametros_cep["carrinho"] = "1";
                        ?>
                        <form method="get" action="">
                            <?php foreach ($parametros_cep as $nome_param => $valor_param) { ?>
                                <input type="hidden" name="<?php echo e($nome_param); ?>"
                                       value="<?php echo e($valor_param); ?>">
                            <?php } ?>
                            <input type="text" name="cep_frete" maxlength="9" placeholder="00000-000"
                                   value="<?php echo isset($_SESSION["cep_frete"]) ? formatar_cep($_SESSION["cep_frete"]) : ""; ?>"
                                   aria-label="CEP para frete">
                            <button type="submit">Calcular</button>
                        </form>
                    </div>

                    <?php if (isset($_SESSION["erro_cep"])) { ?>
                        <p class="cart-frete-info erro"><?php echo e($_SESSION["erro_cep"]); ?></p>
                    <?php } elseif ($frete) { ?>
                        <p class="cart-frete-info">
                            <?php if ($endereco) { ?>
                                <?php echo e($endereco["localidade"]); ?>/<?php echo e($endereco["uf"]); ?>
                            <?php } else { ?>
                                <?php echo e($frete["regiao"]); ?>
                            <?php } ?>
                            · <?php echo $frete["prazo"]; ?> dias úteis
                        </p>
                    <?php } else { ?>
                        <small>Frete grátis acima de <?php echo dinheiro(FRETE_GRATIS); ?>.</small>
                    <?php } ?>

                    <dl class="cart-resumo">
                        <div>
                            <dt>Subtotal</dt>
                            <dd><?php echo dinheiro($subtotal); ?></dd>
                        </div>
                        <div>
                            <dt>Frete</dt>
                            <dd class="<?php echo ($frete && $frete["valor"] == 0) ? "texto-gratis" : (($frete && $frete["valor"] > 0) ? "texto-frete" : ""); ?>">
                                <?php if ($frete) { ?>
                                    <?php echo $frete["valor"] > 0 ? dinheiro($frete["valor"]) : "Grátis"; ?>
                                <?php } else { ?>
                                    a calcular
                                <?php } ?>
                            </dd>
                        </div>
                    </dl>

                    <div class="cart-total-linha">
                        <span>Total do pedido</span>
                        <strong><?php echo dinheiro($total); ?></strong>
                    </div>

                    <?php if ($cliente) { ?>
                        <form action="finalizar_compra.php" method="post">
                            <button type="submit">
                                Finalizar compra <?php echo icone("avancar", 18); ?>
                            </button>
                        </form>
                    <?php } else { ?>
                        <button type="button" onclick="fecharCarrinho(); abrirLogin();">
                            Entrar para finalizar <?php echo icone("avancar", 18); ?>
                        </button>
                    <?php } ?>
                </div>
            </div>

        <?php } ?>
    </section>
</div>

<!-- ================= LOGIN ================= -->
<div class="overlay" id="overlay-login">
    <div class="modal-caixa" role="dialog" aria-modal="true" aria-labelledby="titulo-login">
        <div class="modal-topo">
            <button type="button" onclick="fecharLogin()">
                <?php echo icone("fechar", 15); ?> Fechar
            </button>
            <span></span>
        </div>

        <form class="modal-form" action="entrar.php" method="post">
            <input type="hidden" name="voltar" value="<?php echo $voltar; ?>">

            <span class="form-step">ACESSAR CONTA</span>
            <h2 id="titulo-login">Entrar</h2>
            <p>Acesse para finalizar a compra e acompanhar seus pedidos.</p>

            <label>E-mail
                <input type="email" name="email" placeholder="voce@email.com" required>
            </label>

            <label>Senha
                <div class="password-field">
                    <input type="password" name="senha" placeholder="Sua senha" required>
                </div>
            </label>

            <?php if (isset($_SESSION["erro_login"])) { ?>
                <p class="alerta"><?php echo e($_SESSION["erro_login"]); ?></p>
                <?php unset($_SESSION["erro_login"]); ?>
            <?php } ?>

            <button type="submit">Entrar <?php echo icone("avancar", 16); ?></button>

            <p class="modal-rodape">Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
            <p class="modal-dica">Conta de teste: demo@nexus.test · senha 123456</p>
        </form>
    </div>
</div>

<?php if ($cliente) { ?>
    <!-- ================= MEUS PEDIDOS ================= -->
    <div class="overlay" id="overlay-pedidos">
        <div class="modal-caixa modal-caixa--grande" role="dialog" aria-modal="true" aria-labelledby="titulo-pedidos">
            <div class="modal-topo">
                <button type="button" onclick="fecharPedidos()">
                    <?php echo icone("fechar", 15); ?> Fechar
                </button>
                <span></span>
            </div>

            <div class="pedidos-topo">
                <span>HISTÓRICO</span>
                <h2 id="titulo-pedidos">Meus pedidos</h2>
                <p><?php echo e($cliente["nome"]); ?> · <?php echo e($cliente["email"]); ?></p>
            </div>

            <?php
            $id_cliente = (int) $cliente["id"];
            $pedidos = mysqli_query(
                $conexao,
                "SELECT c.id, c.criado_em, c.total, c.status,
                        (SELECT SUM(quantidade) FROM compra_itens WHERE compra_id = c.id) AS unidades
                   FROM compras c
                  WHERE c.cliente_id = $id_cliente
                  ORDER BY c.criado_em DESC
                  LIMIT 10"
            );
            ?>

            <?php if (mysqli_num_rows($pedidos) == 0) { ?>
                <p class="sem-pedidos">Você ainda não fez nenhuma compra.</p>
            <?php } else { ?>
                <table class="tabela-pedidos">
                    <thead>
                        <tr>
                            <th>Pedido</th>
                            <th>Data</th>
                            <th>Itens</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($pedido = mysqli_fetch_assoc($pedidos)) { ?>
                            <tr>
                                <td>#<?php echo $pedido["id"]; ?></td>
                                <td><?php echo date("d/m/Y", strtotime($pedido["criado_em"])); ?></td>
                                <td><?php echo (int) $pedido["unidades"]; ?></td>
                                <td><?php echo dinheiro($pedido["total"]); ?></td>
                                <td><span class="etiqueta"><?php echo e($pedido["status"]); ?></span></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>
        </div>
    </div>
<?php } ?>

<script src="js/script.js?v=<?php echo filemtime("js/script.js"); ?>"></script>

<?php if (isset($_GET["carrinho"])) { ?>
    <script>abrirCarrinho();</script>
<?php } ?>

<?php if (isset($_GET["logar"])) { ?>
    <script>abrirLogin();</script>
<?php } ?>

<?php if (isset($_GET["pedidos"])) { ?>
    <script>abrirPedidos();</script>
<?php } ?>

</body>
</html>
