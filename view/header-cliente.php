<header>
    <img src="../img/logo-kyoto.png" class="logo" alt="Logo da Loja">
    <nav>
        <a href="cardapio.php">Cardápio</a>
        <a href="carrinho.php">Carrinho</a>
        <a href="pedido.php">Meus pedidos</a>
    </nav>
    <button type="button" id="btn-abrir-sair-mesa" class="btn-mesa">
        <?= htmlspecialchars($_SESSION['nome_mesa'] ?? 'Mesa') ?>
    </button>
</header>

<div id="modal-sair-mesa" class="modal-sair-overlay" style="display: none;">
    <div class="modal-sair-card">
        <form id="form-sair-mesa">
            <div class="input-pill">
                <svg width="18" height="18" viewBox="0 0 448 512" fill="#666">
                    <path
                        d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H418.3c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304H178.3z" />
                </svg>
                <input type="text" name="login" id="sair-login" placeholder="Login" required>
            </div>

            <div class="input-pill">
                <svg width="18" height="18" viewBox="0 0 448 512" fill="#666">
                    <path
                        d="M144 144v48H304V144c0-44.2-35.8-80-80-80s-80 35.8-80 80zM80 192V144C80 64.5 144.5 0 224 0s144 64.5 144 144v48h16c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H80z" />
                </svg>
                <input type="password" name="senha" id="sair-senha" placeholder="Senha" required>
            </div>

            <p id="erro-sair-mesa" class="erro-modal-sair" style="display: none;"></p>

            <button type="submit" class="btn-sair-modal">Sair</button>
        </form>
    </div>
</div>

<script>
    const modalSair = document.getElementById('modal-sair-mesa');
    const btnAbrirModal = document.getElementById('btn-abrir-sair-mesa');
    const formSairMesa = document.getElementById('form-sair-mesa');
    const erroSairMesa = document.getElementById('erro-sair-mesa');

    if (btnAbrirModal) {
        btnAbrirModal.addEventListener('click', () => {
            erroSairMesa.style.display = 'none';
            formSairMesa.reset();
            modalSair.style.display = 'flex';
        });
    }

    // Fecha ao clicar fora do card vermelho
    modalSair.addEventListener('click', (e) => {
        if (e.target === modalSair) {
            modalSair.style.display = 'none';
        }
    });

    formSairMesa.addEventListener('submit', async (e) => {
        e.preventDefault();
        erroSairMesa.style.display = 'none';

        const formData = new FormData(formSairMesa);

        try {
            const resposta = await fetch('logout-mesa.php', {
                method: 'POST',
                body: formData
            });
            const dados = await resposta.json();

            if (dados.sucesso) {
                window.location.href = 'login.php';
            } else {
                erroSairMesa.textContent = dados.mensagem || 'Login ou senha incorretos.';
                erroSairMesa.style.display = 'block';
            }
        } catch (err) {
            erroSairMesa.textContent = 'Erro de conexão ao tentar sair da mesa.';
            erroSairMesa.style.display = 'block';
        }
    });

    let tempoInativo;
    const tempoLimite = 50000;

    function redirecionar() {
        window.location.href = "carrossel.php";
    }

    function resetarCronometro() {
        clearTimeout(tempoInativo);

        tempoInativo = setTimeout(redirecionar, tempoLimite);
    }

    window.onload = resetarCronometro;
    document.onmousemove = resetarCronometro;
    document.onkeydown = resetarCronometro;
    document.onclick = resetarCronometro;
    document.onscroll = resetarCronometro;
    document.ontouchstart = resetarCronometro;
</script>