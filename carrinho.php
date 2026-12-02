<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "data/conexao.php";
require_once "data/auth-mesa.php";

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao_carrinho'] ?? '') === 'adicionar') {
    $id_produto = (int) ($_POST['id_produto'] ?? 0);
    $quantidade = max(1, (int) ($_POST['quantidade'] ?? 1));
    $id_opcao = !empty($_POST['id_opcao']) ? (int) $_POST['id_opcao'] : null;
    $acompanhamentos = (isset($_POST['acompanhamentos']) && is_array($_POST['acompanhamentos']))
        ? implode(', ', $_POST['acompanhamentos'])
        : '';
    $observacao = trim($_POST['observacao'] ?? '');

    if ($id_produto > 0) {
        $stmt = $conn->prepare("SELECT id_produto, nome, preco, imagem, descricao, ingredientes FROM produtos WHERE id_produto = ? AND status = 'ativo'");
        $stmt->bind_param("i", $id_produto);
        $stmt->execute();
        $produto = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($produto) {
            $acrescimo = 0.0;
            $nomeOpcao = null;

            if ($id_opcao !== null) {
                $stmtOp = $conn->prepare("SELECT o.nome, o.acrescimo 
                                            FROM opcoes o 
                                            INNER JOIN grupos_opcoes g ON o.id_grupo = g.id_grupo 
                                            WHERE o.id_opcao = ? AND g.id_produto = ? AND o.disponivel = 1");
                $stmtOp->bind_param("ii", $id_opcao, $id_produto);
                $stmtOp->execute();
                $opcao = $stmtOp->get_result()->fetch_assoc();
                $stmtOp->close();

                if ($opcao) {
                    $acrescimo = (float) $opcao['acrescimo'];
                    $nomeOpcao = $opcao['nome'];
                } else {
                    $id_opcao = null;
                }
            }

            $precoUnitario = (float) $produto['preco'] + $acrescimo;
            $chave = md5($id_produto . '|' . ($id_opcao ?? 0) . '|' . $acompanhamentos . '|' . $observacao);

            if (isset($_SESSION['carrinho'][$chave])) {
                $_SESSION['carrinho'][$chave]['quantidade'] += $quantidade;
            } else {
                $_SESSION['carrinho'][$chave] = [
                    'id_produto' => $id_produto,
                    'nome' => $produto['nome'],
                    'imagem' => $produto['imagem'],
                    'descricao' => $produto['descricao'],
                    'ingredientes' => $produto['ingredientes'],
                    'id_opcao' => $id_opcao,
                    'nome_opcao_snapshot' => $nomeOpcao,
                    'preco_unitario' => $precoUnitario,
                    'quantidade' => $quantidade,
                    'acompanhamentos' => $acompanhamentos,
                    'observacao' => $observacao,
                ];
            }
        }
    }

    header("Location: carrinho.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao_carrinho'])) {
    header('Content-Type: application/json; charset=utf-8');
    $acao = $_POST['acao_carrinho'];
    $chave = $_POST['chave'] ?? '';

    if ($acao === 'alterar_qtd' && isset($_SESSION['carrinho'][$chave])) {
        $novaQtd = max(1, (int) ($_POST['quantidade'] ?? 1));
        $_SESSION['carrinho'][$chave]['quantidade'] = $novaQtd;
    } elseif ($acao === 'remover' && isset($_SESSION['carrinho'][$chave])) {
        unset($_SESSION['carrinho'][$chave]);
    } elseif ($acao === 'finalizar') {
        if (empty($_SESSION['carrinho'])) {
            echo json_encode(['ok' => false, 'erro' => 'Carrinho vazio.']);
            exit;
        }

        $id_mesa = (int) (
            $_SESSION['id_mesa']
            ?? $_SESSION['mesa']['id_mesa']
            ?? $_POST['id_mesa']
            ?? 0
        );

        $valorTotal = 0.0;
        foreach ($_SESSION['carrinho'] as $item) {
            $valorTotal += (float) $item['preco_unitario'] * (int) $item['quantidade'];
        }

        $conn->begin_transaction();
        try {
            $stmtPedido = $conn->prepare("INSERT INTO pedidos (id_mesa, status, valor_total) VALUES (NULLIF(?, 0), 'aguardando', ?)");
            $stmtPedido->bind_param("id", $id_mesa, $valorTotal);
            $stmtPedido->execute();
            $id_pedido = $conn->insert_id;
            $stmtPedido->close();

            $stmtItem = $conn->prepare("
                INSERT INTO pedido_itens 
                (id_pedido, id_produto, id_opcao, nome_opcao_snapshot, quantidade, preco_unitario, acompanhamentos, observacao) 
                VALUES (?, ?, NULLIF(?, 0), ?, ?, ?, ?, ?)
            ");

            foreach ($_SESSION['carrinho'] as $item) {
                $id_opcao = (int) ($item['id_opcao'] ?? 0);
                $nome_opcao = $item['nome_opcao_snapshot'] ?? null;
                $acomp = !empty($item['acompanhamentos']) ? $item['acompanhamentos'] : null;
                $obs = !empty($item['observacao']) ? $item['observacao'] : null;

                $stmtItem->bind_param(
                    "iiisidss",
                    $id_pedido,
                    $item['id_produto'],
                    $id_opcao,
                    $nome_opcao,
                    $item['quantidade'],
                    $item['preco_unitario'],
                    $acomp,
                    $obs
                );
                $stmtItem->execute();
            }
            $stmtItem->close();

            $conn->commit();
            $_SESSION['carrinho'] = [];

            echo json_encode(['ok' => true, 'id_pedido' => $id_pedido]);
        } catch (Throwable $e) {
            $conn->rollback();
            echo json_encode([
                'ok' => false,
                'erro' => 'Erro ao enviar pedido para a cozinha: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    echo json_encode(['ok' => true]);
    exit;
}

$carrinho = $_SESSION['carrinho'];
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/carrinho.css">
    <link rel="stylesheet" href="css/header-cliente.css">
    <link rel="stylesheet" href="css/footer.css">
    <title>Carrinho · Kyoto</title>
    <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
</head>

<body>
    <?php include "./view/header-cliente.php" ?>

    <main class="carrinho-container">
        <a href="cardapio.php" class="voltar">
            <svg viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M7 1 3 5l4 4" />
            </svg>
            VOLTAR
        </a>

        <div class="carrinho-conteudo">
            <section class="itens" id="lista-itens">
                <?php foreach ($carrinho as $chave => $item): ?>
                    <?php
                    $imgSrc = 'https://placehold.co/150x150';

                    if (!empty($item['imagem'])) {
                        $caminho = ltrim(trim($item['imagem']), './');

                        if (str_starts_with($caminho, 'http://') || str_starts_with($caminho, 'https://')) {
                            $imgSrc = $caminho;
                        } elseif (str_starts_with($caminho, 'img-produtos/') || str_starts_with($caminho, 'img/')) {
                            $imgSrc = $caminho;
                        } else {
                            $imgSrc = 'img-produtos/' . $caminho;
                        }
                    }

                    $detalhesModal = [];
                    if (!empty($item['descricao'])) {
                        $detalhesModal[] = $item['descricao'];
                    }
                    if (!empty($item['nome_opcao_snapshot'])) {
                        $detalhesModal[] = "Opção: " . $item['nome_opcao_snapshot'];
                    }
                    if (!empty($item['acompanhamentos'])) {
                        $detalhesModal[] = "Acompanhamentos: " . $item['acompanhamentos'];
                    }
                    if (!empty($item['observacao'])) {
                        $detalhesModal[] = "Obs.: " . $item['observacao'];
                    }
                    $textoDescricaoModal = !empty($detalhesModal)
                        ? implode(' | ', $detalhesModal)
                        : 'Sem descrição adicional.';
                    ?>

                    <article class="item-card" data-chave="<?= htmlspecialchars($chave) ?>"
                        data-preco="<?= (float) $item['preco_unitario'] ?>"
                        data-descricao="<?= htmlspecialchars($textoDescricaoModal) ?>"
                        data-ingredientes="<?= htmlspecialchars($item['ingredientes'] ?? 'Não informado.') ?>">

                        <div class="item-img-wrapper">
                            <button type="button" class="btn-info"
                                aria-label="Ver informações de <?= htmlspecialchars($item['nome']) ?>">i</button>
                            <img class="item-img" src="<?= htmlspecialchars($imgSrc) ?>"
                                onerror="this.onerror=null; this.src='https://placehold.co/150x150';"
                                alt="<?= htmlspecialchars($item['nome']) ?>">
                        </div>

                        <div class="item-info">
                            <h2>
                                <?= htmlspecialchars($item['nome']) ?>
                                <?php if (!empty($item['nome_opcao_snapshot'])): ?>
                                    <small style="font-weight: 400; font-size: 0.85em;">
                                        (<?= htmlspecialchars($item['nome_opcao_snapshot']) ?>)
                                    </small>
                                <?php endif; ?>
                            </h2>
                            <p class="item-preco">
                                R$ <?= number_format((float) $item['preco_unitario'], 2, ',', '.') ?>
                            </p>
                        </div>

                        <div class="acoes-item">
                            <div class="quantidade">
                                <button type="button" class="btn-menos" aria-label="Diminuir quantidade">-</button>
                                <span class="valor"><?= (int) $item['quantidade'] ?></span>
                                <button type="button" class="btn-mais" aria-label="Aumentar quantidade">+</button>
                            </div>
                            <button type="button" class="btn-excluir"
                                aria-label="Remover <?= htmlspecialchars($item['nome']) ?> do carrinho">
                                <svg viewBox="0 0 448 512" width="18" height="18" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                                </svg>
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>

                <p class="carrinho-vazio" id="carrinho-vazio"
                    style="display: <?= empty($carrinho) ? 'block' : 'none' ?>;">
                    Seu carrinho está vazio.
                </p>

                <?php if (isset($_GET['enviado'])): ?>
                    <p class="msg-enviado" id="msg-enviado" style="display: block;">
                        Seu pedido foi enviado para a cozinha!
                    </p>
                <?php endif; ?>
            </section>

            <aside class="pedido">
                <h2>Seu pedido</h2>

                <div class="pedido-linhas">
                    <div class="pedido-linha">
                        <span>Total de unidades:</span>
                        <strong id="total-unidades">0</strong>
                    </div>
                </div>

                <hr>

                <div class="valor-pedido">
                    <span>Valor do pedido:</span>
                    <strong id="valor-total">R$ 0,00</strong>
                </div>

                <button type="button" class="btn-finalizar" id="btn-finalizar" <?= empty($carrinho) ? 'disabled' : '' ?>>
                    Finalizar pedido
                </button>
            </aside>
        </div>
    </main>

    <!-- Modal de Informações do Produto -->
    <div class="modal-overlay" id="modal-info" aria-hidden="true">
        <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="modal-titulo">
            <button type="button" class="modal-fechar" id="btn-fechar-modal" aria-label="Fechar modal">&times;</button>

            <div class="modal-header">
                <img id="modal-img" src="" alt="">
                <div>
                    <h3 id="modal-titulo">Nome do Produto</h3>
                    <span id="modal-preco" class="modal-preco">R$ 0,00</span>
                </div>
            </div>

            <div class="modal-body">
                <p id="modal-descricao" class="modal-descricao"></p>
                <div class="modal-ingredientes-box">
                    <strong>Ingredientes:</strong>
                    <p id="modal-ingredientes"></p>
                </div>
            </div>
        </div>
    </div>

    <?php include "./view/footer.php" ?>

    <script>
        const totalUnidadesEl = document.getElementById('total-unidades');
        const valorTotalEl = document.getElementById('valor-total');
        const carrinhoVazioEl = document.getElementById('carrinho-vazio');
        const btnFinalizar = document.getElementById('btn-finalizar');

        // Elementos do Modal
        const modalOverlay = document.getElementById('modal-info');
        const btnFecharModal = document.getElementById('btn-fechar-modal');
        const modalImg = document.getElementById('modal-img');
        const modalTitulo = document.getElementById('modal-titulo');
        const modalPreco = document.getElementById('modal-preco');
        const modalDescricao = document.getElementById('modal-descricao');
        const modalIngredientes = document.getElementById('modal-ingredientes');

        function formatarMoeda(valor) {
            return valor.toLocaleString('pt-BR', {
                style: 'currency',
                currency: 'BRL'
            });
        }

        function sincronizarSessao(dados) {
            const formData = new FormData();
            Object.entries(dados).forEach(([k, v]) => formData.append(k, v));
            return fetch('carrinho.php', {
                method: 'POST',
                body: formData
            });
        }

        function abrirModal(card) {
            const titulo = card.querySelector('h2').textContent.trim();
            const preco = card.querySelector('.item-preco').textContent.trim();
            const imgSrc = card.querySelector('.item-img').src;
            const descricao = card.dataset.descricao || '';
            const ingredientes = card.dataset.ingredientes || '';

            modalTitulo.textContent = titulo;
            modalPreco.textContent = preco;
            modalImg.src = imgSrc;
            modalImg.alt = titulo;
            modalDescricao.textContent = descricao;
            modalIngredientes.textContent = ingredientes;

            modalOverlay.classList.add('ativo');
            modalOverlay.setAttribute('aria-hidden', 'false');
        }

        function fecharModal() {
            modalOverlay.classList.remove('ativo');
            modalOverlay.setAttribute('aria-hidden', 'true');
        }

        btnFecharModal.addEventListener('click', fecharModal);

        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                fecharModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalOverlay.classList.contains('ativo')) {
                fecharModal();
            }
        });

        function atualizarResumo() {
            const cardsAtivos = document.querySelectorAll('.item-card');
            let totalUnidades = 0;
            let valorTotal = 0;

            cardsAtivos.forEach(card => {
                const preco = parseFloat(card.dataset.preco);
                const qtd = parseInt(card.querySelector('.valor').textContent, 10);
                totalUnidades += qtd;
                valorTotal += preco * qtd;
            });

            totalUnidadesEl.textContent = totalUnidades;
            valorTotalEl.textContent = formatarMoeda(valorTotal);

            const vazio = cardsAtivos.length === 0;
            if (carrinhoVazioEl) {
                carrinhoVazioEl.style.display = vazio ? 'block' : 'none';
            }
            btnFinalizar.disabled = vazio;
        }

        document.querySelectorAll('.item-card').forEach(card => {
            const chave = card.dataset.chave;
            const btnMenos = card.querySelector('.btn-menos');
            const btnMais = card.querySelector('.btn-mais');
            const btnExcluir = card.querySelector('.btn-excluir');
            const btnInfo = card.querySelector('.btn-info');
            const valorEl = card.querySelector('.valor');

            let quantidade = parseInt(valorEl.textContent, 10) || 1;
            const minimo = 1;

            function atualizarItem(salvarNoServidor = false) {
                valorEl.textContent = quantidade;
                btnMenos.disabled = quantidade <= minimo;
                atualizarResumo();

                if (salvarNoServidor) {
                    sincronizarSessao({
                        acao_carrinho: 'alterar_qtd',
                        chave: chave,
                        quantidade: quantidade
                    });
                }
            }

            btnInfo.addEventListener('click', () => abrirModal(card));

            btnMais.addEventListener('click', () => {
                quantidade += 1;
                atualizarItem(true);
            });

            btnMenos.addEventListener('click', () => {
                if (quantidade > minimo) {
                    quantidade -= 1;
                    atualizarItem(true);
                }
            });

            btnExcluir.addEventListener('click', () => {
                card.remove();
                atualizarResumo();
                sincronizarSessao({
                    acao_carrinho: 'remover',
                    chave: chave
                });
            });

            atualizarItem(false);
        });

        atualizarResumo();

        btnFinalizar.addEventListener('click', async () => {
            btnFinalizar.disabled = true;
            btnFinalizar.textContent = 'Enviando...';

            const formData = new FormData();
            formData.append('acao_carrinho', 'finalizar');

            try {
                const resp = await fetch('carrinho.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await resp.json();

                if (data.ok) {
                    window.location.href = 'carrinho.php?enviado=1';
                } else {
                    alert(data.erro || 'Não foi possível finalizar o pedido.');
                    btnFinalizar.disabled = false;
                    btnFinalizar.textContent = 'Finalizar pedido';
                }
            } catch (e) {
                alert('Erro de conexão ao enviar o pedido.');
                btnFinalizar.disabled = false;
                btnFinalizar.textContent = 'Finalizar pedido';
            }
        });
    </script>
</body>

</html>