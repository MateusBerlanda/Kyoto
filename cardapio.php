<?php
require_once "data/conexao.php";
require_once "data/auth-mesa.php";

// 1. Busca as categorias ativas para montar os botões de filtro
$sqlCategorias = "SELECT id_categoria, nome FROM categorias WHERE status = 'ativo' ORDER BY id_categoria ASC";
$resCategorias = $conn->query($sqlCategorias);
$categorias = $resCategorias ? $resCategorias->fetch_all(MYSQLI_ASSOC) : [];

// 2. Busca os produtos ativos trazendo o nome da categoria via JOIN
$sql = "SELECT p.*, c.nome AS categoria_nome 
        FROM produtos p 
        LEFT JOIN categorias c ON p.id_categoria = c.id_categoria 
        WHERE p.status = 'ativo'
        ORDER BY p.id_produto DESC";
$resultado = $conn->query($sql);

if (!$resultado) {
    die("Erro na consulta: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio · Kyoto</title>
    <link rel="stylesheet" href="css/cardapio.css">
    <link rel="stylesheet" href="css/header-cliente.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bangers&family=Bebas+Neue&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Luckiest+Guy&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
</head>

<body>
    <?php include "./view/header-cliente.php" ?>

    <main class="container-cardapio">
        <div class="titulo-cardapio">
            <h2>Bem-vindo ao Kyoto!</h2>
            <p>Escolha seus pratos favoritos e faça seu pedido direto da mesa.</p>
        </div>
        <section class="filtros-cardapio">
            <div class="busca-box">
                <input type="text" id="campo-busca" placeholder="Buscar prato">
                <svg class="lupa" aria-hidden="true" role="img" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 512 512">
                    <path fill="currentColor"
                        d="M508.5 481.6l-129-129c-2.3-2.3-5.3-3.5-8.5-3.5h-10.3C395 312 416 262.5 416 208 416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c54.5 0 104-21 141.1-55.2V371c0 3.2 1.3 6.2 3.5 8.5l129 129c4.7 4.7 12.3 4.7 17 0l9.9-9.9c4.7-4.7 4.7-12.3 0-17zM208 384c-97.3 0-176-78.7-176-176S110.7 32 208 32s176 78.7 176 176-78.7 176-176 176z">
                    </path>
                </svg>
            </div>

            <div class="categorias-pills" id="filtro-categorias">
                <button type="button" class="pill active" data-categoria="todos">Todos</button>
                <?php foreach ($categorias as $cat): ?>
                    <button type="button" class="pill" data-categoria="<?= (int) $cat['id_categoria'] ?>">
                        <?= htmlspecialchars($cat['nome']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </section>

        <p id="sem-resultados" style="display: none; text-align: center; padding: 40px; color: #666;">
            Nenhum prato encontrado com esses filtros.
        </p>

        <!-- Produtos -->
        <div class="produtos">
            <?php if ($resultado->num_rows > 0): ?>
                <?php while ($produto = $resultado->fetch_assoc()): ?>
                    <?php
                    $idProduto = (int) $produto['id_produto'];
                    $imgSrc = $produto['imagem'] ?? '';
                    if ($imgSrc !== '' && !str_starts_with($imgSrc, 'img-produtos/')) {
                        $imgSrc = 'img-produtos/' . ltrim($imgSrc, '/');
                    }
                    ?>

                    <div class="produto-card" data-categoria="<?= (int) ($produto['id_categoria'] ?? 0) ?>">
                        <div class="produto-imagem">
                            <?php if (!empty($produto['quantidade'])): ?>
                                <?php
                                $qtd = (int) $produto['quantidade'];
                                $un = $produto['unidade'] ?? 'pecas';

                                $textoMedida = match ($un) {
                                    'pecas' => $qtd . ($qtd === 1 ? ' peça' : ' peças'),
                                    'unidade' => $qtd . ($qtd === 1 ? ' unidade' : ' unidades'),
                                    'porcao' => $qtd . ($qtd === 1 ? ' porção' : ' porções'),
                                    'ml' => $qtd . ' ml',
                                    'g' => $qtd . ' g',
                                    default => $qtd . ' ' . htmlspecialchars($un),
                                };
                                ?>
                                <span class="quantidade">
                                    <img src="img/layers.svg" alt="Ícone quantidade" class="layers">
                                    <span><?= $textoMedida ?></span>
                                </span>
                            <?php endif; ?>

                            <a href="produto.php?id=<?= $idProduto ?>">
                                <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($produto['nome']) ?>"
                                    class="imagem-produto">
                            </a>
                        </div>

                        <div class="produto-info">
                            <div class="produto-texto">
                                <h2>
                                    <a href="produto.php?id=<?= $idProduto ?>" style="text-decoration: none; color: inherit;">
                                        <?= htmlspecialchars($produto['nome']) ?>
                                    </a>
                                </h2>
                                <p><?= htmlspecialchars($produto['descricao']) ?></p>
                            </div>

                            <div class="produto-acoes">
                                <strong>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></strong>
                                <button type="button" onclick="window.location.href='produto.php?id=<?= $idProduto ?>'">
                                    Adicionar ao pedido
                                </button>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php include "./view/footer.php" ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const campoBusca = document.getElementById('campo-busca');
            const botoesCategoria = document.querySelectorAll('#filtro-categorias .pill');
            const cardsProdutos = document.querySelectorAll('.produto-card');
            const msgSemResultados = document.getElementById('sem-resultados');

            let categoriaAtiva = 'todos';

            function normalizarTexto(texto) {
                return texto
                    .toLowerCase()
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .trim();
            }

            function filtrarProdutos() {
                const termoBusca = normalizarTexto(campoBusca.value);
                let visiveis = 0;

                cardsProdutos.forEach(card => {
                    const categoriaCard = card.getAttribute('data-categoria');
                    const nomePrato = normalizarTexto(card.querySelector('h2')?.textContent || '');
                    const descricaoPrato = normalizarTexto(card.querySelector('p')?.textContent || '');

                    const bateCategoria = (categoriaAtiva === 'todos') || (categoriaCard === categoriaAtiva);
                    const bateTexto = nomePrato.includes(termoBusca) || descricaoPrato.includes(termoBusca);

                    if (bateCategoria && bateTexto) {
                        card.style.display = '';
                        visiveis++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                msgSemResultados.style.display = (visiveis === 0) ? 'block' : 'none';
            }

            campoBusca.addEventListener('input', filtrarProdutos);

            botoesCategoria.forEach(botao => {
                botao.addEventListener('click', () => {
                    botoesCategoria.forEach(b => b.classList.remove('active'));
                    botao.classList.add('active');

                    categoriaAtiva = botao.getAttribute('data-categoria');
                    filtrarProdutos();
                });
            });
        });
    </script>
</body>

</html>