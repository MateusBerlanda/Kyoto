<?php
require_once "data/conexao.php";
require_once "data/auth-mesa.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$produtoSelecionado = null;

if ($id > 0) {
    $stmt =$conn->prepare("SELECT p.*, c.nome AS categoria_nome 
                            FROM produtos p 
                            LEFT JOIN categorias c ON p.id_categoria = c.id_categoria 
                            WHERE p.id_produto = ? AND p.status = 'ativo'");
    $stmt->bind_param("i", $id);
    $stmt->execute();$res = $stmt->get_result();$produtoSelecionado = $res->fetch_assoc();$stmt->close();
}

$gruposOpcoes = [];
if ($produtoSelecionado) {
    $stmtGrupo =$conn->prepare("SELECT id_grupo, titulo FROM grupos_opcoes WHERE id_produto = ?");
    $stmtGrupo->bind_param("i", $id);$stmtGrupo->execute();
    $resGrupos =$stmtGrupo->get_result();

    while ($grupo =$resGrupos->fetch_assoc()) {
        $stmtOp =$conn->prepare("SELECT nome, acrescimo, id_opcao FROM opcoes WHERE id_grupo = ? AND disponivel = 1");
        $stmtOp->bind_param("i", $grupo['id_grupo']);
        $stmtOp->execute();$resOp = $stmtOp->get_result();$grupo['opcoes'] = $resOp->fetch_all(MYSQLI_ASSOC);$stmtOp->close();

        if (!empty($grupo['opcoes'])) {
            $gruposOpcoes[] =$grupo;
        }
    }
    $stmtGrupo->close();
}

$imgSrc = 'https://placehold.co/400x400';
if ($produtoSelecionado && !empty($produtoSelecionado['imagem'])) {
    $caminho = ltrim(trim($produtoSelecionado['imagem']), './');
    if (str_starts_with($caminho, 'http://') || str_starts_with($caminho, 'https://')) {
        $imgSrc =$caminho;
    } elseif (str_starts_with($caminho, 'img-produtos/') || str_starts_with($caminho, 'img/')) {
        $imgSrc =$caminho;
    } else {
        $imgSrc = 'img-produtos/' .$caminho;
    }
}

$ehBebida = false;
if ($produtoSelecionado) {
    $catNome = strtolower($produtoSelecionado['categoria_nome'] ?? '');
    $unidade =$produtoSelecionado['unidade'] ?? '';
    if (str_contains($catNome, 'bebida') || $unidade === 'ml') {$ehBebida = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $produtoSelecionado ? htmlspecialchars($produtoSelecionado['nome']) : "Produto não encontrado" ?> · Kyoto
    </title>
    <link rel="stylesheet" href="css/produto.css">
    <link rel="stylesheet" href="css/header-cliente.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="icon" type="image/png" href="img/logo-reduzida.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bangers&family=Bebas+Neue&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Luckiest+Guy&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap"
        rel="stylesheet">
</head>

<body>
    <?php include "./view/header-cliente.php" ?>

    <main class="produto-container">
        <a href="cardapio.php" class="voltar">
            <svg viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M7 1 3 5l4 4" />
            </svg> Voltar ao cardápio
        </a>

        <?php if ($produtoSelecionado): ?>
            <?php
            $precoUnitario = (float)$produtoSelecionado['preco'];
            $precoFormatado = number_format($precoUnitario, 2, ',', '.');

            // 1. Formata Quantidade / Volume (usa 'quantidade' ou fallback para 'pecas')
            $textoMedida = '';$qtdRaw = $produtoSelecionado['quantidade'] ?? $produtoSelecionado['pecas'] ?? null;
            if (!empty($qtdRaw)) {
                $qtd = (int)$qtdRaw;
                $un =$produtoSelecionado['unidade'] ?? 'pecas';
                $textoMedida = match ($un) {
                    'pecas' => $qtd . ($qtd === 1 ? ' peça' : ' peças'),
                    'unidade' => $qtd . ($qtd === 1 ? ' unidade' : ' unidades'),
                    'porcao' => $qtd . ($qtd === 1 ? ' porção' : ' porções'),
                    'ml' => $qtd . ' ml',
                    'g' => $qtd . ' g',
                    default => $qtd . ' ' . htmlspecialchars($un),
                };
            }

            // 2. Formata Serve (serve_min e serve_max)
            $serveMin = !empty($produtoSelecionado['serve_min']) ? (int)$produtoSelecionado['serve_min'] : 0;
            $serveMax = !empty($produtoSelecionado['serve_max']) ? (int)$produtoSelecionado['serve_max'] : 0;
            $textoServe = '';

            if ($serveMin > 0 &&$serveMax > $serveMin) {$textoServe = "{$serveMin} a {$serveMax} pessoas";
            } elseif ($serveMin > 0) {$textoServe = $serveMin === 1 ? '1 pessoa' : "{$serveMin} pessoas";
            } elseif ($serveMax > 0) {$textoServe = $serveMax === 1 ? '1 pessoa' : "{$serveMax} pessoas";
            }
            ?>

            <form action="carrinho.php" method="POST">
                <input type="hidden" name="acao_carrinho" value="adicionar">
                <input type="hidden" name="id_produto" value="<?= (int) $produtoSelecionado['id_produto'] ?>">
                <input type="hidden" name="quantidade" id="input-quantidade" value="1">

                <section class="produto">
                    <div class="produto-esquerda">
                        <img src="<?= htmlspecialchars($imgSrc) ?>"
                            onerror="this.onerror=null; this.src='https://placehold.co/400x400';"
                            alt="<?= htmlspecialchars($produtoSelecionado['nome']) ?>">

                        <div class="quantidade">
                            <button type="submit" class="adicionar">
                                <span>Adicionar pedido</span>
                                <span class="valor" id="preco-total">R$<?=$precoFormatado ?>
                                </span>
                            </button>

                            <button type="button" id="btn-menos">-</button>
                            <span id="valor">1</span>
                            <button type="button" id="btn-mais">+</button>
                        </div>
                    </div>

                    <div class="produto-direita">
                        <h1><?= htmlspecialchars($produtoSelecionado['nome']) ?></h1>
                        <h2>R$<?=$precoFormatado ?></h2>

                        <?php if (!empty($produtoSelecionado['ingredientes'])): ?>
                            <p>
                                <span>Ingredientes:</span>
                                <?= htmlspecialchars($produtoSelecionado['ingredientes']) ?>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($produtoSelecionado['descricao'])): ?>
                            <p>
                                <span>Descrição:</span>
                                <?= htmlspecialchars($produtoSelecionado['descricao']) ?>
                            </p>
                        <?php endif; ?>

                        <?php if ($textoMedida !== ''): ?>
                            <p>
                                <span><?= $ehBebida ? 'Volume:' : 'Quantidade:' ?></span> <?= $textoMedida ?>
                            </p>
                        <?php endif; ?>

                        <?php if ($textoServe !== ''): ?>
                            <p>
                                <span>Serve:</span> <?= $textoServe ?>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($gruposOpcoes)): ?>
                            <?php foreach ($gruposOpcoes as$grupo): ?>
                                <h3><?= htmlspecialchars($grupo['titulo']) ?></h3>
                                <div class="acompanhamentos">
                                    <?php foreach ($grupo['opcoes'] as $idx =>$opcao): ?>
                                        <?php $acrescimo = (float)$opcao['acrescimo']; ?>
                                        <label>
                                            <input type="radio" name="id_opcao"
                                                value="<?= htmlspecialchars($opcao['id_opcao']) ?>" data-acrescimo="<?= $acrescimo ?>"
                                                <?= $idx === 0 ? 'checked' : '' ?>>
                                            <?= htmlspecialchars($opcao['nome']) ?>
                                            <?php if ($acrescimo > 0): ?>
                                                (+ R$<?= number_format($acrescimo, 2, ',', '.') ?>)
                                            <?php endif; ?>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <?php if (!$ehBebida): ?>
                            <h3>Acompanhamentos</h3>
                            <div class="acompanhamentos">
                                <label>
                                    <input type="checkbox" name="acompanhamentos[]" value="Molho shoyu" checked>
                                    Molho shoyu
                                </label>
                                <label>
                                    <input type="checkbox" name="acompanhamentos[]" value="Tarê">
                                    Tarê
                                </label>
                                <label>
                                    <input type="checkbox" name="acompanhamentos[]" value="Hashi (palitos)" checked>
                                    Hashi (palitos)
                                </label>
                                <label>
                                    <input type="checkbox" name="acompanhamentos[]" value="Wasabi">
                                    Wasabi
                                </label>
                            </div>
                        <?php endif; ?>

                        <textarea name="observacao"
                            placeholder="<?= $ehBebida ? 'Ex: Sem gelo, com limão...' : 'Digite sua observação' ?>"></textarea>
                    </div>
                </section>
            </form>
        <?php else: ?>
            <div style="text-align: center; padding: 60px 20px;">
                <h2>Produto não encontrado</h2>
                <p style="margin: 12px 0 24px;">O item que você tentou acessar não está disponível ou não existe.</p>
                <a href="cardapio.php" class="voltar" style="justify-content: center;">Voltar para o cardápio</a>
            </div>
        <?php endif; ?>
    </main>

    <?php include "./view/footer.php" ?>

    <script>
        const btnMenos = document.getElementById("btn-menos");
        const btnMais = document.getElementById("btn-mais");
        const valorEl = document.getElementById("valor");
        const precoTotalEl = document.getElementById("preco-total");
        const inputQuantidade = document.getElementById("input-quantidade");

        if (btnMenos && btnMais && valorEl) {
            let valor = 1;
            const valorMinimo = 1;
            const precoUnitario = <?= json_encode($precoUnitario ?? 0) ?>;

            function formatarBRL(num) {
                return num.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
            }

            function obterAcrescimoSelecionado() {
                let totalAcrescimo = 0;
                document.querySelectorAll('input[type="radio"][data-acrescimo]:checked').forEach((radio) => {
                    totalAcrescimo += parseFloat(radio.dataset.acrescimo) || 0;
                });
                return totalAcrescimo;
            }

            function atualizarTela() {
                valorEl.textContent = valor;
                if (inputQuantidade) {
                    inputQuantidade.value = valor;
                }
                btnMenos.disabled = valor <= valorMinimo;
                if (precoTotalEl) {
                    const precoComAcrescimo = precoUnitario + obterAcrescimoSelecionado();
                    precoTotalEl.textContent = formatarBRL(precoComAcrescimo * valor);
                }
            }

            document.querySelectorAll('input[type="radio"][data-acrescimo]').forEach((radio) => {
                radio.addEventListener("change", atualizarTela);
            });

            btnMais.addEventListener("click", () => {
                valor += 1;
                atualizarTela();
            });

            btnMenos.addEventListener("click", () => {
                if (valor > valorMinimo) {
                    valor -= 1;
                    atualizarTela();
                }
            });

            atualizarTela();
        }
    </script>
</body>

</html>