<?php
require_once "data/auth-admin.php";
require_once "data/conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    $nome_mesa = trim($_POST['nome_mesa'] ?? '');
    $senha_mesa = trim($_POST['senha_mesa'] ?? '');
    $status_mesa = (($_POST['status_mesa'] ?? '') === 'inativa') ? 'inativa' : 'ativa';

    try {
        if ($acao === 'cadastrar' && $nome_mesa !== '' && $senha_mesa !== '') {
            $sql = "INSERT INTO mesas (nome_mesa, senha_mesa, status_mesa) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $nome_mesa, $senha_mesa, $status_mesa);
            $stmt->execute();

        } elseif ($acao === 'editar' && $nome_mesa !== '' && $senha_mesa !== '') {
            $id = (int) ($_POST['id_mesa'] ?? 0);
            $sql = "UPDATE mesas SET nome_mesa = ?, senha_mesa = ?, status_mesa = ? WHERE id_mesa = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $nome_mesa, $senha_mesa, $status_mesa, $id);
            $stmt->execute();

        } elseif ($acao === 'alternar_status') {
            $id = (int) ($_POST['id_mesa'] ?? 0);
            $novoStatus = (($_POST['status_atual'] ?? '') === 'ativa') ? 'inativa' : 'ativa';
            $sql = "UPDATE mesas SET status_mesa = ? WHERE id_mesa = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $novoStatus, $id);
            $stmt->execute();
        }

        header("Location: mesas.php?sucesso=1");
        exit;

    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() === 1062) {
            header("Location: mesas.php?erro=duplicado");
            exit;
        }
        throw $e;
    }
}

$busca = trim($_GET['busca'] ?? '');

