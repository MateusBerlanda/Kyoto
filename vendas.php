<?php
require_once "data/auth-admin.php";
require_once "data/conexao.php";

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
                    value="<?= $_GET['data'] ?? date('Y-m-d') ?>">
                <button type="submit" class="btn-filtrar">Consultar</button>
            </form>
        </div>

        <!-- RESUMO -->
        <section class="resumo-vendas">
            <div class="card-kpi destaque">
                <span>Faturamento do Dia</span>
                <strong>R$ 2.480,00</strong>
            </div>
            <div class="card-kpi">
                <span>Pedidos</span>
                <strong>18</strong>
            </div>
            <div class="card-kpi">
                <span>Itens Vendidos</span>
                <strong>64</strong>
            </div>
        </section>

        <!-- BUSCA -->
        <div class="barra-busca">
            <h2>Pedidos</h2>
            <input type="search" id="busca-pedido" placeholder="Buscar mesa, pedido ou item..." class="input-busca">
        </div>

        <!-- LISTA DE PEDIDOS -->
        <section class="lista-pedidos" id="lista-pedidos">

            <details class="card-pedido" open>
                <summary class="pedido-header">
                    <div class="pedido-esq">
                        <span class="badge-mesa">Mesa 01</span>
                        <span class="pedido-info"><strong>#1042</strong> · 20:18</span>
                    </div>
                    <div class="pedido-dir">
                        <strong class="pedido-valor">R$ 156,40</strong>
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
                            <tr>
                                <td>Combinado Kyoto (30 peças)</td>
                                <td class="center">1</td>
                                <td class="right">R$ 89,90</td>
                                <td class="right"><strong>R$ 89,90</strong></td>
                            </tr>
                            <tr>
                                <td>Porção Hot Roll (8 uni.)</td>
                                <td class="center">1</td>
                                <td class="right">R$ 28,00</td>
                                <td class="right"><strong>R$ 28,00</strong></td>
                            </tr>
                            <tr>
                                <td>Temaki Salmão Completo</td>
                                <td class="center">1</td>
                                <td class="right">R$ 32,00</td>
                                <td class="right"><strong>R$ 32,00</strong></td>
                            </tr>
                            <tr>
                                <td>Coca-Cola Lata 350ml</td>
                                <td class="center">1</td>
                                <td class="right">R$ 6,50</td>
                                <td class="right"><strong>R$ 6,50</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </details>

            <details class="card-pedido">
                <summary class="pedido-header">
                    <div class="pedido-esq">
                        <span class="badge-mesa">Mesa 04</span>
                        <span class="pedido-info"><strong>#1043</strong> · 21:05 · 3 itens</span>
                    </div>
                    <div class="pedido-dir">
                        <strong class="pedido-valor">R$ 114,00</strong>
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
                            <tr>
                                <td>Yakissoba Tradicional Grande</td>
                                <td class="center">2</td>
                                <td class="right">R$ 49,00</td>
                                <td class="right"><strong>R$ 98,00</strong></td>
                            </tr>
                            <tr>
                                <td>Suco Natural de Laranja 500ml</td>
                                <td class="center">1</td>
                                <td class="right">R$ 16,00</td>
                                <td class="right"><strong>R$ 16,00</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </details>

        </section>
    </main>

    <?php include "./view/footer.php" ?>
</body>

</html>