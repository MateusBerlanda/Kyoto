<?php
require_once "data/conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'editar') {
        $id = $_POST['id_funcionario'];
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $setor = $_POST['setor'];

        $stmt = $conn->prepare("UPDATE funcionarios SET nome = ?, email = ?, senha = ?, setor = ? WHERE id_funcionario = ?");
        $stmt->bind_param("ssssi", $nome, $email, $senha, $setor, $id);
        $stmt->execute();
    }

    if ($acao === 'toggle_status') {
        $id = $_POST['id_funcionario'];

        $stmt = $conn->prepare("UPDATE funcionarios SET ativo = 1 - ativo WHERE id_funcionario = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    header("Location: usuarios.php");
    exit;
}

$resultado = $conn->query("SELECT * FROM funcionarios ORDER BY nome ASC");

$setores = [
    'Administracao' => 'Administração',
    'Garcom' => 'Garçom',
    'Cozinha' => 'Cozinha',
    'Mesa' => 'Mesa'
];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuários · Kyoto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/usuarios.css">
    <link rel="stylesheet" href="css/header-admin.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
</head>

<body>
    <?php include "./view/header-admin.php"; ?>

    <main>
        <div class="top-adm">
            <div class="top-texts">
                <h1>Painel Administrativo dos usuários</h1>
                <p>Gerencie os colaboradores cadastrados, permissões de setor e status de acesso</p>
            </div>
            <a href="cadastro.php" class="btn-novo">Novo usuário +</a>
        </div>

        <div class="usuarios">
            <?php while ($func = $resultado->fetch_assoc()): ?>
                <?php
                $ativo = $func['ativo'] == 1;
                $setor = $setores[$func['setor']] ?? $func['setor'];
                ?>
                <div class="usuario-card">
                    <div class="info-usuario">
                        <h2><?= htmlspecialchars($func['nome']) ?></h2>
                        <span class="email-usuario"><?= htmlspecialchars($func['email']) ?></span>
                        <div class="badges-usuario">
                            <span class="badge-setor"><?= $setor ?></span>
                            <span class="badge-status <?= $ativo ? 'ativo' : 'bloqueado' ?>">
                                <?= $ativo ? 'Ativo' : 'Bloqueado' ?>
                            </span>
                        </div>
                    </div>

                    <div class="btns-usuario">
                        <!-- Botão Editar -->
                        <button type="button" class="btn-icone btn-editar" title="Editar usuário"
                            data-id="<?= $func['id_funcionario'] ?>" data-nome="<?= htmlspecialchars($func['nome']) ?>"
                            data-email="<?= htmlspecialchars($func['email']) ?>"
                            data-senha="<?= htmlspecialchars($func['senha']) ?>" data-setor="<?= $func['setor'] ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                                <path
                                    d="M362.7 19.3L314.3 67.7 444.3 197.7l48.4-48.4c25-25 25-65.5 0-90.5L453.3 19.3c-25-25-65.5-25-90.5 0zm-71 71L58.6 323.5c-10.4 10.4-18 23.3-22.2 37.4L1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L421.7 220.3 291.7 90.3z" />
                            </svg>
                        </button>

                        <!-- Botão Bloquear / Desbloquear -->
                        <form action="usuarios.php" method="POST" style="display: inline;">
                            <input type="hidden" name="acao" value="toggle_status">
                            <input type="hidden" name="id_funcionario" value="<?= $func['id_funcionario'] ?>">
                            <button type="submit" class="btn-icone"
                                title="<?= $ativo ? 'Bloquear usuário' : 'Desbloquear usuário' ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                                    <path
                                        d="M256 8C119.033 8 8 119.033 8 256s111.033 248 248 248 248-111.033 248-248S392.967 8 256 8zm141.421 106.579c73.176 73.175 77.05 187.301 15.964 264.865L132.556 98.615c77.588-61.105 191.709-57.193 264.865 15.964zM114.579 397.421c-73.176-73.175-77.05-187.301-15.964-264.865l280.829 280.829c-77.588 61.105-191.709 57.193-264.865-15.964z" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- MODAL EDITAR USUÁRIO -->
        <div class="modal-overlay" id="modal-editar">
            <div class="modal-box">
                <div class="modal-header">
                    <h2>Editar Usuário</h2>
                    <button type="button" class="btn-fechar" data-close>&times;</button>
                </div>
                <form action="usuarios.php" method="POST" class="modal-form">
                    <input type="hidden" name="acao" value="editar">
                    <input type="hidden" name="id_funcionario" id="id_funcionario">

                    <div class="input-group">
                        <label for="nome">Nome de usuário</label>
                        <input type="text" id="nome" name="nome" maxlength="100" required>
                    </div>

                    <div class="input-group">
                        <label for="email">Login (E-mail)</label>
                        <input type="email" id="email" name="email" maxlength="120" required>
                    </div>

                    <div class="input-group">
                        <label for="setor">Setor</label>
                        <select id="setor" name="setor" required>
                            <option value="Administracao">Administração</option>
                            <option value="Garcom">Garçom</option>
                            <option value="Cozinha">Cozinha</option>
                            <option value="Mesa">Mesa</option>
                        </select>
                    </div>

                    <div class="input-group">
                        <label for="senha">Senha</label>
                        <input type="text" id="senha" name="senha" required>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancelar" data-close>Cancelar</button>
                        <button type="submit" class="btn-salvar">Editar usuário</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <?php include "./view/footer.php"; ?>

    <script>
        const modal = document.getElementById('modal-editar');

        document.querySelectorAll('.btn-editar').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('id_funcionario').value = btn.dataset.id;
                document.getElementById('nome').value = btn.dataset.nome;
                document.getElementById('email').value = btn.dataset.email;
                document.getElementById('setor').value = btn.dataset.setor;
                document.getElementById('senha').value = btn.dataset.senha;
                modal.classList.add('ativo');
            });
        });

        document.querySelectorAll('[data-close]').forEach(btn => {
            btn.addEventListener('click', () => modal.classList.remove('ativo'));
        });

        window.addEventListener('click', e => {
            if (e.target === modal) modal.classList.remove('ativo');
        });
    </script>

</body>

</html>