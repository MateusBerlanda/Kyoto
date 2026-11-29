DROP DATABASE IF EXISTS Kyoto;
CREATE DATABASE Kyoto;
USE Kyoto;

-- ==========================================================
-- 1. FUNCIONÁRIOS (cadastro.html / login.html)
-- ==========================================================
CREATE TABLE funcionarios (
    id_funcionario INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    setor ENUM('Mesa', 'cozinha', 'administracao') NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    ativo TINYINT(1) DEFAULT 1,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==========================================================
-- 2. MESAS (mesas.html)
-- ==========================================================
CREATE TABLE mesas (
    id_mesa INT AUTO_INCREMENT PRIMARY KEY,
    nome_mesa VARCHAR(50) NOT NULL UNIQUE,
    status_mesa ENUM('ativa', 'inativa') DEFAULT 'ativa'
);

-- ==========================================================
-- 3. CATEGORIAS (categorias.html)
-- ==========================================================
CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(60) NOT NULL UNIQUE,
    status ENUM('ativo', 'inativo') DEFAULT 'ativo'
);

-- ==========================================================
-- 4. PRODUTOS (cardapio.html / produto.html / painel-admin.html)
-- ==========================================================
CREATE TABLE produtos (
    id_produto INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria INT NOT NULL,
    nome VARCHAR(120) NOT NULL,
    ingredientes TEXT,
    descricao TEXT,
    pecas INT DEFAULT 1,
    serve_min INT NULL,
    serve_max INT NULL,
    preco DECIMAL(10, 2) NOT NULL,
    imagem VARCHAR(255) NULL,
    status ENUM('ativo', 'bloqueado') DEFAULT 'ativo',
    FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria)
);

-- ==========================================================
-- 5. GRUPOS DE OPÇÕES E OPÇÕES (Ex: Sabor do Temaki, Caldo do Lámen)
-- ==========================================================
CREATE TABLE grupos_opcoes (
    id_grupo INT AUTO_INCREMENT PRIMARY KEY,
    id_produto INT NOT NULL,
    titulo VARCHAR(80) NOT NULL, -- Ex: 'Sabor', 'Recheio', 'Caldo', 'Peixe'
    obrigatorio TINYINT(1) DEFAULT 1,
    FOREIGN KEY (id_produto) REFERENCES produtos(id_produto) ON DELETE CASCADE
);

CREATE TABLE opcoes (
    id_opcao INT AUTO_INCREMENT PRIMARY KEY,
    id_grupo INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    acrescimo DECIMAL(10, 2) DEFAULT 0.00,
    disponivel TINYINT(1) DEFAULT 1,
    FOREIGN KEY (id_grupo) REFERENCES grupos_opcoes(id_grupo) ON DELETE CASCADE
);

-- ==========================================================
-- 6. PEDIDOS E ITENS DO PEDIDO (carrinho / pedido / cozinha / vendas)
-- ==========================================================
CREATE TABLE pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_mesa INT NOT NULL,
    status ENUM('aguardando', 'preparando', 'concluido', 'recusado') DEFAULT 'aguardando',
    valor_total DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_mesa) REFERENCES mesas(id_mesa)
);

CREATE TABLE pedido_itens (
    id_item INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT NOT NULL,
    id_produto INT NOT NULL,
    id_opcao INT NULL,
    nome_opcao_snapshot VARCHAR(100) NULL, -- Guarda o nome da opção mesmo se editada depois
    quantidade INT NOT NULL DEFAULT 1,
    preco_unitario DECIMAL(10, 2) NOT NULL,  -- preco_base + acrescimo no momento do pedido
    acompanhamentos VARCHAR(255) NULL,      -- Ex: 'Molho shoyu, Hashi (palitos)'
    observacao TEXT NULL,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido) ON DELETE CASCADE,
    FOREIGN KEY (id_produto) REFERENCES produtos(id_produto),
    FOREIGN KEY (id_opcao) REFERENCES opcoes(id_opcao) ON DELETE SET NULL
);

-- ==========================================================
-- INSERÇÃO DOS DADOS INICIAIS DA KYOTO
-- ==========================================================

