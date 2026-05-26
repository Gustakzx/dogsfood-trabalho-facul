<?php

require_once 'conecta.php';

session_start();


// SE JÁ ESTIVER LOGADO

if (isset($_SESSION['logado'])) {

    header("Location: relatorio.php");
    exit;
}


// PROCESSA LOGIN

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['usuario']);

    $senha = $_POST['senha'];

    // Busca usuário
    $stmt = $pdo->prepare("
        SELECT * FROM usuarios
        WHERE email = ?
    ");

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    // Verifica senha criptografada
    if ($user && password_verify($senha, $user['senha'])) {

        // Sessões
        $_SESSION['logado'] = true;

        $_SESSION['id_usuario'] = $user['id_usuarios'];

        $_SESSION['user_nome'] = $user['nome'];

        header("Location: relatorio.php");
        exit;

    } else {

        $erro = "E-mail ou senha incorretos!";
    }
}

// INCLUDE SOMENTE DEPOIS DOS HEADERS
include_once 'header.php';

?>

<div class="container" style="max-width: 450px;">

    <h2>🔐 Acesso DogsFood</h2>

    <?php

    if (
        isset($_GET['msg']) &&
        $_GET['msg'] == 'sucesso'
    ) {

        echo "
        <p style='
            color:green;
            font-weight:bold;
        '>

            Conta criada com sucesso!
            Faça seu login.

        </p>";
    }

    ?>

    <?php

    if (isset($erro)) {

        echo "
        <p style='color:red;'>

            $erro

        </p>";
    }

    ?>

    <form method="POST">

        <label>E-mail:</label><br>

        <input
            type="email"
            name="usuario"
            required

            style="
                width:100%;
                margin:10px 0;
                padding:10px;
                border-radius:5px;
                border:1px solid #ccc;
            "
        >

        <label>Senha:</label><br>

        <input
            type="password"
            name="senha"
            required

            style="
                width:100%;
                margin:10px 0;
                padding:10px;
                border-radius:5px;
                border:1px solid #ccc;
            "
        >

        <button
            type="submit"

            style="
                background:#2c3e50;
                color:white;
                border:none;
                padding:12px;
                cursor:pointer;
                width:100%;
                font-weight:bold;
                border-radius:5px;
            "
        >

            Entrar no Sistema

        </button>

    </form>

    <p
        style="
            margin-top:20px;
            text-align:center;
        "
    >

        Ainda não tem conta?

        <a
            href="cadastro.php"

            style="
                color:#27ae60;
                font-weight:bold;
            "
        >

            Cadastre-se aqui

        </a>

    </p>

</div>

<?php include_once 'footer.php'; ?>