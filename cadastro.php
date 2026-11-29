<?php
session_start();
require_once "data/conexao.php";

// Verifica se já existe algum funcionário cadastrado
$resTotal = $conn->query("SELECT COUNT(*) AS total FROM funcionarios");
$totalFuncionarios = (int) $resTotal->fetch_assoc()['total'];

// Se já existe cadastro no sistema, só permite acesso para administração logada
if ($totalFuncionarios > 0) {
  if (!isset($_SESSION['id_funcionario']) || $_SESSION['setor'] !== 'administracao') {
    header("Location: login.php");
    exit;
  }
}

$erro = "";
$sucesso = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = trim($_POST['nome'] ?? '');
  $setor = $_POST['setor'] ?? '';
  $email = trim($_POST['email'] ?? '');
  $senha = $_POST['senha'] ?? '';
  $confirmar = $_POST['confirmar'] ?? '';

  $setoresValidos = ['Mesa', 'cozinha', 'administracao'];

  if (strlen($nome) < 3) {
    $erro = "O nome deve ter pelo menos 3 caracteres.";
  } elseif (!in_array($setor, $setoresValidos)) {
    $erro = "Selecione um setor válido.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erro = "Digite um e-mail válido.";
  } elseif ($senha !== $confirmar) {
    $erro = "As senhas não coincidem!";
  } else {
    // Verifica se o e-mail já existe
    $stmtCheck = $conn->prepare("SELECT id_funcionario FROM funcionarios WHERE email = ?");
    $stmtCheck->bind_param("s", $email);
    $stmtCheck->execute();
    $stmtCheck->store_result();

    if ($stmtCheck->num_rows > 0) {
      $erro = "Este e-mail já está cadastrado.";
    } else {
      $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

      $stmt = $conn->prepare("INSERT INTO funcionarios (nome, setor, email, senha) VALUES (?, ?, ?, ?)");
      $stmt->bind_param("ssss", $nome, $setor, $email, $senhaHash);

      if ($stmt->execute()) {
        // Se era o primeiro cadastro do sistema, manda direto para o login
        if ($totalFuncionarios === 0) {
          header("Location: login.php?cadastrado=1");
          exit;
        }
        $sucesso = "Funcionário cadastrado com sucesso!";
      } else {
        $erro = "Erro ao cadastrar funcionário.";
      }
      $stmt->close();
    }
    $stmtCheck->close();
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cadastro de funcionários · Kyoto</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/cadastro.css">
  <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
</head>

<body>
  <main>
    <h1 class="titulo">Cadastro de funcionários</h1>

    <?php if ($erro): ?>
      <p
        style="background:#fee2e2; color:#991b1b; padding:10px 14px; border-radius:8px; margin-bottom:14px; font-size:14px;">
        <?= htmlspecialchars($erro) ?>
      </p>
    <?php endif; ?>

    <?php if ($sucesso): ?>
      <p
        style="background:#dcfce7; color:#166534; padding:10px 14px; border-radius:8px; margin-bottom:14px; font-size:14px;">
        <?= htmlspecialchars($sucesso) ?>
      </p>
    <?php endif; ?>

    <form class="form" action="cadastro.php" method="post">

      <div class="linha">
        <div class="campo">
          <label for="nome">Nome</label>
          <input id="nome" name="nome" type="text" placeholder="Digite seu nome" autocomplete="name" minlength="3"
            value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required>
        </div>

        <div class="campo">
          <label for="setor">Setor</label>
          <select id="setor" name="setor" required>
            <option value="" disabled <?= empty($_POST['setor']) ? 'selected' : '' ?>>Selecione seu setor</option>
            <option value="Mesa" <?= (($_POST['setor'] ?? '') === 'Mesa') ? 'selected' : '' ?>>Mesa</option>
            <option value="cozinha" <?= (($_POST['setor'] ?? '') === 'cozinha') ? 'selected' : '' ?>>Cozinha</option>
            <option value="administracao" <?= (($_POST['setor'] ?? '') === 'administracao') ? 'selected' : '' ?>>
              Administração</option>
          </select>
        </div>
      </div>

      <div class="campo">
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" placeholder="Digite seu e-mail" autocomplete="email"
          value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
      </div>

      <div class="campo">
        <label for="senha">Senha</label>
        <div class="senha-wrapper">
          <input type="password" id="senha" name="senha" required placeholder="Digite sua senha">
          <button type="button" class="btn-olho" aria-label="Mostrar ou ocultar senha">
            <svg class="olho-aberto" style="display: none;" width="20" height="20" fill="currentColor"
              xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
              <path
                d="M160 256C160 185.3 217.3 128 288 128C358.7 128 416 185.3 416 256C416 326.7 358.7 384 288 384C217.3 384 160 326.7 160 256zM288 336C332.2 336 368 300.2 368 256C368 211.8 332.2 176 288 176C287.3 176 286.7 176 285.1 176C287.3 181.1 288 186.5 288 192C288 227.3 259.3 256 224 256C218.5 256 213.1 255.3 208 253.1C208 254.7 208 255.3 208 255.1C208 300.2 243.8 336 288 336L288 336zM95.42 112.6C142.5 68.84 207.2 32 288 32C368.8 32 433.5 68.84 480.6 112.6C527.4 156 558.7 207.1 573.5 243.7C576.8 251.6 576.8 260.4 573.5 268.3C558.7 304 527.4 355.1 480.6 399.4C433.5 443.2 368.8 480 288 480C207.2 480 142.5 443.2 95.42 399.4C48.62 355.1 17.34 304 2.461 268.3C-.8205 260.4-.8205 251.6 2.461 243.7C17.34 207.1 48.62 156 95.42 112.6V112.6zM288 80C222.8 80 169.2 109.6 128.1 147.7C89.6 183.5 63.02 225.1 49.44 256C63.02 286 89.6 328.5 128.1 364.3C169.2 402.4 222.8 432 288 432C353.2 432 406.8 402.4 447.9 364.3C486.4 328.5 512.1 286 526.6 256C512.1 225.1 486.4 183.5 447.9 147.7C406.8 109.6 353.2 80 288 80V80z" />
            </svg>
            <svg class="olho-fechado" width="20" height="20" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
              viewBox="0 0 640 512">
              <path
                d="M150.7 92.77C195 58.27 251.8 32 320 32C400.8 32 465.5 68.84 512.6 112.6C559.4 156 590.7 207.1 605.5 243.7C608.8 251.6 608.8 260.4 605.5 268.3C592.1 300.6 565.2 346.1 525.6 386.7L630.8 469.1C641.2 477.3 643.1 492.4 634.9 502.8C626.7 513.2 611.6 515.1 601.2 506.9L9.196 42.89C-1.236 34.71-3.065 19.63 5.112 9.196C13.29-1.236 28.37-3.065 38.81 5.112L150.7 92.77zM189.8 123.5L235.8 159.5C258.3 139.9 287.8 128 320 128C390.7 128 448 185.3 448 256C448 277.2 442.9 297.1 433.8 314.7L487.6 356.9C521.1 322.8 545.9 283.1 558.6 256C544.1 225.1 518.4 183.5 479.9 147.7C438.8 109.6 385.2 79.1 320 79.1C269.5 79.1 225.1 97.73 189.8 123.5L189.8 123.5zM394.9 284.2C398.2 275.4 400 265.9 400 255.1C400 211.8 364.2 175.1 320 175.1C319.3 175.1 318.7 176 317.1 176C319.3 181.1 320 186.5 320 191.1C320 202.2 317.6 211.8 313.4 220.3L394.9 284.2zM404.3 414.5L446.2 447.5C409.9 467.1 367.8 480 320 480C239.2 480 174.5 443.2 127.4 399.4C80.62 355.1 49.34 304 34.46 268.3C31.18 260.4 31.18 251.6 34.46 243.7C44 220.8 60.29 191.2 83.09 161.5L120.8 191.2C102.1 214.5 89.76 237.6 81.45 255.1C95.02 286 121.6 328.5 160.1 364.3C201.2 402.4 254.8 432 320 432C350.7 432 378.8 425.4 404.3 414.5H404.3zM192 255.1C192 253.1 192.1 250.3 192.3 247.5L248.4 291.7C258.9 312.8 278.5 328.6 302 333.1L358.2 378.2C346.1 381.1 333.3 384 319.1 384C249.3 384 191.1 326.7 191.1 255.1H192z" />
            </svg>
          </button>
        </div>
      </div>

      <div class="campo">
        <label for="confirmar">Confirmar senha</label>
        <div class="senha-wrapper">
          <input type="password" id="confirmar" name="confirmar" required placeholder="Confirme sua senha">
          <button type="button" class="btn-olho" aria-label="Mostrar ou ocultar confirmação de senha">
            <svg class="olho-aberto" style="display: none;" width="20" height="20" fill="currentColor"
              xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
              <path
                d="M160 256C160 185.3 217.3 128 288 128C358.7 128 416 185.3 416 256C416 326.7 358.7 384 288 384C217.3 384 160 326.7 160 256zM288 336C332.2 336 368 300.2 368 256C368 211.8 332.2 176 288 176C287.3 176 286.7 176 285.1 176C287.3 181.1 288 186.5 288 192C288 227.3 259.3 256 224 256C218.5 256 213.1 255.3 208 253.1C208 254.7 208 255.3 208 255.1C208 300.2 243.8 336 288 336L288 336zM95.42 112.6C142.5 68.84 207.2 32 288 32C368.8 32 433.5 68.84 480.6 112.6C527.4 156 558.7 207.1 573.5 243.7C576.8 251.6 576.8 260.4 573.5 268.3C558.7 304 527.4 355.1 480.6 399.4C433.5 443.2 368.8 480 288 480C207.2 480 142.5 443.2 95.42 399.4C48.62 355.1 17.34 304 2.461 268.3C-.8205 260.4-.8205 251.6 2.461 243.7C17.34 207.1 48.62 156 95.42 112.6V112.6zM288 80C222.8 80 169.2 109.6 128.1 147.7C89.6 183.5 63.02 225.1 49.44 256C63.02 286 89.6 328.5 128.1 364.3C169.2 402.4 222.8 432 288 432C353.2 432 406.8 402.4 447.9 364.3C486.4 328.5 512.1 286 526.6 256C512.1 225.1 486.4 183.5 447.9 147.7C406.8 109.6 353.2 80 288 80V80z" />
            </svg>
            <svg class="olho-fechado" width="20" height="20" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
              viewBox="0 0 640 512">
              <path
                d="M150.7 92.77C195 58.27 251.8 32 320 32C400.8 32 465.5 68.84 512.6 112.6C559.4 156 590.7 207.1 605.5 243.7C608.8 251.6 608.8 260.4 605.5 268.3C592.1 300.6 565.2 346.1 525.6 386.7L630.8 469.1C641.2 477.3 643.1 492.4 634.9 502.8C626.7 513.2 611.6 515.1 601.2 506.9L9.196 42.89C-1.236 34.71-3.065 19.63 5.112 9.196C13.29-1.236 28.37-3.065 38.81 5.112L150.7 92.77zM189.8 123.5L235.8 159.5C258.3 139.9 287.8 128 320 128C390.7 128 448 185.3 448 256C448 277.2 442.9 297.1 433.8 314.7L487.6 356.9C521.1 322.8 545.9 283.1 558.6 256C544.1 225.1 518.4 183.5 479.9 147.7C438.8 109.6 385.2 79.1 320 79.1C269.5 79.1 225.1 97.73 189.8 123.5L189.8 123.5zM394.9 284.2C398.2 275.4 400 265.9 400 255.1C400 211.8 364.2 175.1 320 175.1C319.3 175.1 318.7 176 317.1 176C319.3 181.1 320 186.5 320 191.1C320 202.2 317.6 211.8 313.4 220.3L394.9 284.2zM404.3 414.5L446.2 447.5C409.9 467.1 367.8 480 320 480C239.2 480 174.5 443.2 127.4 399.4C80.62 355.1 49.34 304 34.46 268.3C31.18 260.4 31.18 251.6 34.46 243.7C44 220.8 60.29 191.2 83.09 161.5L120.8 191.2C102.1 214.5 89.76 237.6 81.45 255.1C95.02 286 121.6 328.5 160.1 364.3C201.2 402.4 254.8 432 320 432C350.7 432 378.8 425.4 404.3 414.5H404.3zM192 255.1C192 253.1 192.1 250.3 192.3 247.5L248.4 291.7C258.9 312.8 278.5 328.6 302 333.1L358.2 378.2C346.1 381.1 333.3 384 319.1 384C249.3 384 191.1 326.7 191.1 255.1H192z" />
            </svg>
          </button>
        </div>
      </div>

      <button class="btn" type="submit">Cadastrar</button>
    </form>
  </main>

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
  </script>
</body>

</html>