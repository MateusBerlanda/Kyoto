<?php
require_once "data/auth-admin.php";
require_once "data/conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    $nome_mesa = trim($_POST['nome_mesa'] ?? '');
    $status_mesa = (($_POST['status_mesa'] ?? '') === 'inativa') ? 'inativa' : 'ativa';

    try {
        if ($acao === 'cadastrar' && $nome_mesa !== '') {
            $sql = "INSERT INTO mesas (nome_mesa, status_mesa) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $nome_mesa, $status_mesa);
            $stmt->execute();

        } elseif ($acao === 'editar' && $nome_mesa !== '') {
            $id = (int) ($_POST['id_mesa'] ?? 0);
            $sql = "UPDATE mesas SET nome_mesa = ?, status_mesa = ? WHERE id_mesa = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $nome_mesa, $status_mesa, $id);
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
                    <label for="add-nome-mesa">Nome ou número da mesa</label>
                    <input type="text" id="add-nome-mesa" name="nome_mesa" required placeholder="Ex: Mesa 1">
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
        const modalAdicionar = document.getElementById('modal-adicionar-mesa');
        const modalEditar = document.getElementById('modal-editar-mesa');

        // Abre modal de adicionar
        document.querySelector('.btn-nova').addEventListener('click', () => {
            modalAdicionar.querySelector('form').reset();
            modalAdicionar.showModal();
        });

        // Abre modal de editar já preenchendo os dados da mesa clicada
        document.querySelectorAll('.btn-editar').forEach(botao => {
            botao.addEventListener('click', () => {
                document.getElementById('edit-id-mesa').value = botao.getAttribute('data-id');
                document.getElementById('edit-nome-mesa').value = botao.getAttribute('data-nome');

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