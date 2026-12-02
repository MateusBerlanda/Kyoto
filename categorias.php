<?php
require_once "data/auth-admin.php";
require_once "data/conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    $nome = trim($_POST['nome'] ?? '');
    $status = (($_POST['status'] ?? '') === 'inativo') ? 'inativo' : 'ativo';

    try {
        if ($acao === 'cadastrar' && $nome !== '') {
            $sql = "INSERT INTO categorias (nome, status) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $nome, $status);
            $stmt->execute();

        } elseif ($acao === 'editar' && $nome !== '') {
            $id = (int) ($_POST['id_categoria'] ?? 0);
            $sql = "UPDATE categorias SET nome = ?, status = ? WHERE id_categoria = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $nome, $status, $id);
            $stmt->execute();

        } elseif ($acao === 'alternar_status') {
            $id = (int) ($_POST['id_categoria'] ?? 0);
            $novoStatus = (($_POST['status_atual'] ?? '') === 'ativo') ? 'inativo' : 'ativo';
            $sql = "UPDATE categorias SET status = ? WHERE id_categoria = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $novoStatus, $id);
            $stmt->execute();
        }

        header("Location: categorias.php?sucesso=1");
        exit;

    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() === 1062) {
            header("Location: categorias.php?erro=duplicado");
            exit;
        }
        throw $e;
    }
}

