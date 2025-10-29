CREATE DATABASE farmacia_vila_boa;
USE farmacia_vila_boa;

CREATE TABLE materiais (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(255) NOT NULL,
  unidade VARCHAR(50) NOT NULL,
  estoque_atual INT NOT NULL CHECK (estoque_atual >= 0),
  preco DECIMAL(10,2) NOT NULL CHECK (preco >= 0)
);