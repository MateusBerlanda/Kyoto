<?php
require_once "data/auth-admin.php";
require_once "data/conexao.php";

$resCategorias = $conn->query("SELECT id_categoria, nome FROM categorias WHERE status = 'ativo' ");
$categorias = $resCategorias ? $resCategorias->fetch_all(MYSQLI_ASSOC) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    // 1. CADASTRAR NOVO PRODUTO
    if ($acao === 'cadastrar') {
        $id_categoria = (int) ($_POST['id_categoria'] ?? 0);
        $nome = trim($_POST['nome'] ?? '');
        $ingredientes = trim($_POST['ingredientes'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $quantidade = (!empty($_POST['quantidade']) && (int) $_POST['quantidade'] > 0) ? (int) $_POST['quantidade'] : null;
        $unidade = ($quantidade !== null && !empty($_POST['unidade'])) ? trim($_POST['unidade']) : null;
        $serve_min = !empty($_POST['serve_min']) ? (int) $_POST['serve_min'] : null;
        $serve_max = !empty($_POST['serve_max']) ? (int) $_POST['serve_max'] : null;
        $preco = (float) str_replace(',', '.', $_POST['preco'] ?? '0');
        $status = (($_POST['status'] ?? '') === 'bloqueado') ? 'bloqueado' : 'ativo';

        $caminhoImagem = null;
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            if (!is_dir('img-produtos')) {
                mkdir('img-produtos', 0777, true);
            }

            $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $nomeArquivo = uniqid("prod_") . "." . $extensao;
            $destino = "img-produtos/" . $nomeArquivo;

            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
                $caminhoImagem = $destino;
            }
        }

        $sql = "INSERT INTO produtos 
            (id_categoria, nome, ingredientes, descricao, quantidade, unidade, serve_min, serve_max, preco, imagem, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "isssisiidss",
            $id_categoria,
            $nome,
            $ingredientes,
            $descricao,
            $quantidade,
            $unidade,
            $serve_min,
            $serve_max,
            $preco,
            $caminhoImagem,
            $status
        );
        $stmt->execute();

        $id_produto = $conn->insert_id;
        $titulo_grupo = trim($_POST['titulo_grupo'] ?? '');
        $opcoes_nome = $_POST['opcoes_nome'] ?? [];
        $opcoes_acrescimo = $_POST['opcoes_acrescimo'] ?? [];

        if ($titulo_grupo !== '' && !empty($opcoes_nome)) {
            $stmtGrupo = $conn->prepare("INSERT INTO grupos_opcoes (id_produto, titulo) VALUES (?, ?)");
            $stmtGrupo->bind_param("is", $id_produto, $titulo_grupo);
            $stmtGrupo->execute();

            $id_grupo = $conn->insert_id;

            $stmtOpcao = $conn->prepare("INSERT INTO opcoes (id_grupo, nome, acrescimo) VALUES (?, ?, ?)");

            foreach ($opcoes_nome as $i => $nomeOpcao) {
                $nomeOpcaoLimpo = trim($nomeOpcao);
                if ($nomeOpcaoLimpo !== '') {
                    $acrescimo = (float) str_replace(',', '.', $opcoes_acrescimo[$i] ?? '0');
                    $stmtOpcao->bind_param("isd", $id_grupo, $nomeOpcaoLimpo, $acrescimo);
                    $stmtOpcao->execute();
                }
            }
        }

        header("Location: painel-admin.php?sucesso=1");
        exit;
    }

    // 2. EDITAR PRODUTO EXISTENTE
    if ($acao === 'editar') {
        $id_produto = (int) ($_POST['id_produto'] ?? 0);
        $id_categoria = (int) ($_POST['id_categoria'] ?? 0);
        $nome = trim($_POST['nome'] ?? '');
        $ingredientes = trim($_POST['ingredientes'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $quantidade = (!empty($_POST['quantidade']) && (int) $_POST['quantidade'] > 0) ? (int) $_POST['quantidade'] : null;
        $unidade = ($quantidade !== null && !empty($_POST['unidade'])) ? trim($_POST['unidade']) : null;
        $serve_min = !empty($_POST['serve_min']) ? (int) $_POST['serve_min'] : null;
        $serve_max = !empty($_POST['serve_max']) ? (int) $_POST['serve_max'] : null;
        $preco = (float) str_replace(',', '.', $_POST['preco'] ?? '0');
        $status = (($_POST['status'] ?? '') === 'bloqueado') ? 'bloqueado' : 'ativo';

        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            if (!is_dir('img-produtos')) {
                mkdir('img-produtos', 0777, true);
            }
            $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $nomeArquivo = uniqid("prod_") . "." . $extensao;
            $destino = "img-produtos/" . $nomeArquivo;

            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
                $sql = "UPDATE produtos SET id_categoria=?, nome=?, ingredientes=?, descricao=?, quantidade=?, unidade=?, serve_min=?, serve_max=?, preco=?, imagem=?, status=? WHERE id_produto=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("isssisiidssi", $id_categoria, $nome, $ingredientes, $descricao, $quantidade, $unidade, $serve_min, $serve_max, $preco, $destino, $status, $id_produto);
                $stmt->execute();
            }
        } else {
            $sql = "UPDATE produtos SET id_categoria=?, nome=?, ingredientes=?, descricao=?, quantidade=?, unidade=?, serve_min=?, serve_max=?, preco=?, status=? WHERE id_produto=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isssisiidsi", $id_categoria, $nome, $ingredientes, $descricao, $quantidade, $unidade, $serve_min, $serve_max, $preco, $status, $id_produto);
            $stmt->execute();
        }

        // Atualiza opções/sabores: limpa os antigos e recria os atuais
        $conn->query("DELETE o FROM opcoes o INNER JOIN grupos_opcoes g ON o.id_grupo = g.id_grupo WHERE g.id_produto = $id_produto");
        $conn->query("DELETE FROM grupos_opcoes WHERE id_produto = $id_produto");

        $titulo_grupo = trim($_POST['titulo_grupo'] ?? '');
        $opcoes_nome = $_POST['opcoes_nome'] ?? [];
        $opcoes_acrescimo = $_POST['opcoes_acrescimo'] ?? [];

        if ($titulo_grupo !== '' && !empty($opcoes_nome)) {
            $stmtGrupo = $conn->prepare("INSERT INTO grupos_opcoes (id_produto, titulo) VALUES (?, ?)");
            $stmtGrupo->bind_param("is", $id_produto, $titulo_grupo);
            $stmtGrupo->execute();
            $id_grupo = $conn->insert_id;

            $stmtOpcao = $conn->prepare("INSERT INTO opcoes (id_grupo, nome, acrescimo) VALUES (?, ?, ?)");
            foreach ($opcoes_nome as $i => $nomeOpcao) {
                $nomeOpcaoLimpo = trim($nomeOpcao);
                if ($nomeOpcaoLimpo !== '') {
                    $acrescimo = (float) str_replace(',', '.', $opcoes_acrescimo[$i] ?? '0');
                    $stmtOpcao->bind_param("isd", $id_grupo, $nomeOpcaoLimpo, $acrescimo);
                    $stmtOpcao->execute();
                }
            }
        }

        header("Location: painel-admin.php?editado=1");
        exit;
    }

    // 3. ATIVAR / BLOQUEAR PRODUTO
    if ($acao === 'alterar_status') {
        $id_produto = (int) ($_POST['id_produto'] ?? 0);
        $novo_status = (($_POST['novo_status'] ?? '') === 'bloqueado') ? 'bloqueado' : 'ativo';

        if ($id_produto > 0) {
            $stmt = $conn->prepare("UPDATE produtos SET status = ? WHERE id_produto = ?");
            $stmt->bind_param("si", $novo_status, $id_produto);
            $stmt->execute();
        }

        header("Location: painel-admin.php?status=1");
        exit;
    }
}

