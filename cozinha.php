<?php
require_once "data/auth-cozinha.php";
require_once "data/conexao.php";

function buscarPedidosCozinha(mysqli $conn): array
{
    $sql = "
        SELECT 
            p.id_pedido,
            p.status,
            DATE_FORMAT(p.criado_em, '%H:%i') AS horario,
            COALESCE(m.nome_mesa, 'Balcão / Sem mesa') AS nome_mesa,
            pi.quantidade,
            pi.nome_opcao_snapshot,
            pi.acompanhamentos,
            pi.observacao,
            pr.nome AS nome_produto
        FROM pedidos p
        LEFT JOIN mesas m ON p.id_mesa = m.id_mesa
        INNER JOIN pedido_itens pi ON p.id_pedido = pi.id_pedido
        INNER JOIN produtos pr ON pi.id_produto = pr.id_produto
        WHERE p.status IN ('aguardando', 'preparando', 'concluido')
        AND DATE(p.criado_em) = CURDATE()
        ORDER BY p.criado_em ASC, pi.id_item ASC
    ";

    $res = $conn->query($sql);
    $grupos = [
        'aguardando' => [],
        'preparando' => [],
        'concluido' => []
    ];

    while ($row = $res->fetch_assoc()) {
        $id = (int) $row['id_pedido'];
        $status = $row['status'];

        if (!isset($grupos[$status][$id])) {
            $grupos[$status][$id] = [
                'id_pedido' => $id,
                'nome_mesa' => $row['nome_mesa'],
                'horario' => $row['horario'],
                'itens' => []
            ];
        }

        $grupos[$status][$id]['itens'][] = [
            'nome' => $row['nome_produto'],
            'opcao' => $row['nome_opcao_snapshot'],
            'quantidade' => (int) $row['quantidade'],
            'acompanhamentos' => $row['acompanhamentos'],
            'observacao' => $row['observacao']
        ];
    }

    return [
        'aguardando' => array_values($grupos['aguardando']),
        'preparando' => array_values($grupos['preparando']),
        'concluido' => array_values($grupos['concluido']),
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {
    header('Content-Type: application/json; charset=utf-8');
    $acao = $_POST['acao'];

    if ($acao === 'mudar_status') {
        $id_pedido = (int) ($_POST['id_pedido'] ?? 0);
        $novo_status = $_POST['status'] ?? '';
        $permitidos = ['preparando', 'concluido', 'recusado'];

        if ($id_pedido > 0 && in_array($novo_status, $permitidos, true)) {
            $stmt = $conn->prepare("UPDATE pedidos SET status = ? WHERE id_pedido = ?");
            $stmt->bind_param("si", $novo_status, $id_pedido);
            $stmt->execute();
            $stmt->close();
        }
        echo json_encode(['ok' => true, 'pedidos' => buscarPedidosCozinha($conn)]);
        exit;
    }

    if ($acao === 'listar') {
        echo json_encode(['ok' => true, 'pedidos' => buscarPedidosCozinha($conn)]);
        exit;
    }
}

$pedidos = buscarPedidosCozinha($conn);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cozinha · Kyoto</title>
    <link rel="stylesheet" href="../css/cozinha.css">
    <link rel="stylesheet" href="../css/header-admin.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">
</head>

<body>
    <?php include "./view/header-admin.php" ?>

    <main>

        <div class="topbar">
            <h1>Cozinha</h1>
            <p>Cada pedido, no seu tempo. Cada detalhe, com cuidado.</p>
        </div>

        <div class="pedidos">
            <!-- AGUARDANDO -->
            <div class="pedido">
                <div class="title aguardandotitle">
                    <h2>Aguardando</h2>
                    <span class="count" id="aguardando-count"><?= count($pedidos['aguardando']) ?></span>
                </div>
                <div class="box-pedidos" id="lista-aguardando"></div>
            </div>

            <!-- EM PREPARO -->
            <div class="pedido">
                <div class="title preparandotitle">
                    <h2>Preparando</h2>
                    <span class="count" id="preparando-count"><?= count($pedidos['preparando']) ?></span>
                </div>
                <div class="box-pedidos" id="lista-preparando"></div>
            </div>

            <!-- CONCLUÍDO -->
            <div class="pedido">
                <div class="title concluidotitle">
                    <h2>Concluído</h2>
                    <span class="count" id="concluido-count"><?= count($pedidos['concluido']) ?></span>
                </div>
                <div class="box-pedidos" id="lista-concluido"></div>
            </div>
        </div>

    </main>
    <?php include "./view/footer.php" ?>

    <script>
        const dadosIniciais = <?= json_encode($pedidos, JSON_UNESCAPED_UNICODE) ?>;

        const svgRelogio = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M232 120C232 106.7 242.7 96 256 96C269.3 96 280 106.7 280 120V243.2L365.3 300C376.3 307.4 379.3 322.3 371.1 333.3C364.6 344.3 349.7 347.3 338.7 339.1L242.7 275.1C236 271.5 232 264 232 255.1L232 120zM256 0C397.4 0 512 114.6 512 256C512 397.4 397.4 512 256 512C114.6 512 0 397.4 0 256C0 114.6 114.6 0 256 0zM48 256C48 370.9 141.1 464 256 464C370.9 464 464 370.9 464 256C464 141.1 370.9 48 256 48C141.1 48 48 141.1 48 256z"/></svg>`;
        const svgCheck = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M243.8 339.8C232.9 350.7 215.1 350.7 204.2 339.8L140.2 275.8C129.3 264.9 129.3 247.1 140.2 236.2C151.1 225.3 168.9 225.3 179.8 236.2L224 280.4L332.2 172.2C343.1 161.3 360.9 161.3 371.8 172.2C382.7 183.1 382.7 200.9 371.8 211.8L243.8 339.8zM512 256C512 397.4 397.4 512 256 512C114.6 512 0 397.4 0 256C0 114.6 114.6 0 256 0C397.4 0 512 114.6 512 256zM256 48C141.1 48 48 141.1 48 256C48 370.9 141.1 464 256 464C370.9 464 464 370.9 464 256C464 141.1 370.9 48 256 48z"/></svg>`;
        const svgRecusar = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M175 175C184.4 165.7 199.6 165.7 208.1 175L255.1 222.1L303 175C312.4 165.7 327.6 165.7 336.1 175C346.3 184.4 346.3 199.6 336.1 208.1L289.9 255.1L336.1 303C346.3 312.4 346.3 327.6 336.1 336.1C327.6 346.3 312.4 346.3 303 336.1L255.1 289.9L208.1 336.1C199.6 346.3 184.4 346.3 175 336.1C165.7 327.6 165.7 312.4 175 303L222.1 255.1L175 208.1C165.7 199.6 165.7 184.4 175 175V175zM512 256C512 397.4 397.4 512 256 512C114.6 512 0 397.4 0 256C0 114.6 114.6 0 256 0C397.4 0 512 114.6 512 256zM256 48C141.1 48 48 141.1 48 256C48 370.9 141.1 464 256 464C370.9 464 464 370.9 464 256C464 141.1 370.9 48 256 48z"/></svg>`;

        function escaparHtml(str) {
            const div = document.createElement('div');
            div.textContent = str ?? '';
            return div.innerHTML;
        }

        function montarCardPedido(pedido, tipo) {
            const itensHtml = pedido.itens.map(item => {
                let texto = `${escaparHtml(item.nome)}`;
                if (item.opcao) texto += ` - ${escaparHtml(item.opcao)}`;
                texto += ` (${item.quantidade} uni.)`;

                let extras = [];
                if (item.acompanhamentos) extras.push(`Acomp.: ${escaparHtml(item.acompanhamentos)}`);
                if (item.observacao) extras.push(`Obs.: ${escaparHtml(item.observacao)}`);

                const extrasHtml = extras.length
                    ? `<br><small style="opacity: 0.85;">${extras.join(' | ')}</small>`
                    : '';

                return `<li>${texto}${extrasHtml}</li>`;
            }).join('');

            let botoesHtml = '';
            if (tipo === 'aguardando') {
                botoesHtml = `
                    <div class="btns-pedidos">
                        <button type="button" class="recusar" onclick="alterarStatus(${pedido.id_pedido}, 'recusado')">${svgRecusar} Recusar</button>
                        <button type="button" class="aceitar" onclick="alterarStatus(${pedido.id_pedido}, 'preparando')">${svgCheck} Aceitar</button>
                    </div>`;
            } else if (tipo === 'preparando') {
                botoesHtml = `
                    <button type="button" class="concluir" onclick="alterarStatus(${pedido.id_pedido}, 'concluido')">${svgCheck} Concluir pedido</button>`;
            } else {
                botoesHtml = `
                    <button type="button" class="btn-concluido" disabled>${svgCheck} Pedido Concluído</button>`;
            }

            return `
                <div class="top-box ${tipo}">
                    <div class="mesa-horario">
                        <h2>${escaparHtml(pedido.nome_mesa)} <small style="font-size:0.75em; opacity:0.7;">#${pedido.id_pedido}</small></h2>
                        <div class="horario">
                            ${svgRelogio}
                            <span>${escaparHtml(pedido.horario)}</span>
                        </div>
                    </div>
                    <div class="itens-pedidos">
                        <ul>${itensHtml}</ul>
                    </div>
                    ${botoesHtml}
                </div>
            `;
        }

        function renderizarQuadro(dados) {
            ['aguardando', 'preparando', 'concluido'].forEach(status => {
                const container = document.getElementById(`lista-${status}`);
                const contador = document.getElementById(`${status}-count`);
                const lista = dados[status] || [];

                contador.textContent = lista.length;
                container.innerHTML = lista.map(p => montarCardPedido(p, status)).join('');
            });
        }

        async function alterarStatus(idPedido, novoStatus) {
            const formData = new FormData();
            formData.append('acao', 'mudar_status');
            formData.append('id_pedido', idPedido);
            formData.append('status', novoStatus);

            const resp = await fetch('cozinha.php', { method: 'POST', body: formData });
            const data = await resp.json();
            if (data.ok) {
                renderizarQuadro(data.pedidos);
            }
        }

        async function atualizarAutomaticamente() {
            const formData = new FormData();
            formData.append('acao', 'listar');

            try {
                const resp = await fetch('cozinha.php', { method: 'POST', body: formData });
                const data = await resp.json();
                if (data.ok) {
                    renderizarQuadro(data.pedidos);
                }
            } catch (e) {
                // Ignora falha temporária de rede e tenta no próximo ciclo
            }
        }

        // Renderiza os pedidos carregados no PHP e atualiza a cada 5 segundos
        renderizarQuadro(dadosIniciais);
        setInterval(atualizarAutomaticamente, 5000);
    </script>
</body>

</html>