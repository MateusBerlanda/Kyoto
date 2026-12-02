DROP DATABASE IF EXISTS Kyoto;

CREATE DATABASE Kyoto;

USE Kyoto;

-- ==========================================================
-- 1. FUNCIONÁRIOS (cadastro.html / login.html)
-- ==========================================================
CREATE TABLE
    funcionarios (
        id_funcionario INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        setor ENUM ('cozinha', 'administracao', 'garcom') NOT NULL,
        email VARCHAR(120) NOT NULL UNIQUE,
        senha VARCHAR(255) NOT NULL,
        ativo TINYINT (1) DEFAULT 1,
        criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
    
    select * FROM funcionarios;

-- ==========================================================
-- 2. MESAS (mesas.html)
-- ==========================================================
CREATE TABLE mesas (
        id_mesa INT AUTO_INCREMENT PRIMARY KEY,
        nome_mesa VARCHAR(50) NOT NULL UNIQUE,
        senha_mesa VARCHAR(255) NULL,
        status_mesa ENUM ('ativa', 'inativa') DEFAULT 'ativa'
    );

ALTER TABLE mesas ADD COLUMN senha_mesa VARCHAR(255) NOT NULL AFTER nome_mesa;

-- ==========================================================
-- 3. CATEGORIAS (categorias.html)
-- ==========================================================
CREATE TABLE categorias (
        id_categoria INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(60) NOT NULL UNIQUE,
        status ENUM ('ativo', 'inativo') DEFAULT 'ativo'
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
        quantidade INT DEFAULT 1,
        unidade VARCHAR(20) DEFAULT 'pecas',
        serve_min INT NULL,
        serve_max INT NULL,
        preco DECIMAL(10, 2) NOT NULL,
        imagem VARCHAR(255) NULL,
        status ENUM ('ativo', 'bloqueado') DEFAULT 'ativo',
        FOREIGN KEY (id_categoria) REFERENCES categorias (id_categoria)
    );

-- ==========================================================
-- 5. GRUPOS DE OPÇÕES E OPÇÕES (Ex: Sabor do Temaki, Caldo do Lámen)
-- ==========================================================
CREATE TABLE grupos_opcoes (
        id_grupo INT AUTO_INCREMENT PRIMARY KEY,
        id_produto INT NOT NULL,
        titulo VARCHAR(80) NOT NULL, -- Ex: 'Sabor', 'Recheio', 'Caldo', 'Peixe'
        obrigatorio TINYINT (1) DEFAULT 1,
        FOREIGN KEY (id_produto) REFERENCES produtos (id_produto) ON DELETE CASCADE
    );

CREATE TABLE opcoes (
        id_opcao INT AUTO_INCREMENT PRIMARY KEY,
        id_grupo INT NOT NULL,
        nome VARCHAR(100) NOT NULL,
        acrescimo DECIMAL(10, 2) DEFAULT 0.00,
        disponivel TINYINT (1) DEFAULT 1,
        FOREIGN KEY (id_grupo) REFERENCES grupos_opcoes (id_grupo) ON DELETE CASCADE
    );

-- ==========================================================
-- 6. PEDIDOS E ITENS DO PEDIDO (carrinho / pedido / cozinha / vendas)
-- ==========================================================
CREATE TABLE pedidos (
        id_pedido INT AUTO_INCREMENT PRIMARY KEY,
        id_mesa INT NOT NULL,
        status ENUM (
            'aguardando',
            'preparando',
            'concluido',
            'recusado'
        ) DEFAULT 'aguardando',
        valor_total DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
        criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
        atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (id_mesa) REFERENCES mesas (id_mesa)
    );

CREATE TABLE pedido_itens (
        id_item INT AUTO_INCREMENT PRIMARY KEY,
        id_pedido INT NOT NULL,
        id_produto INT NOT NULL,
        id_opcao INT NULL,
        nome_opcao_snapshot VARCHAR(100) NULL, -- Guarda o nome da opção mesmo se editada depois
        quantidade INT NOT NULL DEFAULT 1,
        preco_unitario DECIMAL(10, 2) NOT NULL, -- preco_base + acrescimo no momento do pedido
        acompanhamentos VARCHAR(255) NULL, -- Ex: 'Molho shoyu, Hashi (palitos)'
        observacao TEXT NULL,
        FOREIGN KEY (id_pedido) REFERENCES pedidos (id_pedido) ON DELETE CASCADE,
        FOREIGN KEY (id_produto) REFERENCES produtos (id_produto),
        FOREIGN KEY (id_opcao) REFERENCES opcoes (id_opcao) ON DELETE SET NULL
    );