// 4. LISTAR PRODUTOS (ATIVOS PRIMEIRO) E SEUS SABORES/OPÇÕES
$sqlProdutos = "SELECT * FROM produtos ORDER BY status ASC, id_produto DESC";
$resProdutos = $conn->query($sqlProdutos);
$produtos = $resProdutos ? $resProdutos->fetch_all(MYSQLI_ASSOC) : [];

foreach ($produtos as &$p) {
    $idP = (int) $p['id_produto'];
    $resGrupo = $conn->query("SELECT id_grupo, titulo FROM grupos_opcoes WHERE id_produto = $idP LIMIT 1");
    $grupo = $resGrupo ? $resGrupo->fetch_assoc() : null;

    $p['titulo_grupo'] = $grupo['titulo'] ?? '';
    $p['opcoes'] = [];

    if ($grupo) {
        $idG = (int) $grupo['id_grupo'];
        $resOp = $conn->query("SELECT nome, acrescimo FROM opcoes WHERE id_grupo = $idG");
        $p['opcoes'] = $resOp ? $resOp->fetch_all(MYSQLI_ASSOC) : [];
    }
}
unset($p);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Kyoto</title>
    <link rel="stylesheet" href="../css/painel-admin.css">
    <link rel="stylesheet" href="../css/header-admin.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bangers&family=Bebas+Neue&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Luckiest+Guy&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap"
        rel="stylesheet">
