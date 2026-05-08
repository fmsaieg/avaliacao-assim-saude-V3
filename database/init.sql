CREATE DATABASE IF NOT EXISTS assim_saude
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE assim_saude;

CREATE TABLE IF NOT EXISTS cargos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    salario DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS funcionarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(160) NOT NULL,
    data_nascimento DATE NOT NULL,
    cep VARCHAR(9) NULL,
    logradouro VARCHAR(160) NULL,
    numero VARCHAR(20) NULL,
    complemento VARCHAR(120) NULL,
    bairro VARCHAR(100) NULL,
    municipio VARCHAR(100) NULL,
    uf CHAR(2) NULL,
    cpf CHAR(11) NOT NULL,
    email VARCHAR(160) NULL,
    telefone VARCHAR(20) NULL,
    cargo_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY funcionarios_cpf_unique (cpf),
    CONSTRAINT funcionarios_cargo_fk
        FOREIGN KEY (cargo_id) REFERENCES cargos (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO cargos (nome, salario)
SELECT 'Analista Administrativo', 3500.00
WHERE NOT EXISTS (SELECT 1 FROM cargos WHERE nome = 'Analista Administrativo');

INSERT INTO cargos (nome, salario)
SELECT 'Desenvolvedor PHP', 6500.00
WHERE NOT EXISTS (SELECT 1 FROM cargos WHERE nome = 'Desenvolvedor PHP');

INSERT INTO cargos (nome, salario)
SELECT 'Coordenador de Atendimento', 5200.00
WHERE NOT EXISTS (SELECT 1 FROM cargos WHERE nome = 'Coordenador de Atendimento');

INSERT INTO funcionarios
    (nome, data_nascimento, cep, logradouro, numero, complemento, bairro, municipio, uf, cpf, email, telefone, cargo_id)
SELECT
    'Mariana Souza',
    '1990-04-12',
    '01310-100',
    'Avenida Paulista',
    '1000',
    'Conjunto 101',
    'Bela Vista',
    'Sao Paulo',
    'SP',
    '52998224725',
    'mariana.souza@email.com',
    '(11) 88888-8888',
    c.id
FROM cargos c
WHERE c.nome = 'Analista Administrativo'
  AND NOT EXISTS (SELECT 1 FROM funcionarios WHERE cpf = '52998224725');

INSERT INTO funcionarios
    (nome, data_nascimento, cep, logradouro, numero, complemento, bairro, municipio, uf, cpf, email, telefone, cargo_id)
SELECT
    'Rafael Oliveira',
    '1988-09-23',
    '20040-020',
    'Avenida Rio Branco',
    '45',
    'Sala 302',
    'Centro',
    'Rio de Janeiro',
    'RJ',
    '11144477735',
    'rafael.oliveira@email.com',
    '(21) 99999-9999',
    c.id
FROM cargos c
WHERE c.nome = 'Desenvolvedor PHP'
  AND NOT EXISTS (SELECT 1 FROM funcionarios WHERE cpf = '11144477735');
