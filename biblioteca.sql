CREATE DATABASE biblioteca;
USE biblioteca;

CREATE TABLE autor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL
);

CREATE TABLE livros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    autor_id INT,
    ano_publicacao YEAR,
    genero VARCHAR(50),
    FOREIGN KEY (autor_id) REFERENCES autor(id)  -- Alterado para "autor" (singular)
);

CREATE TABLE pessoas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL
);

CREATE TABLE emprestimos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    livro_id INT,
    pessoa_id INT,
    data_emprestimo DATE,
    data_devolucao DATE,
    status ENUM('pendente', 'devolvido') DEFAULT 'pendente',
    FOREIGN KEY (livro_id) REFERENCES livros(id),
    FOREIGN KEY (pessoa_id) REFERENCES pessoas(id)
);

