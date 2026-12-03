/* ============================================================
   NEXO TECH — JavaScript do site
   Popups, menu de categorias, galeria, quantidade e carrossel.
   ============================================================ */

/* ---------- Menu de categorias ---------- */

function alternarCategorias() {
    var menu = document.getElementById("dropdown-categorias");
    var botao = document.querySelector(".category-trigger");

    if (!menu) {
        return;
    }

    menu.hidden = !menu.hidden;

    if (botao) {
        botao.setAttribute("aria-expanded", menu.hidden ? "false" : "true");
    }
}

/* ---------- Carrinho ---------- */

function abrirCarrinho() {
    fecharTudo();

    var overlay = document.getElementById("overlay-carrinho");

    if (overlay) {
        overlay.classList.add("aberto");
        document.body.style.overflow = "hidden";
    }
}

function fecharCarrinho() {
    var overlay = document.getElementById("overlay-carrinho");

    if (overlay) {
        overlay.classList.remove("aberto");
        document.body.style.overflow = "";
    }
}

/* ---------- Login ---------- */

function abrirLogin() {
    fecharTudo();

    var overlay = document.getElementById("overlay-login");

    if (overlay) {
        overlay.classList.add("aberto");
        document.body.style.overflow = "hidden";

        var campo = overlay.querySelector('input[name="email"]');

        if (campo) {
            campo.focus();
        }
    }
}

function fecharLogin() {
    var overlay = document.getElementById("overlay-login");

    if (overlay) {
        overlay.classList.remove("aberto");
        document.body.style.overflow = "";
    }
}

/* ---------- Meus pedidos ---------- */

function abrirPedidos() {
    fecharTudo();

    var overlay = document.getElementById("overlay-pedidos");

    if (overlay) {
        overlay.classList.add("aberto");
        document.body.style.overflow = "hidden";
    }
}

function fecharPedidos() {
    var overlay = document.getElementById("overlay-pedidos");

    if (overlay) {
        overlay.classList.remove("aberto");
        document.body.style.overflow = "";
    }
}

/* ---------- Fecha ao clicar fora ou apertar Esc ---------- */

function fecharTudo() {
    fecharCarrinho();
    fecharLogin();
    fecharPedidos();
}

/* ---------- Galeria do produto ---------- */

function trocarFoto(botao, caminho) {
    var principal = document.getElementById("foto-principal");

    if (principal) {
        principal.src = caminho;
    }

    var miniaturas = document.querySelectorAll(".thumbnails button");

    for (var i = 0; i < miniaturas.length; i++) {
        miniaturas[i].classList.remove("active");
    }

    botao.classList.add("active");
}

/* ---------- Quantidade ---------- */

function mudarQuantidade(diferenca) {
    var campo = document.getElementById("quantidade");

    if (!campo) {
        return;
    }

    var minimo = parseInt(campo.min, 10) || 1;
    var maximo = parseInt(campo.max, 10) || 99;
    var valor = parseInt(campo.value, 10) + diferenca;

    if (valor < minimo) {
        valor = minimo;
    }

    if (valor > maximo) {
        valor = maximo;
    }

    campo.value = valor;
    sincronizarQuantidade();
}

function sincronizarQuantidade() {
    var campo = document.getElementById("quantidade");
    var enviada = document.getElementById("quantidade-enviada");

    if (campo && enviada) {
        enviada.value = campo.value;
    }
}

/* ---------- Senha visível ---------- */

function mostrarSenha() {
    var campo = document.getElementById("senha");

    if (campo) {
        campo.type = campo.type === "password" ? "text" : "password";
    }
}

/* ---------- Carrossel dos recomendados ---------- */

function configurarCarrossel() {
    var linha = document.getElementById("linha-recomendados");
    var botoes = document.querySelectorAll(".carousel-buttons button");

    if (!linha || botoes.length === 0) {
        return;
    }

    function atualizar() {
        var temRolagem = linha.scrollWidth > linha.clientWidth + 4;
        var noInicio = linha.scrollLeft <= 2;
        var noFim = linha.scrollLeft + linha.clientWidth >= linha.scrollWidth - 2;

        botoes[0].disabled = !temRolagem || noInicio;
        botoes[1].disabled = !temRolagem || noFim;
    }

    botoes.forEach(function (botao) {
        botao.addEventListener("click", function () {
            var cartao = linha.querySelector(".product-card");
            var passo = cartao ? cartao.offsetWidth + 20 : 300;

            linha.scrollBy({ left: passo * Number(botao.dataset.rolar), behavior: "smooth" });
        });
    });

    linha.addEventListener("scroll", atualizar);
    window.addEventListener("resize", atualizar);
    atualizar();
}

/* ---------- Inicialização ---------- */

document.addEventListener("DOMContentLoaded", function () {
    configurarCarrossel();

    // Fecha os popups ao clicar no fundo escuro
    document.querySelectorAll(".overlay").forEach(function (overlay) {
        overlay.addEventListener("mousedown", function (evento) {
            if (evento.target === overlay) {
                fecharTudo();
            }
        });
    });

    // Esc fecha os popups e o menu
    document.addEventListener("keydown", function (evento) {
        if (evento.key !== "Escape") {
            return;
        }

        fecharTudo();

        var menu = document.getElementById("dropdown-categorias");

        if (menu && !menu.hidden) {
            menu.hidden = true;
        }
    });

    // Clique fora fecha o menu de categorias
    document.addEventListener("click", function (evento) {
        var menu = document.getElementById("dropdown-categorias");
        var botao = document.querySelector(".category-trigger");

        if (!menu || menu.hidden) {
            return;
        }

        if (!menu.contains(evento.target) && !(botao && botao.contains(evento.target))) {
            menu.hidden = true;
        }
    });

    // Sincroniza a quantidade digitada com o campo escondido do formulário
    var quantidade = document.getElementById("quantidade");

    if (quantidade) {
        quantidade.addEventListener("change", sincronizarQuantidade);
        quantidade.addEventListener("input", sincronizarQuantidade);
    }

    // Atalho Ctrl/Cmd + K leva o foco para a busca
    document.addEventListener("keydown", function (evento) {
        if ((evento.ctrlKey || evento.metaKey) && evento.key.toLowerCase() === "k") {
            var busca = document.querySelector(".search-box input");

            if (busca) {
                evento.preventDefault();
                busca.focus();
            }
        }
    });

    // Máscara simples de CEP: 00000-000
    document.querySelectorAll('input[name="cep_frete"], #cep').forEach(function (campo) {
        campo.addEventListener("input", function () {
            var numeros = campo.value.replace(/\D/g, "").slice(0, 8);

            campo.value = numeros.length > 5
                ? numeros.slice(0, 5) + "-" + numeros.slice(5)
                : numeros;
        });
    });
});
