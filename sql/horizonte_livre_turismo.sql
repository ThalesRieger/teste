-- =====================================================================
-- Banco de dados: Horizonte Livre Turismo
-- Versão MySQL / MariaDB (XAMPP), convertida da versão PostgreSQL
-- =====================================================================

CREATE DATABASE IF NOT EXISTS horizonte_livre_turismo
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE horizonte_livre_turismo;

SET FOREIGN_KEY_CHECKS = 0;

DROP VIEW IF EXISTS vw_pacotes_site;
DROP VIEW IF EXISTS vw_resultado_mensal;

DROP TABLE IF EXISTS avaliacoes, custos_empresa, comissoes, pagamentos, viajantes,
  reservas, newsletter_inscritos, atendimentos, solicitacoes_orcamento, promocoes,
  roteiro_dias, saidas_pacote, pacote_servicos, pacote_destinos, pacotes,
  servicos_fornecedor, fornecedores, tipos_viagem, destinos, clientes,
  perfis_cliente, usuarios;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- 1. USUÁRIOS E CLIENTES
-- ---------------------------------------------------------------------
CREATE TABLE usuarios (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    nome            VARCHAR(150) NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    senha_hash      VARCHAR(255) NOT NULL,
    perfil          VARCHAR(20)  NOT NULL DEFAULT 'cliente',
    ativo           TINYINT(1)   NOT NULL DEFAULT 1,
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CHECK (perfil IN ('cliente','atendente','admin'))
) ENGINE=InnoDB;

