-- Active: 1772307469683@@127.0.0.1@3306@sistema_mega
CREATE DATABASE sistema_mega;

USE sistema_mega;

CREATE TABLE usuarios(

id INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(120),
telefone VARCHAR(20),
idade INT,
cpf VARCHAR(14) UNIQUE,
email VARCHAR(120) UNIQUE,
senha VARCHAR(255),
tipo ENUM('admin','usuario') DEFAULT 'usuario'

);