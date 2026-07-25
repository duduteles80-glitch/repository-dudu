CREATE DATABASE sistema;
USE sistema;

CREATE TABLE Usuarios(
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    nome VARCHAR(90),
    email VARCHAR(120),
    senha VARCHAR(60)
);