</head>

<body>
    <?php include "./view/header-admin.php" ?>

    <main>
        <div class="top-adm">
            <h1>Painel Administrativo dos produtos</h1>
            <p>Edite ou adicione produtos de forma eficiente.</p>

            <div class="btns-top">
                <form action="" class="search-box">
                    <input type="text" placeholder="Buscar produtos" class="search-input">
                    <svg class="lupa" aria-hidden="true" data-prefix="fal" data-icon="search" role="img"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                        class="svg-inline--fa fa-search fa-w-16 fa-7x">
                        <path fill="currentColor"
                            d="M508.5 481.6l-129-129c-2.3-2.3-5.3-3.5-8.5-3.5h-10.3C395 312 416 262.5 416 208 416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c54.5 0 104-21 141.1-55.2V371c0 3.2 1.3 6.2 3.5 8.5l129 129c4.7 4.7 12.3 4.7 17 0l9.9-9.9c4.7-4.7 4.7-12.3 0-17zM208 384c-97.3 0-176-78.7-176-176S110.7 32 208 32s176 78.7 176 176-78.7 176-176 176z"
                            class=""></path>
                    </svg>
                </form>

                <button class="btn-novo" id="btn-novo-produto">
                    Novo Produto <svg aria-hidden="true" data-prefix="fal" data-icon="plus" role="img"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"
                        class="svg-inline--fa fa-plus fa-w-12 fa-7x">
                        <path fill="currentColor"
                            d="M376 232H216V72c0-4.42-3.58-8-8-8h-32c-4.42 0-8 3.58-8 8v160H8c-4.42 0-8 3.58-8 8v32c0 4.42 3.58 8 8 8h160v160c0 4.42 3.58 8 8 8h32c4.42 0 8-3.58 8-8V280h160c4.42 0 8-3.58 8-8v-32c0-4.42-3.58-8-8-8z"
                            class=""></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- PRODUTOS -->

        <div class="produtos" id="lista-produtos">

            <?php if (empty($produtos)): ?>
                <p>Nenhum produto cadastrado ainda.</p>
            <?php else: ?>

                <?php foreach ($produtos as $prod): ?>
                    <?php
                    $img = !empty($prod['imagem']) ? htmlspecialchars($prod['imagem']) : 'https://placehold.co/200x150';
                    $isAtivo = ($prod['status'] === 'ativo');
                    ?>
                    <div class="produto <?= $isAtivo ? '' : 'inativo' ?>">
                        <img src="<?= $img ?>" alt="<?= htmlspecialchars($prod['nome']) ?>">

                        <div class="info-produto">
                            <div class="textos-produto">
                                <h2>
                                    <?= htmlspecialchars($prod['nome']) ?>
                                </h2>
                                <p>R$
                                    <?= number_format($prod['preco'], 2, ',', '.') ?>
                                </p>
                            </div>

                            <div class="btns-produto">
                                <button type="button" class="btn-icone btn-editar" data-id="<?= $prod['id_produto'] ?>"
                                    data-nome="<?= htmlspecialchars($prod['nome'] ?? '') ?>"
                                    data-categoria="<?= $prod['id_categoria'] ?>"
                                    data-preco="<?= number_format((float) $prod['preco'], 2, ',', '.') ?>"
                                    data-quantidade="<?= $prod['quantidade'] ?? '' ?>"
                                    data-unidade="<?= htmlspecialchars($prod['unidade'] ?? 'pecas') ?>"
                                    data-serve-min="<?= $prod['serve_min'] ?>" data-serve-max="<?= $prod['serve_max'] ?>"
                                    data-ingredientes="<?= htmlspecialchars($prod['ingredientes'] ?? '') ?>"
                                    data-descricao="<?= htmlspecialchars($prod['descricao'] ?? '') ?>"
                                    data-status="<?= $prod['status'] ?>"
                                    data-imagem="<?= htmlspecialchars($prod['imagem'] ?? '') ?>"
                                    data-titulo-grupo="<?= htmlspecialchars($prod['titulo_grupo'] ?? '') ?>"
                                    data-opcoes="<?= htmlspecialchars(json_encode($prod['opcoes'] ?? [], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>"
                                    aria-label="Editar produto">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                                        <path
                                            d="M362.7 19.3L314.3 67.7 444.3 197.7l48.4-48.4c25-25 25-65.5 0-90.5L453.3 19.3c-25-25-65.5-25-90.5 0zm-71 71L58.6 323.5c-10.4 10.4-18 23.3-22.2 37.4L1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L421.7 220.3 291.7 90.3z" />
                                    </svg>
                                </button>

                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="acao" value="alterar_status">
                                    <input type="hidden" name="id_produto" value="<?= $prod['id_produto'] ?>">
                                    <input type="hidden" name="novo_status" value="<?= $isAtivo ? 'bloqueado' : 'ativo' ?>">

                                    <button type="submit" class="btn-icone"
                                        title="<?= $isAtivo ? 'Desativar produto' : 'Ativar produto' ?>"
                                        aria-label="<?= $isAtivo ? 'Desativar produto' : 'Ativar produto' ?>">
                                        <?php if ($isAtivo): ?>
                                            <!-- Ícone de bloquear -->
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                                                <path fill="currentColor"
                                                    d="M256 8C119.033 8 8 119.033 8 256s111.033 248 248 248 248-111.033 248-248S392.967 8 256 8zm141.421 106.579c73.176 73.175 77.05 187.301 15.964 264.865L132.556 98.615c77.588-61.105 191.709-57.193 264.865 15.964zM114.579 397.421c-73.176-73.175-77.05-187.301-15.964-264.865l280.829 280.829c-77.588 61.105-191.709 57.193-264.865-15.964z" />
                                            </svg>
                                        <?php else: ?>
                                            <!-- Ícone de check para reativar -->
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" aria-hidden="true">
                                                <path fill="currentColor"
                                                    d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z" />
                                            </svg>
                                        <?php endif; ?>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- MODAL EDITAR PRODUTO -->
        <div class="modal-overlay" id="modalEditarProduto">
            <div class="modal-card">
                <div class="modal-header">
                    <h2>Editar Produto</h2>
                    <button type="button" class="btn-close-modal" aria-label="Fechar">&times;</button>
                </div>

                <form method="POST" class="modal-form" enctype="multipart/form-data">
                    <input type="hidden" name="acao" value="editar">
                    <input type="hidden" name="id_produto" id="edit-id-produto">

                    <div class="form-top-grid">
                        <div class="foto-upload-group">
                            <label class="foto-box" for="inputFotoEditar">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#6b1d24"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="18" height="18" rx="3" ry="3"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                                <span>Editar Foto</span>
                            </label>
                            <input type="file" id="inputFotoEditar" name="imagem" accept="image/*" hidden>
                        </div>

                        <div class="inputs-coluna">
                            <div class="form-group">
                                <label for="nomeProdutoEditar">Nome do produto</label>
                                <input type="text" id="nomeProdutoEditar" name="nome" maxlength="120"
                                    placeholder="Ex: California Roll" required>
                            </div>

                            <div class="form-row-3">
                                <div class="form-group">
                                    <label for="categoriaProdutoEditar">Categoria</label>
                                    <select id="categoriaProdutoEditar" name="id_categoria" required>
                                        <option value="">Selecione...</option>
                                        <?php foreach ($categorias as $cat): ?>
                                            <option value="<?= $cat['id_categoria'] ?>">
                                                <?= htmlspecialchars($cat['nome']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="quantidadeProdutoEditar">Quantidade</label>
                                    <div class="input-grupo-qtd">
                                        <input type="number" id="quantidadeProdutoEditar" name="quantidade" min="1"
                                            placeholder="Ex: 8">
                                        <select id="unidadeProdutoEditar" name="unidade">
                                            <option value="pecas">Peças</option>
                                            <option value="unidade">Unidade(s)</option>
                                            <option value="ml">ml</option>
                                            <option value="g">Gramas (g)</option>
                                            <option value="porcao">Porção</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="statusProdutoEditar">Status</label>
                                    <select id="statusProdutoEditar" name="status" required>
                                        <option value="ativo" selected>Ativo</option>
                                        <option value="bloqueado">Bloqueado</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row-3">
                                <div class="form-group">
                                    <label for="valorProdutoEditar">Valor base (R$)</label>
                                    <input type="text" id="valorProdutoEditar" name="preco" placeholder="0,00" required>
                                </div>

                                <div class="form-group">
                                    <label for="serveMinEditar">Serve (mín.)</label>
                                    <input type="number" id="serveMinEditar" name="serve_min" min="1" value="1"
                                        placeholder="Ex: 1">
                                </div>

                                <div class="form-group">
                                    <label for="serveMaxEditar">Serve (máx.)</label>
                                    <input type="number" id="serveMaxEditar" name="serve_max" min="1"
                                        placeholder="Ex: 2">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="ingredientesProdutoEditar">Ingredientes</label>
                        <input type="text" id="ingredientesProdutoEditar" name="ingredientes"
                            placeholder="Ex: Arroz, alga nori, kani, manga e pepino">
                    </div>

                    <div class="form-group">
                        <label for="descricaoProdutoEditar">Descrição</label>
                        <textarea id="descricaoProdutoEditar" name="descricao" rows="2"
                            placeholder="Detalhes adicionais do produto..."></textarea>
                    </div>

                    <div class="opcoes-section">
                        <div class="opcoes-header">
                            <div>
                                <label for="tituloGrupoEditar">Opções de escolha (opcional)</label>
                                <small>Deixe em branco se o produto não tiver sabores/variações.</small>
                            </div>
                            <button type="button" class="btn-add-opcao" id="btnAddOpcaoEditar">+ Adicionar
                                sabor</button>
                        </div>

                        <div class="form-group" style="margin-bottom: 10px;">
                            <input type="text" id="tituloGrupoEditar" name="titulo_grupo"
                                placeholder="Título da escolha (Ex: Sabor do Suco, Recheio)">
                        </div>

                        <div id="lista-opcoes-editar" class="lista-opcoes"></div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancelar">Cancelar</button>
                        <button type="submit" class="btn-salvar">Salvar alterações</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL ADICIONAR PRODUTO -->
        <div class="modal-overlay" id="modalAdicionarProduto">
            <div class="modal-card">
                <div class="modal-header">
                    <h2>Novo Produto</h2>
                    <button type="button" class="btn-close-modal" aria-label="Fechar">&times;</button>
                </div>

                <form method="POST" class="modal-form" enctype="multipart/form-data">
                    <input type="hidden" name="acao" value="cadastrar">

                    <div class="form-top-grid">
                        <div class="foto-upload-group">
                            <label class="foto-box" for="inputFotoAdicionar">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#6b1d24"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="18" height="18" rx="3" ry="3"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                                <span>Adicionar Foto</span>
                            </label>
                            <input type="file" id="inputFotoAdicionar" name="imagem" accept="image/*" hidden>
                        </div>

                        <div class="inputs-coluna">
                            <div class="form-group">
                                <label for="nomeProdutoAdicionar">Nome do produto</label>
                                <input type="text" id="nomeProdutoAdicionar" name="nome" maxlength="120"
                                    placeholder="Ex: California Roll" required>
                            </div>

                            <div class="form-row-3">
                                <div class="form-group">
                                    <label for="categoriaProdutoAdicionar">Categoria</label>
                                    <select id="categoriaProdutoAdicionar" name="id_categoria" required>
                                        <option value="">Selecione...</option>
                                        <?php foreach ($categorias as $cat): ?>
                                            <option value="<?= $cat['id_categoria'] ?>">
                                                <?= htmlspecialchars($cat['nome']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="quantidadeProdutoAdicionar">Quantidade</label>
                                    <div style="display: flex; gap: 6px;">
                                        <input type="number" id="quantidadeProdutoAdicionar" name="quantidade" min="1"
                                            placeholder="Ex: 8" style="width: 45%;">
                                        <select id="unidadeProdutoAdicionar" name="unidade" style="width: 55%;">
                                            <option value="pecas">Peças</option>
                                            <option value="unidade">Unidade(s)</option>
                                            <option value="ml">ml</option>
                                            <option value="g">Gramas (g)</option>
                                            <option value="porcao">Porção</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="statusProdutoAdicionar">Status</label>
                                    <select id="statusProdutoAdicionar" name="status" required>
                                        <option value="ativo" selected>Ativo</option>
                                        <option value="bloqueado">Bloqueado</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row-3">
                                <div class="form-group">
                                    <label for="valorProdutoAdicionar">Valor base (R$)</label>
                                    <input type="text" id="valorProdutoAdicionar" name="preco" placeholder="0,00"
                                        required>
                                </div>

                                <div class="form-group">
                                    <label for="serveMinAdicionar">Serve (mín.)</label>
                                    <input type="number" id="serveMinAdicionar" name="serve_min" min="1" value="1"
                                        placeholder="Ex: 1">
                                </div>

                                <div class="form-group">
                                    <label for="serveMaxAdicionar">Serve (máx.)</label>
                                    <input type="number" id="serveMaxAdicionar" name="serve_max" min="1"
                                        placeholder="Ex: 2">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="ingredientesProdutoAdicionar">Ingredientes</label>
                        <input type="text" id="ingredientesProdutoAdicionar" name="ingredientes"
                            placeholder="Ex: Arroz, alga nori, kani, manga e pepino">
                    </div>

                    <div class="form-group">
                        <label for="descricaoProdutoAdicionar">Descrição</label>
                        <textarea id="descricaoProdutoAdicionar" name="descricao" rows="2"
                            placeholder="Detalhes adicionais do produto..."></textarea>
                    </div>

                    <div class="opcoes-section">
                        <div class="opcoes-header">
                            <div>
                                <label for="tituloGrupoAdicionar">Opções de escolha (opcional)</label>
                                <small>Deixe em branco se o produto não tiver sabores/variações.</small>
                            </div>
                            <button type="button" class="btn-add-opcao" id="btnAddOpcao">+ Adicionar sabor</button>
                        </div>

                        <div class="form-group" style="margin-bottom: 10px;">
                            <input type="text" id="tituloGrupoAdicionar" name="titulo_grupo"
                                placeholder="Título da escolha (Ex: Sabor do Suco, Recheio)">
                        </div>

                        <div id="lista-opcoes-adicionar" class="lista-opcoes"></div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancelar">Cancelar</button>
                        <button type="submit" class="btn-salvar">Adicionar produto</button>
                    </div>
                </form>
            </div>
        </div>

    </main>
    <?php include "./view/footer.php" ?>

    <script src="js/admin.js"></script>
</body>

</html>