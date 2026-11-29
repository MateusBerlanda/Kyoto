<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mesas · Kyoto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/mesas.css">
    <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bangers&family=Bebas+Neue&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Luckiest+Guy&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap"
        rel="stylesheet">
</head>

<body>
    <?php include "./view/header-admin.php" ?>

    <div class="top-adm">
        <h1>Painel Administrativo das mesas</h1>
        <p>Edite ou adicione mesas de forma eficiente.</p>

        <div class="btns-top">
            <form action="" class="search-box">
                <input type="text" placeholder="Buscar mesas" class="search-input">
                <svg class="lupa" aria-hidden="true" data-prefix="fal" data-icon="search" role="img"
                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                    class="svg-inline--fa fa-search fa-w-16 fa-7x">
                    <path fill="currentColor"
                        d="M508.5 481.6l-129-129c-2.3-2.3-5.3-3.5-8.5-3.5h-10.3C395 312 416 262.5 416 208 416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c54.5 0 104-21 141.1-55.2V371c0 3.2 1.3 6.2 3.5 8.5l129 129c4.7 4.7 12.3 4.7 17 0l9.9-9.9c4.7-4.7 4.7-12.3 0-17zM208 384c-97.3 0-176-78.7-176-176S110.7 32 208 32s176 78.7 176 176-78.7 176-176 176z"
                        class=""></path>
                </svg>
            </form>

            <button class="btn-nova">
                Nova mesa <svg aria-hidden="true" data-prefix="fal" data-icon="plus" role="img"
                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"
                    class="svg-inline--fa fa-plus fa-w-12 fa-7x">
                    <path fill="currentColor"
                        d="M376 232H216V72c0-4.42-3.58-8-8-8h-32c-4.42 0-8 3.58-8 8v160H8c-4.42 0-8 3.58-8 8v32c0 4.42 3.58 8 8 8h160v160c0 4.42 3.58 8 8 8h32c4.42 0 8-3.58 8-8V280h160c4.42 0 8-3.58 8-8v-32c0-4.42-3.58-8-8-8z"
                        class=""></path>
                </svg>
            </button>
        </div>
    </div>

    <div class="mesas">
        <div class="mesa">
            <div class="info-mesa">
                <h2 class="texto-mesa">Mesa x</h2>
                <div class="btns-mesa">
                    <button class="btn-icone btn-editar" id="btn-editar">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                            <path
                                d="M362.7 19.3L314.3 67.7 444.3 197.7l48.4-48.4c25-25 25-65.5 0-90.5L453.3 19.3c-25-25-65.5-25-90.5 0zm-71 71L58.6 323.5c-10.4 10.4-18 23.3-22.2 37.4L1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L421.7 220.3 291.7 90.3z" />
                        </svg>
                    </button>

                    <button class="btn-icone" id="btn-bloquear">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                            <path fill="currentColor"
                                d="M256 8C119.033 8 8 119.033 8 256s111.033 248 248 248 248-111.033 248-248S392.967 8 256 8zm141.421 106.579c73.176 73.175 77.05 187.301 15.964 264.865L132.556 98.615c77.588-61.105 191.709-57.193 264.865 15.964zM114.579 397.421c-73.176-73.175-77.05-187.301-15.964-264.865l280.829 280.829c-77.588 61.105-191.709 57.193-264.865-15.964z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DE ADICIONAR -->
    <dialog id="modal-adicionar-mesa" class="modal-kyoto">
        <form method="POST" action="adicionar_mesa.php" class="modal-conteudo">
            <div class="modal-header">
                <h2>Nova Mesa</h2>
                <button type="button" class="btn-fechar" aria-label="Fechar modal">&times;</button>
            </div>

            <div class="modal-campo">
                <label for="add-nome-mesa">Nome ou número da mesa</label>
                <input type="text" id="add-nome-mesa" name="nome_mesa" required placeholder="Ex: Mesa 1">
            </div>

            <div class="modal-campo">
                <label for="add-status-mesa">Status</label>
                <select id="add-status-mesa" name="status_mesa">
                    <option value="ativa">Ativa (Disponível)</option>
                    <option value="bloqueada">Bloqueada / Inativa</option>
                </select>
            </div>

            <div class="modal-acoes">
                <button type="button" class="btn-cancelar">Cancelar</button>
                <button type="submit" class="btn-salvar">Adicionar mesa</button>
            </div>
        </form>
    </dialog>

    <!-- MODAL DE EDITAR -->
    <dialog id="modal-editar-mesa" class="modal-kyoto">
        <form method="POST" action="editar_mesa.php" class="modal-conteudo">
            <div class="modal-header">
                <h2>Editar Mesa</h2>
                <button type="button" class="btn-fechar" aria-label="Fechar modal">&times;</button>
            </div>

            <input type="hidden" name="id_mesa" id="edit-id-mesa">

            <div class="modal-campo">
                <label for="edit-nome-mesa">Nome ou número da mesa</label>
                <input type="text" id="edit-nome-mesa" name="nome_mesa" required placeholder="Ex: Mesa 1">
            </div>

            <div class="modal-campo">
                <label for="edit-status-mesa">Status</label>
                <select id="edit-status-mesa" name="status_mesa">
                    <option value="ativa">Ativa (Disponível)</option>
                    <option value="bloqueada">Bloqueada / Inativa</option>
                </select>
            </div>

            <div class="modal-acoes">
                <button type="button" class="btn-cancelar">Cancelar</button>
                <button type="submit" class="btn-salvar">Salvar alterações</button>
            </div>
        </form>
    </dialog>

    <?php include "./view/footer.php" ?>

    <script>
        const modalAdicionar = document.getElementById('modal-adicionar-mesa');
        const modalEditar = document.getElementById('modal-editar-mesa');

        // Abre modal de adicionar
        document.querySelector('.btn-nova').addEventListener('click', () => {
            modalAdicionar.querySelector('form').reset();
            modalAdicionar.showModal();
        });

        // Abre modal de editar
        document.querySelectorAll('.btn-editar').forEach(botao => {
            botao.addEventListener('click', () => modalEditar.showModal());
        });

        // Controla fechamento (botão X, Cancelar e clique no fundo escuro) para qualquer modal
        document.querySelectorAll('.modal-kyoto').forEach(modal => {
            modal.querySelector('.btn-fechar').addEventListener('click', () => modal.close());
            modal.querySelector('.btn-cancelar').addEventListener('click', () => modal.close());

            modal.addEventListener('click', (e) => {
                if (e.target === modal) modal.close();
            });
        });
    </script>
</body>

</html>