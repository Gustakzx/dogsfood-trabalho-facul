<?php

session_start();

if (!isset($_SESSION['logado'])) {

    header("Location: login.php");
    exit;
}

require_once 'conecta.php';


// CADASTRAR PET

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome']);
    $raca = trim($_POST['raca']);

    $idade = filter_input(
        INPUT_POST,
        'idade',
        FILTER_VALIDATE_INT
    );

    // Validação básica
    if (empty($nome) || empty($raca) || $idade === false) {

        die("Dados inválidos.");
    }

    // Salva no banco
    $stmt = $pdo->prepare("
        INSERT INTO pets
        (id_usuario, nome, raca, idade)

        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([

        $_SESSION['id_usuario'],

        $nome,

        $raca,

        $idade
    ]);

    header("Location: relatorio.php?msg=pet_cadastrado");
    exit;
}

include_once 'header.php';

?>

<div class="container" style="max-width: 500px;">

    <h2>➕ Cadastrar Pet</h2>

    <form method="POST">

        <label><strong>Nome:</strong></label><br>

        <input
            type="text"
            name="nome"
            required
            style="
                width:100%;
                padding:10px;
                margin:10px 0;
                border:1px solid #ccc;
                border-radius:5px;
            "
        >

        <label><strong>Raça:</strong></label><br>

        <input
            type="text"
            name="raca"
            required
            style="
                width:100%;
                padding:10px;
                margin:10px 0;
                border:1px solid #ccc;
                border-radius:5px;
            "
        >

        <label><strong>Idade:</strong></label><br>

        <input
            type="number"
            name="idade"
            required
            style="
                width:100%;
                padding:10px;
                margin:10px 0;
                border:1px solid #ccc;
                border-radius:5px;
            "
        >

        <button
            type="submit"
            style="
                background:#27ae60;
                color:white;
                padding:10px 20px;
                border:none;
                border-radius:5px;
                cursor:pointer;
                font-weight:bold;
            "
        >
            ✅ Salvar
        </button>

    </form>

</div>

<?php include_once 'footer.php'; ?>