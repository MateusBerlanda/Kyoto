<?php
require_once "data/auth-mesa.php";
require_once "data/conexao.php";

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/carrinho.css">
    <title>Carrinho · Kyoto</title>
    <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
</head>

<body>
    <main class="carrinho-container">
        <a href="#" class="voltar">
            <svg viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M7 1 3 5l4 4" />
            </svg>
            VOLTAR
        </a>

        <div class="carrinho-conteudo">
            <section class="itens" id="lista-itens">
                <article class="item-card" data-preco="34.90"
                    data-descricao="Uramaki clássico refrescante com 8 unidades, finalizado com gergelim torrado."
                    data-ingredientes="Arroz japonês (shari), alga nori, kani kama, manga, pepino japonês, cream cheese e gergelim.">

                    <div class="item-img-wrapper">
                        <button type="button" class="btn-info"
                            aria-label="Ver informações de California Roll">i</button>
                        <img class="item-img" src="img/Roll California Crab 1.png" alt="California Roll">
                    </div>

                    <div class="item-info">
                        <h2>California Roll</h2>
                        <p class="item-preco">R$ 34,90</p>
                    </div>
                    <div class="acoes-item">
                        <div class="quantidade">
                            <button type="button" class="btn-menos" aria-label="Diminuir quantidade">-</button>
                            <span class="valor">1</span>
                            <button type="button" class="btn-mais" aria-label="Aumentar quantidade">+</button>
                        </div>
                        <button type="button" class="btn-excluir" aria-label="Remover California Roll do carrinho">
                            <svg viewBox="0 0 448 512" width="18" height="18" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                            </svg>
                        </button>
                    </div>
                </article>

                <article class="item-card" data-preco="39.90"
                    data-descricao="10 fatias frescas de salmão selecionado, cortadas na hora. Acompanha shoyu e wasabi."
                    data-ingredientes="Salmão fresco, gergelim, cebolinha, gengibre em conserva (gari) e raiz-forte (wasabi).">

                    <div class="item-img-wrapper">
                        <button type="button" class="btn-info" aria-label="Ver informações de Sashimi">i</button>
                        <img class="item-img" src="img/03_sashimi_de_salmao 1.png" alt="Sashimi">
                    </div>

                    <div class="item-info">
                        <h2>Sashimi</h2>
                        <p class="item-preco">R$ 39,90</p>
                    </div>
                    <div class="acoes-item">
                        <div class="quantidade">
                            <button type="button" class="btn-menos" aria-label="Diminuir quantidade">-</button>
                            <span class="valor">1</span>
                            <button type="button" class="btn-mais" aria-label="Aumentar quantidade">+</button>
                        </div>
                        <button type="button" class="btn-excluir" aria-label="Remover Sashimi do carrinho">
                            <svg viewBox="0 0 448 512" width="18" height="18" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                            </svg>
                        </button>
                    </div>
                </article>

                <article class="item-card" data-preco="20.00"
                    data-descricao="Refrigerante japonês tradicional gaseificado com a clássica bolinha de vidro na tampa (200ml)."
                    data-ingredientes="Água gaseificada, açúcar, xarope de frutose, acidulante ácido cítrico e aromatizante natural.">

                    <div class="item-img-wrapper">
                        <button type="button" class="btn-info" aria-label="Ver informações de Ramune Hata">i</button>
                        <img class="item-img" src="img/hata.png" alt="Ramune Hata">
                    </div>

                    <div class="item-info">
                        <h2>Ramune Hata</h2>
                        <p class="item-preco">R$ 20,00</p>
                    </div>
                    <div class="acoes-item">
                        <div class="quantidade">
                            <button type="button" class="btn-menos" aria-label="Diminuir quantidade">-</button>
                            <span class="valor">1</span>
                            <button type="button" class="btn-mais" aria-label="Aumentar quantidade">+</button>
                        </div>
                        <button type="button" class="btn-excluir" aria-label="Remover Ramune Hata do carrinho">
                            <svg viewBox="0 0 448 512" width="18" height="18" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                            </svg>
                        </button>
                    </div>
                </article>

                <p class="carrinho-vazio" id="carrinho-vazio" style="display: none;">
                    Seu carrinho está vazio.
                </p>
                <p class="msg-enviado" id="msg-enviado" style="display: none;">Seu pedido foi enviado para a cozinha!
                </p>
            </section>

            <aside class="pedido">
                <h2>Seu pedido</h2>

                <div class="pedido-linhas">
                    <div class="pedido-linha">
                        <span>Total de unidades:</span>
                        <strong id="total-unidades">0</strong>
                    </div>
                </div>

                <hr>

                <div class="valor-pedido">
                    <span>Valor do pedido:</span>
                    <strong id="valor-total">R$ 94,80</strong>
                </div>

                <button type="button" class="btn-finalizar" id="btn-finalizar">Finalizar pedido</button>
            </aside>
        </div>
    </main>

    <!-- Modal de Informações do Produto -->
    <div class="modal-overlay" id="modal-info" aria-hidden="true">
        <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="modal-titulo">
            <button type="button" class="modal-fechar" id="btn-fechar-modal" aria-label="Fechar modal">&times;</button>

            <div class="modal-header">
                <img id="modal-img" src="" alt="">
                <div>
                    <h3 id="modal-titulo">Nome do Produto</h3>
                    <span id="modal-preco" class="modal-preco">R$ 0,00</span>
                </div>
            </div>

            <div class="modal-body">
                <p id="modal-descricao" class="modal-descricao"></p>
                <div class="modal-ingredientes-box">
                    <strong>Ingredientes:</strong>
                    <p id="modal-ingredientes"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const totalUnidadesEl = document.getElementById('total-unidades');
        const valorTotalEl = document.getElementById('valor-total');
        const carrinhoVazioEl = document.getElementById('carrinho-vazio');
        const btnFinalizar = document.getElementById('btn-finalizar');
        const msg = document.getElementById('msg-enviado');

        // Elementos do Modal
        const modalOverlay = document.getElementById('modal-info');
        const btnFecharModal = document.getElementById('btn-fechar-modal');
        const modalImg = document.getElementById('modal-img');
        const modalTitulo = document.getElementById('modal-titulo');
        const modalPreco = document.getElementById('modal-preco');
        const modalDescricao = document.getElementById('modal-descricao');
        const modalIngredientes = document.getElementById('modal-ingredientes');

        function formatarMoeda(valor) {
            return valor.toLocaleString('pt-BR', {
                style: 'currency',
                currency: 'BRL'
            });
        }

        function abrirModal(card) {
            const titulo = card.querySelector('h2').textContent;
            const preco = card.querySelector('.item-preco').textContent;
            const imgSrc = card.querySelector('.item-img').src;
            const descricao = card.dataset.descricao || '';
            const ingredientes = card.dataset.ingredientes || '';

            modalTitulo.textContent = titulo;
            modalPreco.textContent = preco;
            modalImg.src = imgSrc;
            modalImg.alt = titulo;
            modalDescricao.textContent = descricao;
            modalIngredientes.textContent = ingredientes;

            modalOverlay.classList.add('ativo');
            modalOverlay.setAttribute('aria-hidden', 'false');
        }

        function fecharModal() {
            modalOverlay.classList.remove('ativo');
            modalOverlay.setAttribute('aria-hidden', 'true');
        }

        btnFecharModal.addEventListener('click', fecharModal);

        // Fecha ao clicar fora da caixinha branca
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                fecharModal();
            }
        });

        // Fecha ao apertar ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalOverlay.classList.contains('ativo')) {
                fecharModal();
            }
        });

        btnFinalizar.addEventListener('click', () => {
            document.querySelectorAll('.item-card').forEach(card => {
                card.remove();
            });

            atualizarResumo();

            carrinhoVazioEl.style.display = 'none';
            msg.style.display = 'block';
        });

        function atualizarResumo() {
            const cardsAtivos = document.querySelectorAll('.item-card');
            let totalUnidades = 0;
            let valorTotal = 0;

            cardsAtivos.forEach(card => {
                const preco = parseFloat(card.dataset.preco);
                const qtd = parseInt(card.querySelector('.valor').textContent, 10);
                totalUnidades += qtd;
                valorTotal += preco * qtd;
            });

            totalUnidadesEl.textContent = totalUnidades;
            valorTotalEl.textContent = formatarMoeda(valorTotal);

            const vazio = cardsAtivos.length === 0;
            carrinhoVazioEl.style.display = vazio ? 'block' : 'none';
            btnFinalizar.disabled = vazio;
        }

        document.querySelectorAll('.item-card').forEach(card => {
            const btnMenos = card.querySelector('.btn-menos');
            const btnMais = card.querySelector('.btn-mais');
            const btnExcluir = card.querySelector('.btn-excluir');
            const btnInfo = card.querySelector('.btn-info');
            const valorEl = card.querySelector('.valor');

            let quantidade = 1;
            const minimo = 1;

            function atualizarItem() {
                valorEl.textContent = quantidade;
                btnMenos.disabled = quantidade <= minimo;
                atualizarResumo();
            }

            btnInfo.addEventListener('click', () => abrirModal(card));

            btnMais.addEventListener('click', () => {
                quantidade += 1;
                atualizarItem();
            });

            btnMenos.addEventListener('click', () => {
                if (quantidade > minimo) {
                    quantidade -= 1;
                    atualizarItem();
                }
            });

            btnExcluir.addEventListener('click', () => {
                card.remove();
                atualizarResumo();
            });

            atualizarItem();
        });
    </script>
</body>

</html>