-- Funcionário Admin padrão (senha: 123456)
INSERT INTO funcionarios (nome, setor, email, senha) VALUES
('Administrador Kyoto', 'administracao', 'admin@kyoto.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Cozinha Principal', 'cozinha', 'cozinha@kyoto.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Mesas iniciais
INSERT INTO mesas (nome_mesa, status_mesa) VALUES
('Mesa 01', 'ativa'),
('Mesa 02', 'ativa'),
('Mesa 03', 'ativa'),
('Mesa 04', 'ativa'),
('Mesa 05', 'ativa');

-- 8 Categorias da planilha Cardápio_Kyoto_2
INSERT INTO categorias (id_categoria, nome, status) VALUES
(1, 'Combinados', 'ativo'),
(2, 'Temakis', 'ativo'),
(3, 'Rolls', 'ativo'),
(4, 'Pratos quentes', 'ativo'),
(5, 'Poke e bowls', 'ativo'),
(6, 'Entradas e porções', 'ativo'),
(7, 'Sobremesas', 'ativo'),
(8, 'Bebidas', 'ativo');

-- Produtos completos (Temakis unificados no id_produto = 7)
INSERT INTO produtos (id_produto, id_categoria, nome, ingredientes, descricao, pecas, serve_min, serve_max, preco_base, imagem) VALUES
-- Combinados (cat 1)
(1, 1, 'Combinado 10 peças', 'Arroz de sushi, alga nori, salmão, atum, kani, cream cheese, pepino', 'Seleção de 10 peças variadas com salmão, atum e kani, ideal para uma pessoa.', 10, 1, 1, 37.90, NULL),
(2, 1, 'Combinado 20 peças', 'Arroz de sushi, alga nori, salmão, atum, kani, camarão, cream cheese, pepino', '20 peças variadas com salmão, atum, kani e camarão, ideais para duas pessoas.', 20, 2, 2, 67.90, NULL),
(3, 1, 'Combinado 30 peças', 'Arroz de sushi, alga nori, salmão, atum, kani, camarão, cream cheese, pepino, gergelim', '30 peças variadas com salmão, atum, kani e camarão, polvilhadas com gergelim, para dividir entre três pessoas.', 30, 3, 3, 94.90, NULL),
(4, 1, 'Combinado vegetariano 10 peças', 'Arroz de sushi, alga nori, pepino, cenoura, manga, cream cheese, shimeji', '10 peças sem peixe, com pepino, cenoura, manga, cream cheese e shimeji, para quem prefere uma opção vegetariana.', 10, 1, 1, 31.90, NULL),
(5, 1, 'Barca 50 peças', 'Arroz de sushi, alga nori, salmão, atum, kani, camarão, cream cheese, pepino, cebolinha, gergelim', 'Barca com 50 peças variadas de salmão, atum, kani e camarão, perfeita para compartilhar entre 4 ou 5 pessoas.', 50, 4, 5, 139.90, NULL),
(6, 1, 'Barca 100 peças', 'Arroz de sushi, alga nori, salmão, atum, kani, camarão, cream cheese, pepino, cebolinha, gergelim, tobiko', 'Nossa maior barca, com 100 peças variadas, tobiko e muito sabor, ideal para grupos de 8 a 10 pessoas.', 100, 8, 10, 219.90, NULL),

-- Temakis UNIFICADO (cat 2)
(7, 2, 'Temaki', 'Alga nori, arroz de sushi, cream cheese e recheio à sua escolha', 'Cone de alga nori crocante recheado com arroz de sushi e sabor à escolha.', 1, 1, 1, 27.90, 'img-produtos/temaki.png'),

-- Rolls (cat 3)
(8, 3, 'Hot Roll', 'Arroz de sushi, alga nori, salmão, cream cheese, panko, molho tarê', 'Roll de salmão com cream cheese, empanado em panko e frito, servido com molho tarê.', 8, 1, 2, 29.90, 'img-produtos/hot-roll.png'),
(9, 3, 'Califórnia Roll', 'Arroz de sushi, alga nori, kani, pepino, manga, gergelim', 'Roll clássico de kani, pepino e manga, com gergelim por fora.', 8, 1, 2, 27.90, 'img-produtos/California Roll.png'),
(10, 3, 'Uramaki Filadélfia', 'Arroz de sushi, alga nori, salmão, cream cheese, gergelim', 'Roll de salmão com cream cheese envolto em gergelim: o clássico Filadélfia.', 8, 1, 2, 29.90, 'img-produtos/uramaki.png'),
(11, 3, 'Ebi Furai Roll', 'Arroz de sushi, alga nori, camarão empanado, cream cheese, molho tarê', 'Roll com camarão empanado e frito, cream cheese e molho tarê.', 8, 1, 2, 33.90, NULL),
(12, 3, 'Hossomaki', 'Arroz de sushi, alga nori', 'Roll fino e tradicional de alga nori e arroz de sushi, com recheio à escolha: salmão, atum, pepino ou kani.', 8, 1, 2, 21.90, 'img-produtos/hossomaki.jpg'),

-- Pratos quentes (cat 4)
(13, 4, 'Yakisoba', 'Macarrão, repolho, cenoura, cebola, brócolis, molho shoyu', 'Macarrão salteado com repolho, cenoura, cebola e brócolis no molho shoyu, com recheio à escolha: frango, carne, legumes ou misto.', 1, 1, 1, 37.90, 'img-produtos/yakisoba.jpg'),
(14, 4, 'Frango teriyaki com arroz', 'Frango grelhado, molho teriyaki, arroz japonês, gergelim, cebolinha', 'Frango grelhado com molho teriyaki, acompanhado de arroz japonês, gergelim e cebolinha.', 1, 1, 1, 35.90, 'img-produtos/frango-teriaki.jpg'),
(15, 4, 'Lámen', 'Macarrão de lámen, porco, ovo, cebolinha, alga nori', 'Macarrão de lámen em caldo à escolha (shoyu ou missô), com porco, ovo, cebolinha e alga nori.', 1, 1, 1, 45.90, 'img-produtos/lamen.jpg'),

-- Poke e bowls (cat 5)
(16, 5, 'Poke de peixe', 'Arroz de sushi, pepino, manga, edamame, alga, molho shoyu, gergelim', 'Tigela de arroz de sushi com peixe à escolha (salmão ou atum), pepino, manga e edamame, com molho shoyu e gergelim.', 1, 1, 1, 41.90, 'img-produtos/poke-salmao.jpg'),
(17, 5, 'Poke vegetariano', 'Arroz de sushi, tofu, pepino, manga, cenoura, edamame, abacate, molho shoyu, gergelim', 'Tigela de arroz de sushi com tofu, pepino, manga, cenoura, edamame e abacate, com molho shoyu e gergelim.', 1, 1, 1, 37.90, 'img-produtos/poke-veg.jpg'),
(18, 5, 'Poke de camarão', 'Arroz de sushi, camarão, pepino, manga, edamame, abacate, molho shoyu, gergelim', 'Tigela de arroz de sushi com camarão, pepino, manga, edamame e abacate, com molho shoyu e gergelim.', 1, 1, 1, 44.90, 'img-produtos/poke-camarao.jpg'),

-- Entradas e porções (cat 6)
(19, 6, 'Niguiri (unidade)', 'Arroz de sushi, wasabi', 'Bolinho de arroz de sushi com uma fatia de salmão ou atum por cima e um toque de wasabi. Vendido por unidade.', 1, NULL, NULL, 7.90, 'img-produtos/niguiri.jpg'),
(20, 6, 'Sashimi (5 fatias)', 'Gengibre em conserva, wasabi', 'Fatias de peixe cru, salmão ou atum, servidas com gengibre em conserva e wasabi.', 5, 1, 1, 23.90, 'img-produtos/sashimi.png'),
(21, 6, 'Sashimi (10 fatias)', 'Gengibre em conserva, wasabi', 'Fatias de peixe cru, salmão ou atum, servidas com gengibre em conserva e wasabi. Porção maior para dividir.', 10, 2, 2, 44.90, 'img-produtos/sashimi.png'),
(22, 6, 'Gunkan (unidade)', 'Arroz de sushi, alga nori', 'Bolinho de arroz envolto em alga nori e coberto com salmão com cream cheese ou tobiko, à sua escolha. Vendido por unidade.', 1, NULL, NULL, 8.90, 'img-produtos/gunkan.jpg'),
(23, 6, 'Joe (salmão com cream cheese flambado)', 'Arroz de sushi, alga nori, salmão maçaricado, cream cheese, molho tarê', 'Salmão flambado com cream cheese sobre arroz de sushi e alga nori, finalizado com molho tarê.', 8, 1, 2, 27.90, NULL),
(24, 6, 'Onigiri de salmão', 'Arroz japonês, salmão, alga nori, gergelim', 'Bolinho de arroz japonês recheado com salmão, envolto em alga nori e gergelim.', 1, 1, 1, 14.90, 'img-produtos/onigiri.png'),
(25, 6, 'Guioza', 'Massa de guioza, repolho, cebolinha, molho shoyu', 'Pastelzinho japonês recheado com repolho e cebolinha, com recheio à escolha: carne suína ou frango, servido com molho shoyu.', 5, 2, 2, 21.90, 'img-produtos/guioza.jpg'),
(26, 6, 'Harumaki', 'Massa de rolinho, repolho, cenoura, legumes, molho agridoce', 'Rolinho primavera japonês crocante, recheado com repolho, cenoura e legumes, com molho agridoce.', 2, 1, 2, 14.90, 'img-produtos/harumaki-queijo.jpg'),
(27, 6, 'Karaage (frango frito)', 'Frango empanado e frito, shoyu, gengibre, maionese japonesa', 'Frango empanado e frito ao estilo japonês, temperado com shoyu e gengibre, servido com maionese japonesa.', 8, 2, 2, 27.90, 'img-produtos/karaage.jpg'),
(28, 6, 'Tempurá de camarão', 'Camarão, massa de tempurá, molho shoyu', 'Camarões empanados na massa de tempurá, crocantes por fora, servidos com molho shoyu.', 5, 2, 2, 35.90, 'img-produtos/tempura.jpg'),
(29, 6, 'Tempurá de legumes', 'Abobrinha, cenoura, batata-doce, berinjela, massa de tempurá, molho shoyu', 'Abobrinha, cenoura, batata-doce e berinjela empanadas na massa de tempurá, servidas com molho shoyu.', 8, 2, 2, 25.90, NULL),
(30, 6, 'Ceviche', 'Limão, cebola roxa, coentro, pimenta', 'Prato fresco de peixe, branco ou salmão, marinado no limão com cebola roxa, coentro e pimenta.', 1, 2, 2, 37.90, 'img-produtos/ceviche.jpg'),
(31, 6, 'Sunomono', 'Pepino, kani, vinagre de arroz, gergelim', 'Salada japonesa refrescante de pepino com kani, temperada com vinagre de arroz e gergelim.', 1, 1, 2, 18.90, 'img-produtos/sunomono.jpg'),

-- Sobremesas (cat 7)
(32, 7, 'Mochi', 'Massa de arroz glutinoso', 'Doce japonês de massa macia de arroz glutinoso, com recheio à escolha: sorvete, morango ou chá verde.', 1, 1, 1, 12.90, 'img-produtos/mochi.jpg'),
(33, 7, 'Banana roll', 'Banana, arroz de sushi, alga nori, açúcar, canela, calda de chocolate', 'Sobremesa em formato de roll com banana, arroz de sushi e alga nori, com açúcar, canela e calda de chocolate.', 8, 2, 2, 21.90, 'img-produtos/banana-roll.jpg'),
(34, 7, 'Morango roll', 'Morango, arroz de sushi, alga nori, cream cheese, calda de chocolate', 'Roll doce de morango com cream cheese, arroz de sushi e alga nori, finalizado com calda de chocolate.', 8, 2, 2, 24.90, 'img-produtos/morango-roll.jpg'),
(35, 7, 'Sorvete de chá verde', 'Leite, creme de leite, chá verde matcha, açúcar', 'Sorvete cremoso de chá verde matcha, de sabor suave e levemente amargo.', 1, 1, 1, 14.90, NULL),
(36, 7, 'Petit gâteau (com sorvete)', 'Chocolate, manteiga, ovos, açúcar, farinha, sorvete', 'Bolinho quente de chocolate com interior cremoso, servido com sorvete.', 1, 1, 2, 26.90, 'img-produtos/petit-gateu.png'),

-- Bebidas (cat 8)
(37, 8, 'Refrigerante lata', 'Refrigerante', 'Refrigerante em lata para acompanhar a refeição.', 1, 1, 1, 7.90, NULL),
(38, 8, 'Ramune', 'Refrigerante japonês', 'Refrigerante japonês tradicional gaseificado com a clássica bolinha de vidro na tampa (200ml).', 1, 1, 1, 19.90, 'img-produtos/ramune.png'),
(39, 8, 'Chá verde gelado', 'Chá verde, água, açúcar', 'Chá verde gelado e adoçado, refrescante para acompanhar a refeição.', 1, 1, 1, 9.90, 'img-produtos/cha-verde.jpg'),
(40, 8, 'Suco natural', 'Fruta da estação, água', 'Suco natural feito com a fruta da estação.', 1, 1, 1, 11.90, NULL),
(41, 8, 'Água mineral', 'Água mineral', 'Água mineral, com ou sem gás.', 1, 1, 1, 3.90, NULL),
(42, 8, 'Saquê (dose)', 'Saquê (bebida de arroz fermentado)', 'Dose de saquê, a tradicional bebida japonesa de arroz fermentado.', 1, 1, 1, 23.90, NULL),
(43, 8, 'Cerveja', 'Cerveja', 'Cerveja nas marcas Skol, Brahma, Budweiser ou Heineken.', 1, 1, 1, 9.90, 'img-produtos/heineken.jpg');

-- ==========================================================
-- GRUPOS DE ESCOLHA E OPÇÕES (Temaki + Aba Opções da planilha)
-- ==========================================================
INSERT INTO grupos_opcoes (id_grupo, id_produto, titulo, obrigatorio) VALUES
(1,  7,  'Sabor', 1),     -- Temaki (unificado)
(2,  12, 'Sabor', 1),     -- Hossomaki
(3,  13, 'Recheio', 1),   -- Yakisoba
(4,  15, 'Caldo', 1),     -- Lámen
(5,  16, 'Peixe', 1),     -- Poke de peixe
(6,  19, 'Peixe', 1),     -- Niguiri (unidade)
(7,  20, 'Peixe', 1),     -- Sashimi (5 fatias)
(8,  21, 'Peixe', 1),     -- Sashimi (10 fatias)
(9,  22, 'Cobertura', 1), -- Gunkan (unidade)
(10, 25, 'Recheio', 1),   -- Guioza
(11, 30, 'Peixe', 1),     -- Ceviche
(12, 32, 'Sabor', 1),     -- Mochi
(13, 41, 'Tipo', 1),      -- Água mineral
(14, 43, 'Marca', 1);     -- Cerveja

INSERT INTO opcoes (id_grupo, nome, acrescimo) VALUES
-- 1. Temaki (Sabor)
(1, 'Salmão com cream cheese', 0.00),
(1, 'Salmão grelhado', 4.00),
(1, 'Temaki Hot (empanado e frito)', 6.00),

-- 2. Hossomaki (Sabor)
(2, 'Salmão', 0.00),
(2, 'Atum', 0.00),
(2, 'Pepino', 0.00),
(2, 'Kani', 0.00),

-- 3. Yakisoba (Recheio)
(3, 'Frango', 0.00),
(3, 'Carne', 0.00),
(3, 'Legumes', 0.00),
(3, 'Misto', 0.00),

-- 4. Lámen (Caldo)
(4, 'Shoyu', 0.00),
(4, 'Missô', 0.00),

-- 5. Poke de peixe (Peixe)
(5, 'Salmão', 0.00),
(5, 'Atum', 0.00),

-- 6. Niguiri (Peixe)
(6, 'Salmão', 0.00),
(6, 'Atum', 0.00),

-- 7. Sashimi 5 fatias (Peixe)
(7, 'Salmão', 0.00),
(7, 'Atum', 0.00),

-- 8. Sashimi 10 fatias (Peixe)
(8, 'Salmão', 0.00),
(8, 'Atum', 0.00),

-- 9. Gunkan (Cobertura)
(9, 'Salmão com cream cheese', 0.00),
(9, 'Tobiko', 0.00),

-- 10. Guioza (Recheio)
(10, 'Carne suína', 0.00),
(10, 'Frango', 0.00),

-- 11. Ceviche (Peixe)
(11, 'Peixe branco', 0.00),
(11, 'Salmão', 0.00),

-- 12. Mochi (Sabor)
(12, 'Sorvete', 0.00),
(12, 'Morango', 0.00),
(12, 'Chá verde', 0.00),

-- 13. Água mineral (Tipo)
(13, 'Com gás', 0.00),
(13, 'Sem gás', 0.00),

-- 14. Cerveja (Marca)
(14, 'Skol', 0.00),
(14, 'Brahma', 0.00),
(14, 'Budweiser', 0.00),
(14, 'Heineken', 0.00);