<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <!-- Responsividade -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DogsFood - Pet Tech</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #2c3e50;
            color: #333;
            margin: 0;
            padding: 0;
        }

        nav {
            background: #1a252f;
            padding: 15px 20px;

            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        nav strong {
            color: white;
            font-size: 1.2rem;
        }

        nav div {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        nav a:hover {
            color: #27ae60;
        }

        .logout {
            color: #e74c3c;
        }

        .container {

            background: white;

            width: 90%;
            max-width: 900px;

            margin: 40px auto;

            padding: 30px;

            border-radius: 10px;

            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        /* Responsivo */
        @media (max-width: 600px) {

            nav {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            nav div {
                width: 100%;
            }

            .container {
                width: 95%;
                padding: 20px;
            }
        }

    </style>

</head>

<body>

<nav>

    <strong>DogsFood 🐶</strong>

    <div>

        <a href="index.php">Início</a>

        <?php if (isset($_SESSION['logado'])): ?>

            <a href="relatorio.php">Meus Pets</a>

            <a href="insere.php">Novo Pet</a>

            <a href="sair.php" class="logout">Sair</a>

        <?php else: ?>

            <a href="login.php">Login</a>

            <a href="cadastro.php">Criar Conta</a>

        <?php endif; ?>

    </div>

</nav>