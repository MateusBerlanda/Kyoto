<?php
require_once "data/auth-mesa.php";
require_once "data/conexao.php";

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
    <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
</head>

<body>
    <?php include "./view/header-cliente.php" ?>

    <main class="container-pedidos">
        <div class="topo-pagina">
            <h1>Meus Pedidos</h1>
            <p>Acompanhe seus pedidos</p>
        </div>

        <div class="lista-pedidos">

            <!-- PEDIDO 1 -->
            <div class="card-pedido">
                <div class="pedido-info">
                    <div class="pedido-cabecalho">
                        <h2>Pedido 1</h2>
                        <span>Realizado em: 10/11/2026 às 19:30.</span>
                    </div>

                    <ul class="pedido-itens">
                        <li>Hot Roll (1 un.)</li>
                        <li>Temaki (1 un.)</li>
                    </ul>
                </div>

                <div class="pedido-lateral">
                    <div class="pedido-valor">
                        <span>Valor :</span>
                        <strong>R$ 34,90</strong>
                    </div>

                    <span class="badge-status preparando">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                        Preparando
                    </span>
                </div>
            </div>

            <!-- PEDIDO 2 -->
            <div class="card-pedido">
                <div class="pedido-info">
                    <div class="pedido-cabecalho">
                        <h2>Pedido 2</h2>
                        <span>Realizado em: 10/11/2026 às 19:30.</span>
                    </div>

                    <ul class="pedido-itens">
                        <li>Sashimi de Salmão (1 un.)</li>
                    </ul>
                </div>

                <div class="pedido-lateral">
                    <div class="pedido-valor">
                        <span>Valor :</span>
                        <strong>R$ 39,90</strong>
                    </div>

                    <span class="badge-status cancelado">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8">
                            <path d="M18 6L6 18M6 6l12 12" />
                        </svg>
                        Cancelado
                    </span>
                </div>
            </div>

            <!-- PEDIDO 3 -->
            <div class="card-pedido">
                <div class="pedido-info">
                    <div class="pedido-cabecalho">
                        <h2>Pedido 3</h2>
                        <span>Realizado em: 10/11/2026 às 19:30.</span>
                    </div>

                    <ul class="pedido-itens">
                        <li>Ramune Hata Morango (1 un.)</li>
                    </ul>
                </div>

                <div class="pedido-lateral">
                    <div class="pedido-valor">
                        <span>Valor :</span>
                        <strong>R$ 20,00</strong>
                    </div>

                    <span class="badge-status entregue">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>
                        Entregue
                    </span>
                </div>
            </div>

        </div>
    </main>

    <?php include "./view/footer.php" ?>
</body>

</html>