if ($busca !== '') {
    $termo = "%" . $busca . "%";
    $stmtLista = $conn->prepare("SELECT * FROM mesas WHERE nome_mesa LIKE ? ORDER BY id_mesa ASC");
    $stmtLista->bind_param("s", $termo);
    $stmtLista->execute();
    $resultLista = $stmtLista->get_result();
    $mesas = $resultLista ? $resultLista->fetch_all(MYSQLI_ASSOC) : [];
} else {
    $resultLista = $conn->query("SELECT * FROM mesas ORDER BY id_mesa ASC");
    $mesas = $resultLista ? $resultLista->fetch_all(MYSQLI_ASSOC) : [];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mesas · Kyoto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/mesas.css">
    <link rel="stylesheet" href="css/header-admin.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
</head>

<body>
    <?php include "./view/header-admin.php" ?>

    <main>
        <div class="top-adm">
            <h1>Painel Administrativo das mesas</h1>
            <p>Edite ou adicione mesas de forma eficiente.</p>

            <div class="btns-top">
                <form action="mesas.php" method="GET" class="search-box">
                    <input type="text" name="busca" value="<?= htmlspecialchars($busca) ?>" placeholder="Buscar mesas"
                        class="search-input">
                    <svg class="lupa" aria-hidden="true" data-prefix="fal" data-icon="search" role="img"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                        <path fill="currentColor"
                            d="M508.5 481.6l-129-129c-2.3-2.3-5.3-3.5-8.5-3.5h-10.3C395 312 416 262.5 416 208 416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c54.5 0 104-21 141.1-55.2V371c0 3.2 1.3 6.2 3.5 8.5l129 129c4.7 4.7 12.3 4.7 17 0l9.9-9.9c4.7-4.7 4.7-12.3 0-17zM208 384c-97.3 0-176-78.7-176-176S110.7 32 208 32s176 78.7 176 176-78.7 176-176 176z">
                        </path>
                    </svg>
                </form>

                <button type="button" class="btn-nova">
                    Nova mesa <svg aria-hidden="true" data-prefix="fal" data-icon="plus" role="img"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                        <path fill="currentColor"
                            d="M376 232H216V72c0-4.42-3.58-8-8-8h-32c-4.42 0-8 3.58-8 8v160H8c-4.42 0-8 3.58-8 8v32c0 4.42 3.58 8 8 8h160v160c0 4.42 3.58 8 8 8h32c4.42 0 8-3.58 8-8V280h160c4.42 0 8-3.58 8-8v-32c0-4.42-3.58-8-8-8z">
                        </path>
                    </svg>
                </button>
            </div>
        </div>

        <div class="mesas">
            <?php if (empty($mesas)): ?>
                <p>Nenhuma mesa encontrada.</p>
            <?php else: ?>
                <?php foreach ($mesas as $mesa): ?>
                    <?php $isAtiva = ($mesa['status_mesa'] === 'ativa'); ?>
                    <div class="mesa <?= $isAtiva ? '' : 'inativa' ?>">
                        <div class="info-mesa">
                            <div class="detalhes-mesa">
                                <h2 class="texto-mesa"><?= htmlspecialchars($mesa['nome_mesa']) ?></h2>
                                <span class="badge-status <?= $isAtiva ? 'ativo' : 'inativo' ?>">
                                    <?= $isAtiva ? 'Ativa' : 'Inativa' ?>
                                </span>
                            </div>
                            <div class="btns-mesa">
                                <button type="button" class="btn-icone btn-editar" data-id="<?= $mesa['id_mesa'] ?>"
                                    data-nome="<?= htmlspecialchars($mesa['nome_mesa']) ?>"
                                    data-senha="<?= htmlspecialchars($mesa['senha_mesa']) ?>"
                                    data-status="<?= htmlspecialchars($mesa['status_mesa']) ?>" title="Editar mesa">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                                        <path
                                            d="M362.7 19.3L314.3 67.7 444.3 197.7l48.4-48.4c25-25 25-65.5 0-90.5L453.3 19.3c-25-25-65.5-25-90.5 0zm-71 71L58.6 323.5c-10.4 10.4-18 23.3-22.2 37.4L1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L421.7 220.3 291.7 90.3z" />
                                    </svg>
                                </button>

                                <form action="mesas.php" method="POST" style="display: inline;">
                                    <input type="hidden" name="acao" value="alternar_status">
                                    <input type="hidden" name="id_mesa" value="<?= $mesa['id_mesa'] ?>">
                                    <input type="hidden" name="status_atual"
                                        value="<?= htmlspecialchars($mesa['status_mesa']) ?>">
                                    <button type="submit" class="btn-icone"
                                        title="<?= $isAtiva ? 'Inativar mesa' : 'Ativar mesa' ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                                            <path fill="currentColor"
                                                d="M256 8C119.033 8 8 119.033 8 256s111.033 248 248 248 248-111.033 248-248S392.967 8 256 8zm141.421 106.579c73.176 73.175 77.05 187.301 15.964 264.865L132.556 98.615c77.588-61.105 191.709-57.193 264.865 15.964zM114.579 397.421c-73.176-73.175-77.05-187.301-15.964-264.865l280.829 280.829c-77.588 61.105-191.709 57.193-264.865-15.964z" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- MODAL DE ADICIONAR -->
        <dialog id="modal-adicionar-mesa" class="modal-kyoto">
            <form method="POST" action="mesas.php" class="modal-conteudo">
                <input type="hidden" name="acao" value="cadastrar">

                <div class="modal-header">
                    <h2>Nova Mesa</h2>
                    <button type="button" class="btn-fechar" aria-label="Fechar modal">&times;</button>
                </div>

                <div class="modal-campo">
                    <label for="add-nome-mesa">Nome e número da mesa</label>
                    <input type="text" id="add-nome-mesa" name="nome_mesa" required placeholder="Ex: Mesa 1">
                </div>

                <div class="modal-campo">
                    <label for="add-senha-mesa">Senha da mesa</label>

                    <div class="senha-wrapper">
                        <input type="password" id="add-senha-mesa" name="senha_mesa" required placeholder="Ex: 1234">

                        <button type="button" class="btn-olho" aria-label="Mostrar ou ocultar senha">
                            <svg class="olho-aberto" style="display: none;" width="20" height="20" fill="currentColor"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                                <path
                                    d="M160 256C160 185.3 217.3 128 288 128C358.7 128 416 185.3 416 256C416 326.7 358.7 384 288 384C217.3 384 160 326.7 160 256zM288 336C332.2 336 368 300.2 368 256C368 211.8 332.2 176 288 176C287.3 176 286.7 176 285.1 176C287.3 181.1 288 186.5 288 192C288 227.3 259.3 256 224 256C218.5 256 213.1 255.3 208 253.1C208 254.7 208 255.3 208 255.1C208 300.2 243.8 336 288 336L288 336zM95.42 112.6C142.5 68.84 207.2 32 288 32C368.8 32 433.5 68.84 480.6 112.6C527.4 156 558.7 207.1 573.5 243.7C576.8 251.6 576.8 260.4 573.5 268.3C558.7 304 527.4 355.1 480.6 399.4C433.5 443.2 368.8 480 288 480C207.2 480 142.5 443.2 95.42 399.4C48.62 355.1 17.34 304 2.461 268.3C-.8205 260.4-.8205 251.6 2.461 243.7C17.34 207.1 48.62 156 95.42 112.6V112.6zM288 80C222.8 80 169.2 109.6 128.1 147.7C89.6 183.5 63.02 225.1 49.44 256C63.02 286 89.6 328.5 128.1 364.3C169.2 402.4 222.8 432 288 432C353.2 432 406.8 402.4 447.9 364.3C486.4 328.5 512.1 286 526.6 256C512.1 225.1 486.4 183.5 447.9 147.7C406.8 109.6 353.2 80 288 80V80z" />
                            </svg>
                            <svg class="olho-fechado" width="20" height="20" fill="currentColor"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512">
                                <path
                                    d="M150.7 92.77C195 58.27 251.8 32 320 32C400.8 32 465.5 68.84 512.6 112.6C559.4 156 590.7 207.1 605.5 243.7C608.8 251.6 608.8 260.4 605.5 268.3C592.1 300.6 565.2 346.1 525.6 386.7L630.8 469.1C641.2 477.3 643.1 492.4 634.9 502.8C626.7 513.2 611.6 515.1 601.2 506.9L9.196 42.89C-1.236 34.71-3.065 19.63 5.112 9.196C13.29-1.236 28.37-3.065 38.81 5.112L150.7 92.77zM189.8 123.5L235.8 159.5C258.3 139.9 287.8 128 320 128C390.7 128 448 185.3 448 256C448 277.2 442.9 297.1 433.8 314.7L487.6 356.9C521.1 322.8 545.9 283.1 558.6 256C544.1 225.1 518.4 183.5 479.9 147.7C438.8 109.6 385.2 79.1 320 79.1C269.5 79.1 225.1 97.73 189.8 123.5L189.8 123.5zM394.9 284.2C398.2 275.4 400 265.9 400 255.1C400 211.8 364.2 175.1 320 175.1C319.3 175.1 318.7 176 317.1 176C319.3 181.1 320 186.5 320 191.1C320 202.2 317.6 211.8 313.4 220.3L394.9 284.2zM404.3 414.5L446.2 447.5C409.9 467.1 367.8 480 320 480C239.2 480 174.5 443.2 127.4 399.4C80.62 355.1 49.34 304 34.46 268.3C31.18 260.4 31.18 251.6 34.46 243.7C44 220.8 60.29 191.2 83.09 161.5L120.8 191.2C102.1 214.5 89.76 237.6 81.45 255.1C95.02 286 121.6 328.5 160.1 364.3C201.2 402.4 254.8 432 320 432C350.7 432 378.8 425.4 404.3 414.5H404.3zM192 255.1C192 253.1 192.1 250.3 192.3 247.5L248.4 291.7C258.9 312.8 278.5 328.6 302 333.1L358.2 378.2C346.1 381.1 333.3 384 319.1 384C249.3 384 191.1 326.7 191.1 255.1H192z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="modal-campo">
                    <label>Status</label>
                    <div class="status-selector">
                        <label class="status-option">
                            <input type="radio" name="status_mesa" value="ativa" checked>
                            <span class="status-pill ativo">Ativa</span>
                        </label>
                        <label class="status-option">
                            <input type="radio" name="status_mesa" value="inativa">
                            <span class="status-pill inativo">Inativa</span>
                        </label>
                    </div>
                </div>

                <div class="modal-acoes">
                    <button type="button" class="btn-cancelar">Cancelar</button>
                    <button type="submit" class="btn-salvar">Adicionar mesa</button>
                </div>
            </form>
        </dialog>

        <!-- MODAL DE EDITAR -->
        <dialog id="modal-editar-mesa" class="modal-kyoto">
            <form method="POST" action="mesas.php" class="modal-conteudo">
                <input type="hidden" name="acao" value="editar">
                <input type="hidden" name="id_mesa" id="edit-id-mesa">

                <div class="modal-header">
                    <h2>Editar Mesa</h2>
                    <button type="button" class="btn-fechar" aria-label="Fechar modal">&times;</button>
                </div>

                <div class="modal-campo">
                    <label for="edit-nome-mesa">Nome ou número da mesa</label>
                    <input type="text" id="edit-nome-mesa" name="nome_mesa" required placeholder="Ex: Mesa 1">
                </div>

                <div class="modal-campo">
                    <label for="edit-senha-mesa">Senha da mesa</label>

                    <div class="senha-wrapper">
                        <input type="password" id="edit-senha-mesa" name="senha_mesa" required
                            placeholder="Digite a senha">

                        <button type="button" class="btn-olho" aria-label="Mostrar ou ocultar senha">
                            <svg class="olho-aberto" style="display: none;" width="20" height="20" fill="currentColor"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                                <path
                                    d="M160 256C160 185.3 217.3 128 288 128C358.7 128 416 185.3 416 256C416 326.7 358.7 384 288 384C217.3 384 160 326.7 160 256zM288 336C332.2 336 368 300.2 368 256C368 211.8 332.2 176 288 176C287.3 176 286.7 176 285.1 176C287.3 181.1 288 186.5 288 192C288 227.3 259.3 256 224 256C218.5 256 213.1 255.3 208 253.1C208 254.7 208 255.3 208 255.1C208 300.2 243.8 336 288 336L288 336zM95.42 112.6C142.5 68.84 207.2 32 288 32C368.8 32 433.5 68.84 480.6 112.6C527.4 156 558.7 207.1 573.5 243.7C576.8 251.6 576.8 260.4 573.5 268.3C558.7 304 527.4 355.1 480.6 399.4C433.5 443.2 368.8 480 288 480C207.2 480 142.5 443.2 95.42 399.4C48.62 355.1 17.34 304 2.461 268.3C-.8205 260.4-.8205 251.6 2.461 243.7C17.34 207.1 48.62 156 95.42 112.6V112.6zM288 80C222.8 80 169.2 109.6 128.1 147.7C89.6 183.5 63.02 225.1 49.44 256C63.02 286 89.6 328.5 128.1 364.3C169.2 402.4 222.8 432 288 432C353.2 432 406.8 402.4 447.9 364.3C486.4 328.5 512.1 286 526.6 256C512.1 225.1 486.4 183.5 447.9 147.7C406.8 109.6 353.2 80 288 80V80z" />
                            </svg>
                            <svg class="olho-fechado" width="20" height="20" fill="currentColor"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512">
                                <path
                                    d="M150.7 92.77C195 58.27 251.8 32 320 32C400.8 32 465.5 68.84 512.6 112.6C559.4 156 590.7 207.1 605.5 243.7C608.8 251.6 608.8 260.4 605.5 268.3C592.1 300.6 565.2 346.1 525.6 386.7L630.8 469.1C641.2 477.3 643.1 492.4 634.9 502.8C626.7 513.2 611.6 515.1 601.2 506.9L9.196 42.89C-1.236 34.71-3.065 19.63 5.112 9.196C13.29-1.236 28.37-3.065 38.81 5.112L150.7 92.77zM189.8 123.5L235.8 159.5C258.3 139.9 287.8 128 320 128C390.7 128 448 185.3 448 256C448 277.2 442.9 297.1 433.8 314.7L487.6 356.9C521.1 322.8 545.9 283.1 558.6 256C544.1 225.1 518.4 183.5 479.9 147.7C438.8 109.6 385.2 79.1 320 79.1C269.5 79.1 225.1 97.73 189.8 123.5L189.8 123.5zM394.9 284.2C398.2 275.4 400 265.9 400 255.1C400 211.8 364.2 175.1 320 175.1C319.3 175.1 318.7 176 317.1 176C319.3 181.1 320 186.5 320 191.1C320 202.2 317.6 211.8 313.4 220.3L394.9 284.2zM404.3 414.5L446.2 447.5C409.9 467.1 367.8 480 320 480C239.2 480 174.5 443.2 127.4 399.4C80.62 355.1 49.34 304 34.46 268.3C31.18 260.4 31.18 251.6 34.46 243.7C44 220.8 60.29 191.2 83.09 161.5L120.8 191.2C102.1 214.5 89.76 237.6 81.45 255.1C95.02 286 121.6 328.5 160.1 364.3C201.2 402.4 254.8 432 320 432C350.7 432 378.8 425.4 404.3 414.5H404.3zM192 255.1C192 253.1 192.1 250.3 192.3 247.5L248.4 291.7C258.9 312.8 278.5 328.6 302 333.1L358.2 378.2C346.1 381.1 333.3 384 319.1 384C249.3 384 191.1 326.7 191.1 255.1H192z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="modal-campo">
                    <label>Status</label>
                    <div class="status-selector">
                        <label class="status-option">
                            <input type="radio" name="status_mesa" id="edit-status-ativa" value="ativa">
                            <span class="status-pill ativo">Ativa</span>
                        </label>
                        <label class="status-option">
                            <input type="radio" name="status_mesa" id="edit-status-inativa" value="inativa">
                            <span class="status-pill inativo">Inativa</span>
                        </label>
                    </div>
                </div>

                <div class="modal-acoes">
                    <button type="button" class="btn-cancelar">Cancelar</button>
                    <button type="submit" class="btn-salvar">Salvar alterações</button>
                </div>
            </form>
        </dialog>
    </main>

    <?php include "./view/footer.php" ?>

    <script>
        document.querySelectorAll('.senha-wrapper').forEach(wrapper => {
            const input = wrapper.querySelector('input');
            const btnOlho = wrapper.querySelector('.btn-olho');
            const olhoAberto = wrapper.querySelector('.olho-aberto');
            const olhoFechado = wrapper.querySelector('.olho-fechado');

            btnOlho.addEventListener('click', () => {
                const oculto = input.type === 'password';
                input.type = oculto ? 'text' : 'password';
                olhoAberto.style.display = oculto ? 'block' : 'none';
                olhoFechado.style.display = oculto ? 'none' : 'block';
            });
        });

        const modalAdicionar = document.getElementById('modal-adicionar-mesa');
        const modalEditar = document.getElementById('modal-editar-mesa');

        // Abre modal de adicionar
        document.querySelector('.btn-nova').addEventListener('click', () => {
            modalAdicionar.querySelector('form').reset();
            modalAdicionar.showModal();
        });

        // Abre modal de editar já preenchendo os dados da mesa clicada
        // Abre modal de editar já preenchendo os dados da mesa clicada
        document.querySelectorAll('.btn-editar').forEach(botao => {
            botao.addEventListener('click', () => {
                document.getElementById('edit-id-mesa').value = botao.getAttribute('data-id');
                document.getElementById('edit-nome-mesa').value = botao.getAttribute('data-nome');

                const inputSenhaEdit = document.getElementById('edit-senha-mesa');
                inputSenhaEdit.value = botao.getAttribute('data-senha');
                inputSenhaEdit.type = 'password';

                // Garante que o ícone do olho comece fechado
                const wrapper = inputSenhaEdit.closest('.senha-wrapper');
                wrapper.querySelector('.olho-aberto').style.display = 'none';
                wrapper.querySelector('.olho-fechado').style.display = 'block';

                const status = botao.getAttribute('data-status');
                if (status === 'inativa') {
                    document.getElementById('edit-status-inativa').checked = true;
                } else {
                    document.getElementById('edit-status-ativa').checked = true;
                }

                modalEditar.showModal();
            });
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