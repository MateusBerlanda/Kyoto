<?php
require_once "data/auth-garcom.php";
require_once "data/conexao.php";

$erro_fechamento = '';

// 1. Processa o fechamento da conta quando o garçom confirmar no modal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fechar_mesa_id'])) {
    $id_mesa_fechar = (int) $_POST['fechar_mesa_id'];
    $forma_pagamento = trim($_POST['forma_pagamento'] ?? 'Pix');

    if ($id_mesa_fechar > 0) {
        try {
            // Garante que o ENUM da coluna status aceita 'pago'
            $colStatus = $conn->query("SHOW COLUMNS FROM pedidos LIKE 'status'");
            if ($colStatus && ($infoStatus = $colStatus->fetch_assoc())) {
                if (stripos($infoStatus['Type'], 'enum') !== false && stripos($infoStatus['Type'], "'pago'") === false) {
                    $conn->query("ALTER TABLE pedidos MODIFY COLUMN status ENUM('aguardando', 'preparando', 'concluido', 'recusado', 'pago') NOT NULL DEFAULT 'aguardando'");
                }
            }

            // Verifica se a coluna forma_pagamento existe na tabela pedidos
            $colPag = $conn->query("SHOW COLUMNS FROM pedidos LIKE 'forma_pagamento'");
            $temFormaPag = ($colPag && $colPag->num_rows > 0);

            if ($temFormaPag) {
                $stmt = $conn->prepare("
                    UPDATE pedidos 
                    SET status = 'pago', forma_pagamento = ? 
                    WHERE id_mesa = ? AND status NOT IN ('recusado', 'cancelado', 'pago')
                ");
                $stmt->bind_param("si", $forma_pagamento, $id_mesa_fechar);
            } else {
                $stmt = $conn->prepare("
                    UPDATE pedidos 
                    SET status = 'pago' 
                    WHERE id_mesa = ? AND status NOT IN ('recusado', 'cancelado', 'pago')
                ");
                $stmt->bind_param("i", $id_mesa_fechar);
            }

            $stmt->execute();
            $stmt->close();

            header("Location: garcom.php?fechada=1");
            exit;
        } catch (Throwable $e) {
            $erro_fechamento = "Erro ao fechar conta: " . $e->getMessage();
        }
    }
}

// 2. Busca as mesas ativas e o resumo de consumo
$sql = "
    SELECT 
        m.id_mesa, 
        m.nome_mesa,
        COUNT(p.id_pedido) AS qtd_pedidos,
        COALESCE(SUM(p.valor_total), 0) AS consumo_atual
    FROM mesas m
    LEFT JOIN pedidos p 
        ON p.id_mesa = m.id_mesa 
        AND p.status NOT IN ('recusado', 'cancelado', 'pago')
    WHERE m.status_mesa = 'ativa'
    GROUP BY m.id_mesa, m.nome_mesa
    ORDER BY m.id_mesa ASC
";
$res = $conn->query($sql);
$mesas = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

// 3. Busca os itens consumidos em cada mesa para listar no modal
$itens_por_mesa = [];
$sql_itens = "
    SELECT 
        p.id_mesa,
        pi.quantidade,
        pi.nome_opcao_snapshot,
        pr.nome AS nome_produto,
        (pi.quantidade * pi.preco_unitario) AS subtotal_item
    FROM pedidos p
    INNER JOIN pedido_itens pi ON pi.id_pedido = p.id_pedido
    INNER JOIN produtos pr ON pr.id_produto = pi.id_produto
    WHERE p.status NOT IN ('recusado', 'cancelado', 'pago')
    ORDER BY p.id_pedido ASC
";

$res_itens = $conn->query($sql_itens);
if ($res_itens) {
    while ($row = $res_itens->fetch_assoc()) {
        $nome_exibicao = $row['nome_produto'];
        if (!empty($row['nome_opcao_snapshot'])) {
            $nome_exibicao .= ' (' . $row['nome_opcao_snapshot'] . ')';
        }

        $itens_por_mesa[$row['id_mesa']][] = [
            'qtd' => (int) $row['quantidade'],
            'nome' => $nome_exibicao,
            'valor' => (float) $row['subtotal_item']
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel do Garçom · Kyoto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/header-admin.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/garcom.css">
    <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
</head>

<body>
    <?php include "./view/header-garcom.php"; ?>

    <main class="container">
        <h1 class="titulo-painel">Visão Geral das Mesas</h1>
        <p class="subtitulo-painel">Acompanhe a ocupação do salão, consulte consumos e encerre contas</p>

        <?php if ($erro_fechamento !== ''): ?>
            <p style="background:#fee2e2; color:#b91c1c; padding:12px 16px; border-radius:8px; margin-bottom:16px;">
                <?= htmlspecialchars($erro_fechamento) ?>
            </p>
        <?php endif; ?>

        <?php if (isset($_GET['fechada'])): ?>
            <p class="alerta-sucesso">Conta encerrada com sucesso! A mesa já está livre para o próximo cliente.</p>
        <?php endif; ?>

        <div class="grid-mesas">
            <?php foreach ($mesas as $mesa):
                $ocupada = $mesa['qtd_pedidos'] > 0;
                $consumo = (float) $mesa['consumo_atual'];
                $id_mesa = (int) $mesa['id_mesa'];
                ?>
                <div class="card-mesa">
                    <div class="card-topo">
                        <div>
                            <div class="nome-mesa"><?= htmlspecialchars($mesa['nome_mesa']) ?></div>
                            <div class="qtd-pedidos"><?= $mesa['qtd_pedidos'] ?> pedido(s) válido(s)</div>
                        </div>

                        <span class="badge-status <?= $ocupada ? 'badge-ocupada' : 'badge-livre' ?>">
                            <?= $ocupada ? 'Ocupada' : 'Livre' ?>
                        </span>
                    </div>

                    <div class="box-consumo">
                        <span>Consumo atual:</span>
                        <strong>R$<?= number_format($consumo, 2, ',', '.') ?></strong>
                    </div>

                    <button type="button" class="btn-fechar-conta"
                        onclick="abrirModalConta('<?= htmlspecialchars($mesa['nome_mesa'], ENT_QUOTES) ?>', <?= $consumo ?>, <?= $id_mesa ?>)">
                        Fechar Conta
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <!-- Modal Fechar Conta com Lista de Itens -->
    <div class="modal-overlay" id="modalConta">
        <div class="modal-box">
            <div class="modal-header">
                <span id="modalTitulo">Fechar Conta</span>
                <button type="button" class="modal-close" onclick="fecharModalConta()">✕</button>
            </div>

            <form method="POST" action="garcom.php" class="modal-body">
                <input type="hidden" name="fechar_mesa_id" id="inputMesaId">
                <input type="hidden" name="forma_pagamento" id="inputFormaPagamento" value="Pix">

                <div class="lista-itens-box" id="modalListaItens"></div>

                <div class="linha-total">
                    <span>Total a pagar:</span>
                    <span id="modalTotal">R$ 0,00</span>
                </div>

                <p class="titulo-pagamento">Forma de pagamento</p>
                <div class="pagamentos-grid">
                    <button type="button" class="btn-pag ativo" onclick="selecionarPag(this, 'Pix')">Pix</button>
                    <button type="button" class="btn-pag" onclick="selecionarPag(this, 'Cartão de Crédito')">Cartão de
                        Crédito</button>
                    <button type="button" class="btn-pag" onclick="selecionarPag(this, 'Cartão de Débito')">Cartão de
                        Débito</button>
                    <button type="button" class="btn-pag" onclick="selecionarPag(this, 'Dinheiro')">Dinheiro</button>
                </div>

                <div class="modal-acoes">
                    <button type="button" class="btn-cancelar" onclick="fecharModalConta()">Cancelar</button>
                    <button type="submit" class="btn-confirmar" id="btnConfirmarFechamento">Confirmar fechamento de
                        conta</button>
                </div>
            </form>
        </div>
    </div>

    <?php include "./view/footer.php"; ?>

    <script>
        const itensPorMesa = <?= json_encode($itens_por_mesa, JSON_UNESCAPED_UNICODE) ?>;

        function formatarReal(valor) {
            return 'R$ ' + valor.toFixed(2).replace('.', ',');
        }

        function abrirModalConta(nomeMesa, total, idMesa) {
            document.getElementById('modalTitulo').textContent = 'Fechar Conta - ' + nomeMesa;
            document.getElementById('modalTotal').textContent = formatarReal(total);
            document.getElementById('inputMesaId').value = idMesa;

            const containerItens = document.getElementById('modalListaItens');
            const itens = itensPorMesa[idMesa] || [];
            const btnConfirmar = document.getElementById('btnConfirmarFechamento');

            if (itens.length === 0) {
                containerItens.innerHTML = '<p class="sem-itens">Nenhum item consumido nesta mesa.</p>';
                btnConfirmar.disabled = true;
                btnConfirmar.style.opacity = '0.5';
            } else {
                containerItens.innerHTML = itens.map(item => `
                    <div class="item-consumido">
                        <span><strong>${item.qtd}x</strong> ${item.nome}</span>
                        <span>${formatarReal(item.valor)}</span>
                    </div>
                `).join('');
                btnConfirmar.disabled = false;
                btnConfirmar.style.opacity = '1';
            }

            document.getElementById('modalConta').style.display = 'flex';
        }

        function fecharModalConta() {
            document.getElementById('modalConta').style.display = 'none';
        }

        function selecionarPag(btn, forma) {
            document.querySelectorAll('.btn-pag').forEach(b => b.classList.remove('ativo'));
            btn.classList.add('ativo');
            document.getElementById('inputFormaPagamento').value = forma;
        }
    </script>
</body>

</html>