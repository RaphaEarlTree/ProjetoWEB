-- ============================================================
-- PROJETO FINAL WEB — Nexo Tech
-- Arquivo único: cria o banco, as tabelas e os dados de exemplo.
-- phpMyAdmin: aba "Importar" -> escolher este arquivo.
-- Terminal:   /opt/lampp/bin/mysql -u root < sql/banco.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS projetoweb
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE projetoweb;

DROP TABLE IF EXISTS compra_itens;
DROP TABLE IF EXISTS compras;
DROP TABLE IF EXISTS produto_imagens;
DROP TABLE IF EXISTS produtos;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS clientes;

-- ------------------------------------------------------------
-- CLIENTES
-- ------------------------------------------------------------
CREATE TABLE clientes (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome       VARCHAR(120) NOT NULL,
  email      VARCHAR(160) NOT NULL,
  cep        CHAR(9)      NOT NULL,
  senha_hash VARCHAR(255) NOT NULL,
  criado_em  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_clientes_email (email)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- CATEGORIAS (menu "Produtos" do topo)
-- ------------------------------------------------------------
CREATE TABLE categorias (
  id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(80)  NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- PRODUTOS
-- ------------------------------------------------------------
CREATE TABLE produtos (
  id           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  nome         VARCHAR(160)  NOT NULL,
  descricao    TEXT          NOT NULL,
  preco        DECIMAL(10,2) NOT NULL,
  estoque      INT UNSIGNED  NOT NULL DEFAULT 0,
  categoria_id INT UNSIGNED  NULL,
  imagem       VARCHAR(255)  NOT NULL,
  destaque     TINYINT(1)    NOT NULL DEFAULT 0,
  ativo        TINYINT(1)    NOT NULL DEFAULT 1,
  criado_em    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_produtos_categoria (categoria_id),
  CONSTRAINT fk_produtos_categoria
    FOREIGN KEY (categoria_id) REFERENCES categorias (id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- PRODUTO_IMAGENS (miniaturas da tela do produto)
-- ------------------------------------------------------------
CREATE TABLE produto_imagens (
  id         INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  produto_id INT UNSIGNED     NOT NULL,
  caminho    VARCHAR(255)     NOT NULL,
  ordem      TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  KEY idx_imagens_produto (produto_id),
  CONSTRAINT fk_imagens_produto
    FOREIGN KEY (produto_id) REFERENCES produtos (id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- COMPRAS (histórico do cliente)
-- ------------------------------------------------------------
CREATE TABLE compras (
  id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  cliente_id  INT UNSIGNED  NOT NULL,
  cep_entrega CHAR(9)       NOT NULL,
  subtotal    DECIMAL(10,2) NOT NULL DEFAULT 0,
  frete       DECIMAL(10,2) NOT NULL DEFAULT 0,
  total       DECIMAL(10,2) NOT NULL DEFAULT 0,
  status      ENUM('pendente','pago','enviado','cancelado') NOT NULL DEFAULT 'pendente',
  criado_em   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_compras_cliente (cliente_id),
  CONSTRAINT fk_compras_cliente
    FOREIGN KEY (cliente_id) REFERENCES clientes (id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- COMPRA_ITENS (produtos de cada compra)
-- ------------------------------------------------------------
CREATE TABLE compra_itens (
  id             INT UNSIGNED      NOT NULL AUTO_INCREMENT,
  compra_id      INT UNSIGNED      NOT NULL,
  produto_id     INT UNSIGNED      NOT NULL,
  quantidade     SMALLINT UNSIGNED NOT NULL,
  preco_unitario DECIMAL(10,2)     NOT NULL,
  PRIMARY KEY (id),
  KEY idx_itens_compra (compra_id),
  CONSTRAINT fk_itens_compra
    FOREIGN KEY (compra_id) REFERENCES compras (id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_itens_produto
    FOREIGN KEY (produto_id) REFERENCES produtos (id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- DADOS DE EXEMPLO
-- ============================================================

-- Senha de todos os clientes de teste: 123456
INSERT INTO clientes (id, nome, email, cep, senha_hash) VALUES
(1, 'Joe Camel',    'demo@nexus.test',  '01310-100', '$2y$10$e6AaqvaKgKV.y4Wzg/m.G.g4IKdZD7OQzWMnJtWFa37LokzQIWBrm'),
(2, 'Bruno Lima',   'bruno@nexus.test', '20040-020', '$2y$10$e6AaqvaKgKV.y4Wzg/m.G.g4IKdZD7OQzWMnJtWFa37LokzQIWBrm'),
(3, 'Carla Mendes', 'carla@nexus.test', '80010-000', '$2y$10$e6AaqvaKgKV.y4Wzg/m.G.g4IKdZD7OQzWMnJtWFa37LokzQIWBrm');

INSERT INTO categorias (id, nome) VALUES
(1, 'Áudio'),
(2, 'Computadores'),
(3, 'Smartphones'),
(4, 'Periféricos'),
(5, 'Wearables'),
(6, 'Imagem');

-- Cada descrição tem dois parágrafos separados por uma linha em branco
INSERT INTO produtos (id, nome, descricao, preco, estoque, categoria_id, imagem, destaque) VALUES
(1, 'Headset Pulse Pro',
 'Headset over-ear com cancelamento ativo de ruído, drivers de 40 mm e até 40 horas de autonomia. Conexão Bluetooth 5.3 multiponto, microfone com redução de ruído e estojo rígido incluso.

Espuma memory foam revestida em couro sintético, controles direto na concha e áudio de alta resolução para trabalho, estudo e música.',
 689.90, 24, 1, 'img/produtos/headset-1.jpg', 1),
(2, 'Notebook Orion X1',
 'Desempenho profissional em um corpo ultrafino, pronto para trabalho, criação e entretenimento. Processador Intel Core Ultra 7, 16 GB de RAM e SSD de 1 TB.

A tela OLED de 14 polegadas entrega 2.8K a 120 Hz. Chassi em alumínio, Wi-Fi 6E e bateria para o dia inteiro.',
 6499.00, 8, 2, 'img/produtos/notebook-1.jpg', 1),
(3, 'Smartphone Nova 12',
 'Tela AMOLED de 6,7 polegadas a 120 Hz, câmera principal de 50 MP com estabilização óptica e processador de última geração.

Bateria de 5000 mAh com carga rápida de 67 W, resistência à água IP68 e cinco anos de atualizações do sistema.',
 3299.90, 15, 3, 'img/produtos/smartphone-1.jpg', 1),
(4, 'Teclado Axis 75',
 'Teclado mecânico ABNT2 com switches azuis, iluminação RGB por tecla e estrutura em alumínio escovado. Layout compacto de 75% com apoio de pulso magnético.

Cabo USB-C trançado, keycaps double-shot e anti-ghosting completo. Ideal para programar e jogar.',
 549.00, 30, 4, 'img/produtos/teclado-1.jpg', 1),
(5, 'Smartwatch Core S',
 'Relógio inteligente com tela AMOLED de 1,43 polegada, GPS integrado, monitor de frequência cardíaca e oxigenação no sangue.

Resistente à água até 5 ATM, mais de 100 modos esportivos e bateria de até 14 dias.',
 1299.90, 18, 5, 'img/produtos/smartwatch-1.jpg', 0),
(6, 'Câmera Vision 4K',
 'Câmera mirrorless com sensor APS-C de 26 MP e gravação 4K a 30 quadros por segundo. Foco automático por detecção de olho e rosto.

Corpo compacto com estabilização de imagem, conexão Wi-Fi e Bluetooth para transferir fotos direto para o celular.',
 4190.00, 6, 6, 'img/produtos/camera-1.jpg', 0),
(7, 'Mouse Vector Air',
 'Mouse sem fio ultraleve com sensor de 26.000 DPI, seis botões programáveis e cliques silenciosos.

Conexão 2.4 GHz de baixa latência, bateria recarregável de até 70 dias e receptor USB-C.',
 379.90, 40, 4, 'img/produtos/mouse-1.jpg', 0),
(8, 'Caixa Sound Mini',
 'Caixa Bluetooth portátil com 20 W RMS, graves reforçados e resistência à água IPX7.

Até 24 horas de música, pareamento estéreo entre duas unidades e entrada auxiliar.',
 899.00, 22, 1, 'img/produtos/caixa-1.jpg', 0);

-- Três fotos por produto (foto principal + detalhes)
INSERT INTO produto_imagens (produto_id, caminho, ordem) VALUES
(1,'img/produtos/headset-1.jpg',0),(1,'img/produtos/headset-2.jpg',1),(1,'img/produtos/headset-3.jpg',2),
(2,'img/produtos/notebook-1.jpg',0),(2,'img/produtos/notebook-2.jpg',1),(2,'img/produtos/notebook-3.jpg',2),
(3,'img/produtos/smartphone-1.jpg',0),(3,'img/produtos/smartphone-2.jpg',1),(3,'img/produtos/smartphone-3.jpg',2),
(4,'img/produtos/teclado-1.jpg',0),(4,'img/produtos/teclado-2.jpg',1),(4,'img/produtos/teclado-3.jpg',2),
(5,'img/produtos/smartwatch-1.jpg',0),(5,'img/produtos/smartwatch-2.jpg',1),(5,'img/produtos/smartwatch-3.jpg',2),
(6,'img/produtos/camera-1.jpg',0),(6,'img/produtos/camera-2.jpg',1),(6,'img/produtos/camera-3.jpg',2),
(7,'img/produtos/mouse-1.jpg',0),(7,'img/produtos/mouse-2.jpg',1),(7,'img/produtos/mouse-3.jpg',2),
(8,'img/produtos/caixa-1.jpg',0),(8,'img/produtos/caixa-2.jpg',1),(8,'img/produtos/caixa-3.jpg',2);

-- Compras de exemplo (histórico já preenchido)
INSERT INTO compras (id, cliente_id, cep_entrega, subtotal, frete, total, status, criado_em) VALUES
(1, 1, '01310-100', 1069.80,  0.00, 1069.80, 'pago',    '2026-11-20 14:32:10'),
(2, 1, '01310-100',  549.00, 12.90,  561.90, 'enviado', '2026-11-28 09:05:44'),
(3, 2, '20040-020',  899.00, 18.90,  917.90, 'pendente','2026-12-01 19:47:02');

INSERT INTO compra_itens (compra_id, produto_id, quantidade, preco_unitario) VALUES
(1, 1, 1, 689.90),
(1, 7, 1, 379.90),
(2, 4, 1, 549.00),
(3, 8, 1, 899.00);
