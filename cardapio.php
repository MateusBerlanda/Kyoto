<?php include "./data/produtos.php" ?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio · Kyoto</title>
    <link rel="stylesheet" href="../css/cardapio.css">
    <link rel="stylesheet" href="./css/header-cliente.css">
    <link rel="stylesheet" href="./css/footer.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bangers&family=Bebas+Neue&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Luckiest+Guy&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
</head>

<body>
    <?php include "./view/header-cliente.php" ?>

    <!-- <div class="produtos">
        <?php foreach ($produtos as $produto): ?>
            <div class="produto-card">
                <div class="produto-imagem">
                    <span class="quantidade">
                        <img src="img/layers.svg" alt="layers" class="layers">
                        <p>8 peças</p>
                    </span>
                    <img src="<?php echo $produto['imagem']; ?>" alt="<?php echo $produto['nome']; ?>"
                        class="imagem-produto">
                </div>
                <div class="produto-info">
                    <h2><?php echo $produto['nome']; ?></h2>
                    <p><?php echo $produto['descricao']; ?></p>
                    <div class="produto-acoes">
                        <strong>R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></strong>
                        <button>Adicionar ao Pedido</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div> -->

    <main class="container-cardapio">
        <section class="filtros-cardapio">
            <div class="busca-box">
                <input type="text" id="campo-busca"
                    placeholder="Buscar prato">
                <svg class="lupa" aria-hidden="true" role="img" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 512 512">
                    <path fill="currentColor"
                        d="M508.5 481.6l-129-129c-2.3-2.3-5.3-3.5-8.5-3.5h-10.3C395 312 416 262.5 416 208 416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c54.5 0 104-21 141.1-55.2V371c0 3.2 1.3 6.2 3.5 8.5l129 129c4.7 4.7 12.3 4.7 17 0l9.9-9.9c4.7-4.7 4.7-12.3 0-17zM208 384c-97.3 0-176-78.7-176-176S110.7 32 208 32s176 78.7 176 176-78.7 176-176 176z">
                    </path>
                </svg>
            </div>

            <div class="categorias-pills" id="filtro-categorias">
                <button type="button" class="pill active" data-categoria="todos">Todos</button>
                <button type="button" class="pill" data-categoria="rolls">Sushis & Rolls</button>
                <button type="button" class="pill" data-categoria="sashimis">Sashimis</button>
                <button type="button" class="pill" data-categoria="quentes">Pratos Quentes</button>
                <button type="button" class="pill" data-categoria="combinados">Combinados</button>
                <button type="button" class="pill" data-categoria="bebidas">Bebidas</button>
            </div>
        </section>

        <p id="sem-resultados" style="display: none; text-align: center; padding: 40px; color: #666;">
            Nenhum prato encontrado com esses filtros.
        </p>

        <div class="produtos">
            <div class="produto-card">
                <div class="produto-imagem">
                    <span class="quantidade">
                        <img src="img/layers.svg" alt="Ícone peças" class="layers">
                        <span>8 peças</span>
                    </span>
                    <img src="img-produtos/California Roll.png" alt="California Roll" class="imagem-produto">
                </div>

                <div class="produto-info">
                    <div class="produto-texto">
                        <h2>California Roll</h2>
                        <p>
                            O California Roll (Uramaki Califórnia) é um estilo
                            de sushi invertido que se tornou um dos pratos mais
                            populares da culinária fusion ocidental-asiática.
                        </p>
                    </div>

                    <div class="produto-acoes">
                        <strong>R$ 34,90</strong>
                        <button type="button">Adicionar ao pedido</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include "./view/footer.php" ?>
</body>

</html>