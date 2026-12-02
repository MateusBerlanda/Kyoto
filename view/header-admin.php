<header>
    <img src="../img/logo-kyoto.png" class="logo" alt="Logo da Loja">
    <nav class="menu-admin">
        <?php if (($_SESSION['setor'] ?? '') === 'administracao'): ?>
            <a href="painel-admin.php">Produtos</a>
            <a href="mesas.php">Mesas</a>
            <a href="vendas.php">Vendas</a>
            <a href="categorias.php">Categorias</a>
            <a href="usuarios.php">Usuários</a>
        <?php elseif (($_SESSION['setor'] ?? '') === 'garcom'): ?>
            <a href="garcom.php">Mesas</a>
        <?php elseif (($_SESSION['setor'] ?? '') === 'cozinha'): ?>
            <a href="cozinha.php">Cozinha</a>
        <?php endif; ?>
    </nav>

    <a href="logout.php" class="sair">Sair</a>
</header>