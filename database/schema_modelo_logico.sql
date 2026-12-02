-- ============================================================================
-- Script SQL de Criação do Esquema - UniCaronas (MySQL 8+)
-- Baseado fielmente na Figura 2 (Modelo Lógico do UniCaronas, pág. 25 do PDF)
-- Padrão de nomenclatura: todas as tabelas e colunas em letras minúsculas
-- ============================================================================

-- 1. Tabela instituicao
CREATE TABLE instituicao (
    id_instituicao INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cnpj VARCHAR(14) NOT NULL UNIQUE,
    cod_inep VARCHAR(20),
    cod_mec VARCHAR(20),
    email VARCHAR(100) NOT NULL,
    telefone VARCHAR(20),
    ativa BOOLEAN NOT NULL DEFAULT TRUE,
    pais VARCHAR(50) NOT NULL DEFAULT 'Brasil',
    uf CHAR(2) NOT NULL,
    municipio VARCHAR(100) NOT NULL,
    bairro VARCHAR(100),
    rua VARCHAR(150),
    num_residencia VARCHAR(10),
    cep CHAR(8) NOT NULL
);

-- 2. Tabela curso
CREATE TABLE curso (
    id_curso INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome_curso VARCHAR(100) NOT NULL,
    ativo BOOLEAN NOT NULL DEFAULT TRUE,
    id_instituicao INT NOT NULL,
    CONSTRAINT fk_curso_instituicao
        FOREIGN KEY (id_instituicao)
        REFERENCES instituicao (id_instituicao)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- 3. Tabela usuario
CREATE TABLE usuario (
    id_usuario INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    idade INT NOT NULL,
    email_institucional VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    sexo CHAR(1),
    matricula VARCHAR(30) NOT NULL UNIQUE,
    ativo BOOLEAN NOT NULL DEFAULT TRUE,
    pais VARCHAR(50) NOT NULL DEFAULT 'Brasil',
    uf CHAR(2) NOT NULL,
    municipio VARCHAR(100) NOT NULL,
    bairro VARCHAR(100),
    rua VARCHAR(150),
    num_residencia VARCHAR(10),
    cep CHAR(8) NOT NULL,
    id_curso INT NOT NULL,
    CONSTRAINT fk_usuario_curso
        FOREIGN KEY (id_curso)
        REFERENCES curso (id_curso)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

-- 4. Tabela passageiro (Especialização 1:1 de usuario)
CREATE TABLE passageiro (
    id_passageiro INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    CONSTRAINT fk_passageiro_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuario (id_usuario)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- 5. Tabela motorista (Especialização 1:1 de usuario)
CREATE TABLE motorista (
    id_motorista INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    num_cnh VARCHAR(11) NOT NULL UNIQUE,
    id_usuario INT NOT NULL UNIQUE,
    CONSTRAINT fk_motorista_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuario (id_usuario)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- 6. Tabela veiculo
CREATE TABLE veiculo (
    id_carro INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    fabricante VARCHAR(50) NOT NULL,
    modelo VARCHAR(50) NOT NULL,
    cor VARCHAR(30) NOT NULL,
    placa VARCHAR(8) NOT NULL UNIQUE,
    ano INT NOT NULL,
    id_motorista INT NOT NULL,
    CONSTRAINT fk_veiculo_motorista
        FOREIGN KEY (id_motorista)
        REFERENCES motorista (id_motorista)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- 7. Tabela contrato_coletivo
-- Nota: id_contrato_individual é NULL inicialmente e recebe a FK via ALTER TABLE
-- após a criação de contrato_individual para evitar dependência circular na criação.
CREATE TABLE contrato_coletivo (
    id_contrato INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    vagas_disponiveis INT NOT NULL,
    valor_total_estimado DECIMAL(10, 2) NOT NULL,
    origem VARCHAR(150) NOT NULL,
    destino VARCHAR(150) NOT NULL,
    id_motorista INT NOT NULL,
    id_contrato_individual INT NULL,
    CONSTRAINT fk_contrato_coletivo_motorista
        FOREIGN KEY (id_motorista)
        REFERENCES motorista (id_motorista)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- 8. Tabela contrato_individual
CREATE TABLE contrato_individual (
    id_contrato_individual INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    data_contratacao DATE NOT NULL,
    status VARCHAR(20) NOT NULL,
    valor DECIMAL(10, 2) NOT NULL,
    id_passageiro INT NOT NULL UNIQUE,
    id_contrato INT NOT NULL,
    CONSTRAINT fk_contrato_individual_passageiro
        FOREIGN KEY (id_passageiro)
        REFERENCES passageiro (id_passageiro)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_contrato_individual_coletivo
        FOREIGN KEY (id_contrato)
        REFERENCES contrato_coletivo (id_contrato)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- Adiciona a referência cruzada de contrato_coletivo -> contrato_individual
-- conforme representado no Modelo Lógico (Figura 2).
ALTER TABLE contrato_coletivo
    ADD CONSTRAINT fk_contrato_coletivo_individual
        FOREIGN KEY (id_contrato_individual)
        REFERENCES contrato_individual (id_contrato_individual)
        ON DELETE SET NULL
        ON UPDATE CASCADE;

-- 9. Tabela carona
CREATE TABLE carona (
    id_carona INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    data DATE NOT NULL,
    realizado BOOLEAN NOT NULL DEFAULT FALSE,
    total_percorrido DECIMAL(8, 2) NOT NULL,
    id_contrato INT NOT NULL,
    CONSTRAINT fk_carona_contrato
        FOREIGN KEY (id_contrato)
        REFERENCES contrato_coletivo (id_contrato)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);