CREATE TABLE perfis_cliente (
    id      SMALLINT AUTO_INCREMENT PRIMARY KEY,
    nome    VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE clientes (
    id                  BIGINT AUTO_INCREMENT PRIMARY KEY,
    usuario_id          BIGINT UNIQUE,
    perfil_cliente_id   SMALLINT,
    nome                VARCHAR(150) NOT NULL,
    cpf                 VARCHAR(14) UNIQUE,
    data_nascimento     DATE,
    email               VARCHAR(150) NOT NULL,
    telefone            VARCHAR(20),
    whatsapp            VARCHAR(20),
    cidade              VARCHAR(100),
    estado              CHAR(2),
    indicado_por_id     BIGINT,
    aceita_marketing    TINYINT(1) NOT NULL DEFAULT 0,
    consentimento_lgpd_em DATETIME,
    criado_em           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    FOREIGN KEY (perfil_cliente_id) REFERENCES perfis_cliente(id),
    FOREIGN KEY (indicado_por_id) REFERENCES clientes(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2. DESTINOS E TIPOS DE VIAGEM
-- ---------------------------------------------------------------------
CREATE TABLE destinos (
    id          BIGINT AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(150) NOT NULL,
    slug        VARCHAR(160) NOT NULL UNIQUE,
    cidade      VARCHAR(100),
    estado      CHAR(2),
    pais        VARCHAR(80) NOT NULL DEFAULT 'Brasil',
    descricao   TEXT,
    imagem_url  VARCHAR(500),
    destaque    TINYINT(1) NOT NULL DEFAULT 0,
    ativo       TINYINT(1) NOT NULL DEFAULT 1,
    criado_em   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tipos_viagem (
    id          SMALLINT AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(60) NOT NULL UNIQUE,
    descricao   VARCHAR(255)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 3. FORNECEDORES E PARCEIROS
-- ---------------------------------------------------------------------
CREATE TABLE fornecedores (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    razao_social    VARCHAR(200) NOT NULL,
    nome_fantasia   VARCHAR(200),
    cnpj            VARCHAR(18) UNIQUE,
    categoria       VARCHAR(30) NOT NULL,
    email           VARCHAR(150),
    telefone        VARCHAR(20),
    comissao_percentual DECIMAL(5,2) DEFAULT 0,
    ativo           TINYINT(1) NOT NULL DEFAULT 1,
    criado_em       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (categoria IN ('hospedagem','transporte','passeio','seguro','guia','outro')),
    CHECK (comissao_percentual BETWEEN 0 AND 100)
) ENGINE=InnoDB;

CREATE TABLE servicos_fornecedor (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    fornecedor_id   BIGINT NOT NULL,
    destino_id      BIGINT,
    nome            VARCHAR(200) NOT NULL,
    descricao       TEXT,
    custo           DECIMAL(12,2) NOT NULL,
    ativo           TINYINT(1) NOT NULL DEFAULT 1,
    CHECK (custo >= 0),
    FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id) ON DELETE CASCADE,
    FOREIGN KEY (destino_id) REFERENCES destinos(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 4. PACOTES E ROTEIROS
-- ---------------------------------------------------------------------
CREATE TABLE pacotes (
    id                  BIGINT AUTO_INCREMENT PRIMARY KEY,
    titulo              VARCHAR(200) NOT NULL,
    slug                VARCHAR(220) NOT NULL UNIQUE,
    tipo_viagem_id      SMALLINT,
    descricao           TEXT,
    inclui              TEXT,
    nao_inclui          TEXT,
    duracao_dias        SMALLINT NOT NULL,
    preco_base          DECIMAL(12,2) NOT NULL,
    vagas_por_saida     SMALLINT,
    imagem_url          VARCHAR(500),
    destaque            TINYINT(1) NOT NULL DEFAULT 0,
    ativo               TINYINT(1) NOT NULL DEFAULT 1,
    criado_em           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CHECK (duracao_dias > 0),
    CHECK (preco_base >= 0),
    FOREIGN KEY (tipo_viagem_id) REFERENCES tipos_viagem(id)
) ENGINE=InnoDB;

CREATE TABLE pacote_destinos (
    pacote_id   BIGINT NOT NULL,
    destino_id  BIGINT NOT NULL,
    ordem       SMALLINT NOT NULL DEFAULT 1,
    PRIMARY KEY (pacote_id, destino_id),
    FOREIGN KEY (pacote_id) REFERENCES pacotes(id) ON DELETE CASCADE,
    FOREIGN KEY (destino_id) REFERENCES destinos(id)
) ENGINE=InnoDB;

CREATE TABLE pacote_servicos (
    pacote_id   BIGINT NOT NULL,
    servico_id  BIGINT NOT NULL,
    quantidade  SMALLINT NOT NULL DEFAULT 1,
    PRIMARY KEY (pacote_id, servico_id),
    FOREIGN KEY (pacote_id) REFERENCES pacotes(id) ON DELETE CASCADE,
    FOREIGN KEY (servico_id) REFERENCES servicos_fornecedor(id)
) ENGINE=InnoDB;

CREATE TABLE saidas_pacote (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    pacote_id       BIGINT NOT NULL,
    data_saida      DATE NOT NULL,
    data_retorno    DATE NOT NULL,
    vagas_total     SMALLINT NOT NULL,
    vagas_ocupadas  SMALLINT NOT NULL DEFAULT 0,
    preco_especial  DECIMAL(12,2),
    status          VARCHAR(15) NOT NULL DEFAULT 'aberta',
    CHECK (status IN ('aberta','lotada','encerrada','cancelada')),
    CHECK (data_retorno >= data_saida),
    CHECK (vagas_ocupadas <= vagas_total),
    FOREIGN KEY (pacote_id) REFERENCES pacotes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE roteiro_dias (
    id          BIGINT AUTO_INCREMENT PRIMARY KEY,
    pacote_id   BIGINT NOT NULL,
    dia         SMALLINT NOT NULL,
    titulo      VARCHAR(200) NOT NULL,
    descricao   TEXT,
    UNIQUE (pacote_id, dia),
    FOREIGN KEY (pacote_id) REFERENCES pacotes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE promocoes (
    id                  BIGINT AUTO_INCREMENT PRIMARY KEY,
    codigo              VARCHAR(30) UNIQUE,
    titulo              VARCHAR(150) NOT NULL,
    pacote_id           BIGINT,
    desconto_percentual DECIMAL(5,2),
    desconto_valor      DECIMAL(12,2),
    inicio              DATE NOT NULL,
    fim                 DATE NOT NULL,
    ativa               TINYINT(1) NOT NULL DEFAULT 1,
    CHECK (desconto_percentual BETWEEN 0 AND 100),
    CHECK (fim >= inicio),
    FOREIGN KEY (pacote_id) REFERENCES pacotes(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 5. ORÇAMENTOS E ATENDIMENTO
-- ---------------------------------------------------------------------
CREATE TABLE solicitacoes_orcamento (
    id                  BIGINT AUTO_INCREMENT PRIMARY KEY,
    cliente_id          BIGINT,
    nome_contato        VARCHAR(150) NOT NULL,
    email_contato       VARCHAR(150) NOT NULL,
    telefone_contato    VARCHAR(20),
    pacote_id           BIGINT,
    tipo_viagem_id      SMALLINT,
    destino_desejado    VARCHAR(200),
    data_ida_prevista   DATE,
    data_volta_prevista DATE,
    qtd_adultos         SMALLINT NOT NULL DEFAULT 1,
    qtd_criancas        SMALLINT NOT NULL DEFAULT 0,
    orcamento_previsto  DECIMAL(12,2),
    mensagem            TEXT,
    origem              VARCHAR(30),
    status              VARCHAR(20) NOT NULL DEFAULT 'novo',
    atendente_id        BIGINT,
    criado_em           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (status IN ('novo','em_atendimento','proposta_enviada','convertido','perdido')),
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (pacote_id) REFERENCES pacotes(id),
    FOREIGN KEY (tipo_viagem_id) REFERENCES tipos_viagem(id),
    FOREIGN KEY (atendente_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

CREATE TABLE atendimentos (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    solicitacao_id  BIGINT NOT NULL,
    usuario_id      BIGINT,
    canal           VARCHAR(20),
    anotacao        TEXT NOT NULL,
    criado_em       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (canal IN ('site','whatsapp','email','telefone','rede_social')),
    FOREIGN KEY (solicitacao_id) REFERENCES solicitacoes_orcamento(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

CREATE TABLE newsletter_inscritos (
    id          BIGINT AUTO_INCREMENT PRIMARY KEY,
    email       VARCHAR(150) NOT NULL UNIQUE,
    ativo       TINYINT(1) NOT NULL DEFAULT 1,
    criado_em   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 6. RESERVAS, VIAJANTES E PAGAMENTOS
-- ---------------------------------------------------------------------
CREATE TABLE reservas (
    id                  BIGINT AUTO_INCREMENT PRIMARY KEY,
    codigo              VARCHAR(20) NOT NULL UNIQUE,
    cliente_id          BIGINT NOT NULL,
    saida_id            BIGINT,
    solicitacao_id      BIGINT,
    promocao_id         BIGINT,
    valor_bruto         DECIMAL(12,2) NOT NULL,
    desconto            DECIMAL(12,2) NOT NULL DEFAULT 0,
    valor_total         DECIMAL(12,2) NOT NULL,
    status              VARCHAR(20) NOT NULL DEFAULT 'pendente',
    observacoes         TEXT,
    criado_em           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CHECK (valor_bruto >= 0),
    CHECK (valor_total >= 0),
    CHECK (status IN ('pendente','confirmada','concluida','cancelada')),
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (saida_id) REFERENCES saidas_pacote(id),
    FOREIGN KEY (solicitacao_id) REFERENCES solicitacoes_orcamento(id),
    FOREIGN KEY (promocao_id) REFERENCES promocoes(id)
) ENGINE=InnoDB;

CREATE TABLE viajantes (
    id                  BIGINT AUTO_INCREMENT PRIMARY KEY,
    reserva_id          BIGINT NOT NULL,
    nome                VARCHAR(150) NOT NULL,
    documento           VARCHAR(30),
    data_nascimento     DATE,
    necessidades_especiais TEXT,
    FOREIGN KEY (reserva_id) REFERENCES reservas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pagamentos (
    id                  BIGINT AUTO_INCREMENT PRIMARY KEY,
    reserva_id          BIGINT NOT NULL,
    parcela             SMALLINT NOT NULL DEFAULT 1,
    total_parcelas      SMALLINT NOT NULL DEFAULT 1,
    forma               VARCHAR(20) NOT NULL,
    valor               DECIMAL(12,2) NOT NULL,
    taxa_gateway        DECIMAL(12,2) NOT NULL DEFAULT 0,
    vencimento          DATE,
    pago_em             DATETIME,
    status              VARCHAR(15) NOT NULL DEFAULT 'pendente',
    id_transacao_gateway VARCHAR(100),
    CHECK (forma IN ('pix','cartao_credito','cartao_debito','boleto','transferencia')),
    CHECK (valor > 0),
    CHECK (status IN ('pendente','pago','atrasado','estornado','cancelado')),
    FOREIGN KEY (reserva_id) REFERENCES reservas(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 7. FINANCEIRO DA AGÊNCIA
-- ---------------------------------------------------------------------
CREATE TABLE comissoes (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    reserva_id      BIGINT NOT NULL,
    fornecedor_id   BIGINT,
    valor           DECIMAL(12,2) NOT NULL,
    status          VARCHAR(15) NOT NULL DEFAULT 'a_receber',
    recebida_em     DATE,
    CHECK (status IN ('a_receber','recebida','cancelada')),
    FOREIGN KEY (reserva_id) REFERENCES reservas(id),
    FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id)
) ENGINE=InnoDB;

CREATE TABLE custos_empresa (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    categoria       VARCHAR(30) NOT NULL,
    descricao       VARCHAR(200) NOT NULL,
    valor           DECIMAL(12,2) NOT NULL,
    competencia     DATE NOT NULL,
    recorrente      TINYINT(1) NOT NULL DEFAULT 0,
    CHECK (categoria IN ('formalizacao','digital','financeiro','operacional','tributo','outro'))
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 8. AVALIAÇÕES
-- ---------------------------------------------------------------------
CREATE TABLE avaliacoes (
    id          BIGINT AUTO_INCREMENT PRIMARY KEY,
    reserva_id  BIGINT NOT NULL UNIQUE,
    cliente_id  BIGINT NOT NULL,
    pacote_id   BIGINT,
    nota        SMALLINT NOT NULL,
    comentario  TEXT,
    publicada   TINYINT(1) NOT NULL DEFAULT 0,
    criado_em   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (nota BETWEEN 1 AND 5),
    FOREIGN KEY (reserva_id) REFERENCES reservas(id),
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (pacote_id) REFERENCES pacotes(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- ÍNDICES
-- ---------------------------------------------------------------------
CREATE INDEX idx_pacotes_tipo       ON pacotes(tipo_viagem_id, ativo);
CREATE INDEX idx_saidas_data        ON saidas_pacote(data_saida, status);
CREATE INDEX idx_reservas_cliente   ON reservas(cliente_id);
CREATE INDEX idx_reservas_status    ON reservas(status);
CREATE INDEX idx_pagamentos_reserva ON pagamentos(reserva_id, status);
CREATE INDEX idx_orcamento_status   ON solicitacoes_orcamento(status, criado_em);
CREATE INDEX idx_destinos_ativos    ON destinos(ativo, destaque);

-- ---------------------------------------------------------------------
-- DADOS INICIAIS
-- ---------------------------------------------------------------------
INSERT INTO tipos_viagem (nome) VALUES
 ('Praias'), ('Destinos históricos'), ('Cidades turísticas'), ('Aventura'),
 ('Família'), ('Românticas'), ('Culturais'), ('Ecológicas'),
 ('Lazer'), ('Personalizadas');

INSERT INTO perfis_cliente (nome) VALUES
 ('Família'), ('Casal'), ('Grupo de amigos'), ('Viajante individual');

-- ---------------------------------------------------------------------
-- VIEWS
-- ---------------------------------------------------------------------
CREATE VIEW vw_pacotes_site AS
SELECT p.id, p.titulo, p.slug, t.nome AS tipo, p.duracao_dias, p.preco_base,
       p.imagem_url, p.destaque,
       MIN(CASE WHEN s.status = 'aberta' AND s.data_saida >= CURDATE()
                THEN s.data_saida END) AS proxima_saida
FROM pacotes p
LEFT JOIN tipos_viagem t  ON t.id = p.tipo_viagem_id
LEFT JOIN saidas_pacote s ON s.pacote_id = p.id
WHERE p.ativo = 1
GROUP BY p.id, p.titulo, p.slug, t.nome, p.duracao_dias, p.preco_base, p.imagem_url, p.destaque;

CREATE VIEW vw_resultado_mensal AS
SELECT DATE_FORMAT(r.criado_em, '%Y-%m-01') AS mes,
       COUNT(*)                              AS reservas,
       SUM(r.valor_total)                    AS faturamento,
       COALESCE(SUM(c.valor), 0)             AS comissoes
FROM reservas r
LEFT JOIN comissoes c ON c.reserva_id = r.id
WHERE r.status IN ('confirmada','concluida')
GROUP BY DATE_FORMAT(r.criado_em, '%Y-%m-01')
ORDER BY mes DESC;
