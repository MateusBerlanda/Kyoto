<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "data/conexao.php";
require_once "data/auth-mesa.php";

$id_mesa = (int) (
    $_SESSION['id_mesa']
    ?? $_SESSION['mesa']['id_mesa']
    ?? 0
);

function buscarMeusPedidos(mysqli $conn, int $id_mesa): array
{
    if ($id_mesa <= 0) {
        return [];
    }

    // Descobre o último pedido já encerrado dessa mesa para ocultar todo o histórico anterior
    $ultimoIdFechado = 0;
    $stmtUlt = $conn->prepare("
        SELECT COALESCE(MAX(id_pedido), 0) AS ultimo_id
        FROM pedidos
        WHERE id_mesa = ?
          AND (status IN ('pago', 'cancelado') OR status = '')
    ");
    $stmtUlt->bind_param("i", $id_mesa);
    $stmtUlt->execute();
    if ($rowUlt = $stmtUlt->get_result()->fetch_assoc()) {
        $ultimoIdFechado = (int) $rowUlt['ultimo_id'];
    }
    $stmtUlt->close();

    // Traz apenas os pedidos posteriores ao último fechamento de conta da mesa
    $sql = "
        SELECT 
            p.id_pedido,
            p.status,
            p.valor_total,
            DATE_FORMAT(p.criado_em, '%d/%m/%Y às %H:%i') AS data_hora,
            pi.quantidade,
            pi.nome_opcao_snapshot,
            pi.acompanhamentos,
            pi.observacao,
            pr.nome AS nome_produto
        FROM pedidos p
        INNER JOIN pedido_itens pi ON p.id_pedido = pi.id_pedido
        INNER JOIN produtos pr ON pi.id_produto = pr.id_produto
        WHERE p.id_mesa = ?
          AND p.id_pedido > ?
          AND p.status IN ('aguardando', 'preparando', 'concluido', 'recusado')
          AND DATE(p.criado_em) = CURDATE()
        ORDER BY p.criado_em DESC, pi.id_item ASC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id_mesa, $ultimoIdFechado);
    $stmt->execute();
    $res = $stmt->get_result();

    $pedidos = [];
    while ($row = $res->fetch_assoc()) {
        $id = (int) $row['id_pedido'];

        if (!isset($pedidos[$id])) {
            $pedidos[$id] = [
                'id_pedido' => $id,
                'status' => $row['status'],
                'valor_total' => (float) $row['valor_total'],
                'data_hora' => $row['data_hora'],
                'itens' => []
            ];
        }

        $pedidos[$id]['itens'][] = [
            'nome' => $row['nome_produto'],
            'opcao' => $row['nome_opcao_snapshot'],
            'quantidade' => (int) $row['quantidade'],
            'acompanhamentos' => $row['acompanhamentos'],
            'observacao' => $row['observacao']
        ];
    }
    $stmt->close();

    return array_values($pedidos);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'listar') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok' => true,
        'pedidos' => buscarMeusPedidos($conn, $id_mesa)
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$pedidos = buscarMeusPedidos($conn, $id_mesa);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Meus Pedidos · Kyoto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/pedidos.css">
    <link rel="stylesheet" href="css/header-cliente.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
    <style>
        .badge-status.aguardando {
            background-color: #fef3c7;
            color: #b45309;
        }

        .pedidos-vazio {
            text-align: center;
            padding: 2.5rem 1rem;
            opacity: 0.8;
        }
    </style>
</head>

<body>
    <?php include "./view/header-cliente.php" ?>

    <main class="container-pedidos">
        <div class="topo-pagina">
            <h1>Meus Pedidos</h1>
            <p>Acompanhe seus pedidos</p>
        </div>

        <div class="lista-pedidos" id="lista-pedidos"></div>
    </main>

    <?php include "./view/footer.php" ?>

    <script>
        const pedidosIniciais = <?= json_encode($pedidos, JSON_UNESCAPED_UNICODE) ?>;
        const listaPedidosEl = document.getElementById('lista-pedidos');

        const statusConfig = {
            aguardando: {
                classe: 'aguardando',
                texto: 'Aguardando',
                icone: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>`
            },
            preparando: {
                classe: 'preparando',
                texto: 'Preparando',
                icone: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>`
            },
            concluido: {
                classe: 'entregue',
                texto: 'Entregue',
                icone: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>`
            },
            recusado: {
                classe: 'cancelado',
                texto: 'Cancelado',
                icone: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8">
                            <path d="M18 6L6 18M6 6l12 12" />
                        </svg>`
            }
        };

        function escaparHtml(str) {
            const div = document.createElement('div');
            div.textContent = str ?? '';
            return div.innerHTML;
        }

        function formatarMoeda(valor) {
            return Number(valor).toLocaleString('pt-BR', {
                style: 'currency',
                currency: 'BRL'
            });
        }

        function renderizarPedidos(pedidos) {
            if (!pedidos || pedidos.length === 0) {
                listaPedidosEl.innerHTML = `
                    <div class="pedidos-vazio">
                        <p>Você ainda não realizou nenhum pedido.</p>
                    </div>
                `;
                return;
            }

            listaPedidosEl.innerHTML = pedidos.map(pedido => {
                const st = statusConfig[pedido.status] || statusConfig.aguardando;

                const itensHtml = pedido.itens.map(item => {
                    let linha = `${escaparHtml(item.nome)}`;
                    if (item.opcao) {
                        linha += ` - ${escaparHtml(item.opcao)}`;
                    }
                    linha += ` (${item.quantidade} un.)`;

                    const extras = [];
                    if (item.acompanhamentos) extras.push(`Acomp.: ${escaparHtml(item.acompanhamentos)}`);
                    if (item.observacao) extras.push(`Obs.: ${escaparHtml(item.observacao)}`);

                    const extrasHtml = extras.length
                        ? `<br><small style="opacity: 0.8;">${extras.join(' | ')}</small>`
                        : '';

                    return `<li>${linha}${extrasHtml}</li>`;
                }).join('');

                return `
                    <div class="card-pedido">
                        <div class="pedido-info">
                            <div class="pedido-cabecalho">
                                <h2>Pedido #${pedido.id_pedido}</h2>
                                <span>Realizado em: ${escaparHtml(pedido.data_hora)}.</span>
                            </div>

                            <ul class="pedido-itens">
                                ${itensHtml}
                            </ul>
                        </div>

                        <div class="pedido-lateral">
                            <div class="pedido-valor">
                                <span>Valor :</span>
                                <strong>${formatarMoeda(pedido.valor_total)}</strong>
                            </div>

                            <span class="badge-status ${st.classe}">
                                ${st.icone}
                                ${st.texto}
                            </span>
                        </div>
                    </div>
                `;
            }).join('');
        }

        async function atualizarPedidos() {
            const formData = new FormData();
            formData.append('acao', 'listar');

            try {
                const resp = await fetch(window.location.pathname, {
                    method: 'POST',
                    body: formData
                });
                const data = await resp.json();
                if (data.ok) {
                    renderizarPedidos(data.pedidos);
                }
            } catch (e) {
                // Ignora falha temporária de rede e tenta novamente no próximo ciclo
            }
        }

        renderizarPedidos(pedidosIniciais);
        setInterval(atualizarPedidos, 5000);
    </script>
</body>

</html>