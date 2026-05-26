<?php
<?php

require_once 'conecta.php';


//  TABELA USUÁRIOS

$sqlUsuarios = "

CREATE TABLE IF NOT EXISTS usuarios (

    id_usuarios INT AUTO_INCREMENT PRIMARY KEY,

    nome VARCHAR(100) NOT NULL,

    email VARCHAR(100) NOT NULL UNIQUE,

    senha VARCHAR(255) NOT NULL

)

ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4;

";


// TABELA PETS

$sqlPets = "

CREATE TABLE IF NOT EXISTS pets (

    id INT AUTO_INCREMENT PRIMARY KEY,

    id_usuario INT NOT NULL,

    nome VARCHAR(100) NOT NULL,

    raca VARCHAR(100),

    idade INT,

    CONSTRAINT fk_usuario
    FOREIGN KEY (id_usuario)

    REFERENCES usuarios(id_usuarios)

    ON DELETE CASCADE

)

ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4;

";


// EXECUTA AS TABELAS CRIADAS

try {

    // Cria tabela usuarios
    $pdo->exec($sqlUsuarios);

    // Cria tabela pets
    $pdo->exec($sqlPets);

    echo "

    <div style='
        max-width:600px;
        margin:50px auto;
        padding:30px;
        border-radius:10px;
        background:#f4f4f4;
        text-align:center;
        font-family:Arial;
    '>

        <h1 style='color:#27ae60;'>
            ✅ Banco configurado com sucesso!
        </h1>

        <p style='font-size:18px; color:#555;'>
            As tabelas <strong>usuarios</strong> e
            <strong>pets</strong> foram criadas.
        </p>

        <a href='login.php'
           style='
                display:inline-block;
                margin-top:20px;
                padding:12px 20px;
                background:#2c3e50;
                color:white;
                text-decoration:none;
                border-radius:5px;
                font-weight:bold;
           '>

            Ir para Login

        </a>

    </div>

    ";

} catch (PDOException $e) {

    die("
        <h2 style='color:red; text-align:center;'>
             Erro ao criar tabelas:
        </h2>

        <p style='text-align:center;'>
            " . $e->getMessage() . "
        </p>
    ");
}

?>