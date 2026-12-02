<?php
require_once "data/auth-admin.php";
require_once "data/conexao.php";

date_default_timezone_set('America/Sao_Paulo');

// Valida a data recebida no GET ou usa a data atual
$dataConsulta = $_GET['data'] ?? date('Y-m-d');
$dt = DateTime::createFromFormat('Y-m-d', $dataConsulta);
if (!$dt || $dt->format('Y-m-d') !== $dataConsulta) {
    $dataConsulta = date('Y-m-d');
}

// Busca os pedidos válidos (exclui recusados) da data selecionada
$sql = "
    SELECT 
        p.id_pedido,
        p.status,
        p.valor_total,
        DATE_FORMAT(p.criado_em, '%H:%i') AS horario,
        COALESCE(m.nome_mesa, 'Balcão / Sem mesa') AS nome_mesa,
        pi.quantidade,
        pi.preco_unitario,
        pi.nome_opcao_snapshot,
        pi.acompanhamentos,
        pi.observacao,
        pr.nome AS nome_produto
    FROM pedidos p
    LEFT JOIN mesas m ON p.id_mesa = m.id_mesa
    INNER JOIN pedido_itens pi ON p.id_pedido = pi.id_pedido
    INNER JOIN produtos pr ON pi.id_produto = pr.id_produto
    WHERE DATE(p.criado_em) = ?
      AND p.status <> 'recusado'
    ORDER BY p.criado_em DESC, pi.id_item ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $dataConsulta);
$stmt->execute();
$res = $stmt->get_result();

$pedidos = [];
$faturamentoDia = 0.0;
$totalItensVendidos = 0;

while ($row = $res->fetch_assoc()) {
    $id = (int) $row['id_pedido'];

    if (!isset($pedidos[$id])) {
        $valorPedido = (float) $row['valor_total'];
        $faturamentoDia += $valorPedido;

        $pedidos[$id] = [
            'id_pedido' => $id,
            'nome_mesa' => $row['nome_mesa'],
            'horario' => $row['horario'],
            'status' => $row['status'],
            'valor_total' => $valorPedido,
            'qtd_itens' => 0,
            'itens' => []
        ];
    }

    $qtd = (int) $row['quantidade'];
    $unit = (float) $row['preco_unitario'];
    $subtotal = $qtd * $unit;

    $totalItensVendidos += $qtd;
    $pedidos[$id]['qtd_itens'] += $qtd;

    $pedidos[$id]['itens'][] = [
        'nome' => $row['nome_produto'],
        'opcao' => $row['nome_opcao_snapshot'],
        'acompanhamentos' => $row['acompanhamentos'],
        'observacao' => $row['observacao'],
        'quantidade' => $qtd,
        'preco_unitario' => $unit,
        'subtotal' => $subtotal
    ];
}
$stmt->close();

$totalPedidos = count($pedidos);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel de Vendas · Kyoto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/vendas.css">
    <link rel="stylesheet" href="css/header-admin.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
</head>

<body>
    <?php include "./view/header-admin.php" ?>

    <main class="container-adm">
        <div class="top-adm">
            <h1>Painel de Vendas</h1>

            <form method="GET" class="filtro-data">
                <input type="date" name="data" aria-label="Data da consulta"
                    value="<?= htmlspecialchars($dataConsulta) ?>">
                <button type="submit" class="btn-filtrar">Consultar</button>
            </form>
        </div>

        <!-- RESUMO -->
        <section class="resumo-vendas">
            <div class="card-kpi destaque">
                <span>Faturamento do Dia</span>
                <strong>R$ <?= number_format($faturamentoDia, 2, ',', '.') ?></strong>
            </div>
            <div class="card-kpi">
                <span>Pedidos</span>
                <strong><?= $totalPedidos ?></strong>
            </div>
            <div class="card-kpi">
                <span>Itens Vendidos</span>
                <strong><?= $totalItensVendidos ?></strong>
            </div>
        </section>

        <!-- BUSCA -->
        <div class="barra-busca">
            <h2>Pedidos</h2>
            <input type="search" id="busca-pedido" placeholder="Buscar mesa, pedido ou item..." class="input-busca">
        </div>

        <!-- LISTA DE PEDIDOS -->
        <section class="lista-pedidos" id="lista-pedidos">
            <?php if (empty($pedidos)): ?>
                <p style="text-align: center; padding: 2rem; opacity: 0.75;">
                    Nenhuma venda registrada para esta data.
                </p>
            <?php else: ?>
                <?php $primeiro = true; ?>
                <?php foreach ($pedidos as $pedido): ?>
                    <details class="card-pedido" <?= $primeiro ? 'open' : '' ?>>
                        <summary class="pedido-header">
                            <div class="pedido-esq">
                                <span class="badge-mesa"><?= htmlspecialchars($pedido['nome_mesa']) ?></span>
                                <span class="pedido-info">
                                    <strong>#<?= $pedido['id_pedido'] ?></strong> · <?= htmlspecialchars($pedido['horario']) ?>
                                    · <?= $pedido['qtd_itens'] ?>         <?= $pedido['qtd_itens'] === 1 ? 'item' : 'itens' ?>
                                </span>
                            </div>
                            <div class="pedido-dir">
                                <strong class="pedido-valor">
                                    R$ <?= number_format($pedido['valor_total'], 2, ',', '.') ?>
                                </strong>
                                <span class="seta">&#9662;</span>
                            </div>
                        </summary>

                        <div class="pedido-corpo">
                            <table class="tabela-itens">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th class="center">Qtd</th>
                                        <th class="right">Unit.</th>
                                        <th class="right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pedido['itens'] as $item): ?>
                                        <?php
                                        $detalhes = [];
                                        if (!empty($item['acompanhamentos'])) {
                                            $detalhes[] = "Acomp.: " . $item['acompanhamentos'];
                                        }
                                        if (!empty($item['observacao'])) {
                                            $detalhes[] = "Obs.: " . $item['observacao'];
                                        }
                                        ?>
                                        <tr>
                                            <td>
                                                <?= htmlspecialchars($item['nome']) ?>
                                                <?php if (!empty($item['opcao'])): ?>
                                                    <small style="opacity: 0.8;">(<?= htmlspecialchars($item['opcao']) ?>)</small>
                                                <?php endif; ?>
                                                <?php if (!empty($detalhes)): ?>
                                                    <br><small
                                                        style="opacity: 0.75;"><?= htmlspecialchars(implode(' | ', $detalhes)) ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td class="center"><?= $item['quantidade'] ?></td>
                                            <td class="right">R$ <?= number_format($item['preco_unitario'], 2, ',', '.') ?></td>
                                            <td class="right"><strong>R$
                                                    <?= number_format($item['subtotal'], 2, ',', '.') ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>
                    <?php $primeiro = false; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>

    <?php include "./view/footer.php" ?>

    <script>
        const inputBusca = document.getElementById('busca-pedido');
        const cardsPedidos = document.querySelectorAll('.card-pedido');

        if (inputBusca) {
            inputBusca.addEventListener('input', () => {
                const termo = inputBusca.value.trim().toLowerCase();

                cardsPedidos.forEach(card => {
                    const texto = card.textContent.toLowerCase();
                    card.style.display = texto.includes(termo) ? '' : 'none';
                });
            });
        }
    </script>
</body>

</html>