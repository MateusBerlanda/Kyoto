document.addEventListener('DOMContentLoaded', () => {
    const modalEditar = document.getElementById('modalEditarProduto');
    const modalAdicionar = document.getElementById('modalAdicionarProduto');
    const btnNovoProduto = document.getElementById('btn-novo-produto');
    const listaProdutos = document.getElementById('lista-produtos');

    btnNovoProduto.addEventListener('click', () => {
        modalAdicionar.style.display = 'flex';
    });

    listaProdutos.addEventListener('click', (e) => {
        if (e.target.closest('.btn-editar')) {
            modalEditar.style.display = 'flex';
        }
    });

    document.querySelectorAll('.modal-overlay').forEach((modal) => {
        const btnFechar = modal.querySelector('.btn-close-modal');
        const btnCancelar = modal.querySelector('.btn-cancelar');

        btnFechar.addEventListener('click', () => {
            modal.style.display = 'none';
        });

        btnCancelar.addEventListener('click', () => {
            modal.style.display = 'none';
        });
    });
});