$sqlLista = "SELECT * FROM categorias";
$resultLista = $conn->query($sqlLista);
$categorias = $resultLista ? $resultLista->fetch_all(MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Categorias · Kyoto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/categorias.css">
    <link rel="stylesheet" href="css/header-admin.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
</head>

<body>
    <?php include "./view/header-admin.php" ?>

    <main>
        <div class="top-adm">
            <div class="itens-top">
                <h1>Painel Administrativo das categorias</h1>
                <p>Edite ou adicione as categorias do seu produto</p>
            </div>
            <button type="button" class="btn-novo" id="btn-nova-categoria">
                Nova Categoria
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                    <path fill="currentColor"
                        d="M376 232H216V72c0-4.42-3.58-8-8-8h-32c-4.42 0-8 3.58-8 8v160H8c-4.42 0-8 3.58-8 8v32c0 4.42 3.58 8 8 8h160v160c0 4.42 3.58 8 8 8h32c4.42 0 8-3.58 8-8V280h160c4.42 0 8-3.58 8-8v-32c-4.42 0-8-3.58-8-8z">
                    </path>
                </svg>
            </button>
        </div>

        <div class="categorias">
            <?php if (empty($categorias)): ?>
                <p>Nenhuma categoria cadastrada ainda.</p>
            <?php else: ?>
                <?php foreach ($categorias as $categoria): ?>
                    <?php $isAtivo = ($categoria['status'] === 'ativo'); ?>
                    <div class="categoria">
                        <div class="info-categoria">
                            <div class="detalhes-categoria">
                                <h2 class="texto-categoria"><?= htmlspecialchars($categoria['nome']) ?></h2>
                                <span class="badge-status <?= $isAtivo ? 'ativo' : 'inativo' ?>">
                                    <?= $isAtivo ? 'Ativo' : 'Inativo' ?>
                                </span>
                            </div>
                            <div class="btns-categoria">
                                <button type="button" class="btn-icone btn-editar" data-id="<?= $categoria['id_categoria'] ?>"
                                    data-nome="<?= htmlspecialchars($categoria['nome']) ?>"
                                    data-status="<?= htmlspecialchars($categoria['status']) ?>" title="Editar categoria">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                                        <path
                                            d="M362.7 19.3L314.3 67.7 444.3 197.7l48.4-48.4c25-25 25-65.5 0-90.5L453.3 19.3c-25-25-65.5-25-90.5 0zm-71 71L58.6 323.5c-10.4 10.4-18 23.3-22.2 37.4L1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L421.7 220.3 291.7 90.3z" />
                                    </svg>
                                </button>

                                <form action="categorias.php" method="POST" style="display: inline;">
                                    <input type="hidden" name="acao" value="alternar_status">
                                    <input type="hidden" name="id_categoria" value="<?= $categoria['id_categoria'] ?>">
                                    <input type="hidden" name="status_atual"
                                        value="<?= htmlspecialchars($categoria['status']) ?>">
                                    <button type="submit" class="btn-icone btn-bloquear"
                                        title="<?= $isAtivo ? 'Inativar categoria' : 'Ativar categoria' ?>">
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

        <!-- MODAL NOVA CATEGORIA -->
        <div class="modal-overlay" id="modal-nova">
            <div class="modal-box">
                <div class="modal-header">
                    <h2>Nova Categoria</h2>
                    <button type="button" class="btn-fechar" data-close="modal-nova">&times;</button>
                </div>
                <form action="categorias.php" method="POST" class="modal-form">
                    <input type="hidden" name="acao" value="cadastrar">

                    <div class="input-group">
                        <label for="novo-nome">Nome da Categoria</label>
                        <input type="text" id="novo-nome" name="nome" maxlength="60" required>
                    </div>

                    <div class="input-group">
                        <label>Status</label>
                        <div class="status-selector">
                            <label class="status-option">
                                <input type="radio" name="status" value="ativo" checked>
                                <span class="status-pill ativo">Ativo</span>
                            </label>
                            <label class="status-option">
                                <input type="radio" name="status" value="inativo">
                                <span class="status-pill inativo">Inativo</span>
                            </label>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancelar" data-close="modal-nova">Cancelar</button>
                        <button type="submit" class="btn-salvar">Salvar</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL EDITAR CATEGORIA -->
        <div class="modal-overlay" id="modal-editar">
            <div class="modal-box">
                <div class="modal-header">
                    <h2>Editar Categoria</h2>
                    <button type="button" class="btn-fechar" data-close="modal-editar">&times;</button>
                </div>
                <form action="categorias.php" method="POST" class="modal-form">
                    <input type="hidden" name="acao" value="editar">
                    <input type="hidden" id="edit-id" name="id_categoria">

                    <div class="input-group">
                        <label for="edit-nome">Nome da Categoria</label>
                        <input type="text" id="edit-nome" name="nome" maxlength="60" required>
                    </div>

                    <div class="input-group">
                        <label>Status</label>
                        <div class="status-selector">
                            <label class="status-option">
                                <input type="radio" name="status" id="edit-status-ativo" value="ativo">
                                <span class="status-pill ativo">Ativo</span>
                            </label>
                            <label class="status-option">
                                <input type="radio" name="status" id="edit-status-inativo" value="inativo">
                                <span class="status-pill inativo">Inativo</span>
                            </label>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancelar" data-close="modal-editar">Cancelar</button>
                        <button type="submit" class="btn-salvar">Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <?php include "./view/footer.php" ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modalNova = document.getElementById('modal-nova');
            const modalEditar = document.getElementById('modal-editar');
            const btnNova = document.getElementById('btn-nova-categoria');
            const botoesEditar = document.querySelectorAll('.btn-editar');
            const botoesFechar = document.querySelectorAll('[data-close]');

            btnNova.addEventListener('click', () => {
                modalNova.classList.add('ativo');
                document.getElementById('novo-nome').focus();
            });

            botoesEditar.forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.getAttribute('data-id');
                    const nome = btn.getAttribute('data-nome');
                    const status = btn.getAttribute('data-status');

                    document.getElementById('edit-id').value = id;
                    document.getElementById('edit-nome').value = nome;

                    if (status === 'inativo') {
                        document.getElementById('edit-status-inativo').checked = true;
                    } else {
                        document.getElementById('edit-status-ativo').checked = true;
                    }

                    modalEditar.classList.add('ativo');
                    document.getElementById('edit-nome').focus();
                });
            });

            botoesFechar.forEach(btn => {
                btn.addEventListener('click', () => {
                    const modalId = btn.getAttribute('data-close');
                    document.getElementById(modalId).classList.remove('ativo');
                });
            });

            window.addEventListener('click', (e) => {
                if (e.target.classList.contains('modal-overlay')) {
                    e.target.classList.remove('ativo');
                }
            });

            window.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    modalNova.classList.remove('ativo');
                    modalEditar.classList.remove('ativo');
                }
            });
        });
    </script>
</body>

</html>