CREATE DATABASE hospital;

USE hospital;

CREATE TABLE triagem (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    idade INT NOT NULL,
    sexo VARCHAR(10),
    data_nascimento DATE,
    cpf VARCHAR(20),
    telefone VARCHAR(20),
    endereco VARCHAR(200),

    sintomas TEXT NOT NULL,
    inicio_sintomas DATE,
    doencas_preexistentes TEXT,
    medicamentos TEXT,
    alergias TEXT,

    pressao VARCHAR(20),
    temperatura DECIMAL(4,1),
    frequencia_cardiaca INT,
    saturacao INT,

    observacoes TEXT,
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
