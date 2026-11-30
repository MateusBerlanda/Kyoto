document.addEventListener('DOMContentLoaded', () => {
    const modalEditar = document.getElementById('modalEditarProduto');
    const modalAdicionar = document.getElementById('modalAdicionarProduto');
    const btnNovoProduto = document.getElementById('btn-novo-produto');
    const listaProdutos = document.getElementById('lista-produtos');

    const btnAddOpcao = document.getElementById('btnAddOpcao');
    const listaOpcoesAdicionar = document.getElementById('lista-opcoes-adicionar');

    const btnAddOpcaoEditar = document.getElementById('btnAddOpcaoEditar');
    const listaOpcoesEditar = document.getElementById('lista-opcoes-editar');

    // LINHA DE SABORES
    function criarLinhaOpcao(container, nome = '', acrescimo = '0,00') {
        const linha = document.createElement('div');
        linha.classList.add('opcao-item');
        linha.innerHTML = `
            <input type="text" name="opcoes_nome[]" placeholder="Sabor (Ex: Laranja)" required>
            <input type="text" name="opcoes_acrescimo[]" placeholder="+ R$ 0,00" value="${acrescimo}">
            <button type="button" class="btn-remover-opcao" title="Remover">&times;</button>
        `;

        linha.querySelector('input[name="opcoes_nome[]"]').value = nome;

        linha.querySelector('.btn-remover-opcao').addEventListener('click', () => {
            linha.remove();
        });

        container.appendChild(linha);
        return linha;
    }

    // FOTO
    function configurarPreviewFoto(inputId) {
        const input = document.getElementById(inputId);
        if (!input) return;

        const fotoBox = input.closest('.foto-upload-group').querySelector('.foto-box');

        input.addEventListener('change', () => {
            const arquivo = input.files[0];
            if (!arquivo) return;

            const urlTemporaria = URL.createObjectURL(arquivo);
            fotoBox.style.padding = '0';
            fotoBox.innerHTML = `<img src="${urlTemporaria}" alt="Prévia da foto" class="preview-foto">`;
        });
    }

    configurarPreviewFoto('inputFotoAdicionar');
    configurarPreviewFoto('inputFotoEditar');

    // ABRIR MODAL E ADD PRODUTO
    if (btnNovoProduto && modalAdicionar) {
        btnNovoProduto.addEventListener('click', () => {
            modalAdicionar.style.display = 'flex';
        });
    }

    // Botões "+ Adicionar sabor" nos dois modais
    if (btnAddOpcao && listaOpcoesAdicionar) {
        btnAddOpcao.addEventListener('click', () => {
            const linha = criarLinhaOpcao(listaOpcoesAdicionar);
            linha.querySelector('input').focus();
        });
    }

    if (btnAddOpcaoEditar && listaOpcoesEditar) {
        btnAddOpcaoEditar.addEventListener('click', () => {
            const linha = criarLinhaOpcao(listaOpcoesEditar);
            linha.querySelector('input').focus();
        });
    }

    // ABRIR MODAL E EDITAR PRODUTOS
    if (listaProdutos && modalEditar) {
        const fotoBoxEditar = modalEditar.querySelector('.foto-box');

        listaProdutos.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-editar');
            if (!btn) return;

            document.getElementById('edit-id-produto').value = btn.dataset.id || '';
            document.getElementById('nomeProdutoEditar').value = btn.dataset.nome || '';
            document.getElementById('categoriaProdutoEditar').value = btn.dataset.categoria || '';
            document.getElementById('valorProdutoEditar').value = btn.dataset.preco || '';
            document.getElementById('quantidadeProdutoEditar').value = btn.dataset.quantidade || '';
            document.getElementById('unidadeProdutoEditar').value = btn.dataset.unidade || 'pecas';
            document.getElementById('serveMinEditar').value = btn.dataset.serveMin || '';
            document.getElementById('serveMaxEditar').value = btn.dataset.serveMax || '';
            document.getElementById('ingredientesProdutoEditar').value = btn.dataset.ingredientes || '';
            document.getElementById('descricaoProdutoEditar').value = btn.dataset.descricao || '';
            document.getElementById('statusProdutoEditar').value = btn.dataset.status || 'ativo';

            // Prévia da imagem atual
            if (fotoBoxEditar) {
                if (btn.dataset.imagem) {
                    fotoBoxEditar.style.padding = '0';
                    fotoBoxEditar.innerHTML = `<img src="${btn.dataset.imagem}" alt="Foto atual" class="preview-foto">`;
                } else {
                    fotoBoxEditar.style.padding = '14px';
                    fotoBoxEditar.innerHTML = `<span>Editar Foto</span>`;
                }
            }

            // Opções / sabores cadastrados
            document.getElementById('tituloGrupoEditar').value = btn.dataset.tituloGrupo || '';
            if (listaOpcoesEditar) {
                listaOpcoesEditar.innerHTML = '';
                if (btn.dataset.opcoes) {
                    const opcoes = JSON.parse(btn.dataset.opcoes);
                    opcoes.forEach((op) => {
                        const acrescimoFormatado = Number(op.acrescimo).toFixed(2).replace('.', ',');
                        criarLinhaOpcao(listaOpcoesEditar, op.nome, acrescimoFormatado);
                    });
                }
            }

            modalEditar.style.display = 'flex';
        });
    }

    // Fechar modais (botão X e Cancelar)
    document.querySelectorAll('.modal-overlay').forEach((modal) => {
        const btnFechar = modal.querySelector('.btn-close-modal');
        const btnCancelar = modal.querySelector('.btn-cancelar');

        if (btnFechar) {
            btnFechar.addEventListener('click', () => {
                modal.style.display = 'none';
            });
        }

        if (btnCancelar) {
            btnCancelar.addEventListener('click', () => {
                modal.style.display = 'none';
            });
        }
    });

    // Busca instantânea na barra superior
    const searchInput = document.querySelector('.search-input');
    if (searchInput && listaProdutos) {
        searchInput.closest('form')?.addEventListener('submit', (e) => e.preventDefault());

        searchInput.addEventListener('input', () => {
            const termo = searchInput.value.toLowerCase().trim();
            listaProdutos.querySelectorAll('.produto').forEach((card) => {
                const nome = card.querySelector('h2')?.textContent.toLowerCase() || '';
                card.style.display = nome.includes(termo) ? 'flex' : 'none';
            });
        });
    }
});