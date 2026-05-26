<?php
require_once 'conecta.php';

// Pega os dados via POST
$nome  = $_POST['nome'];
$login = $_POST['login'];

// Criptografa a senha
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

try {

    // Prepara a gravação no banco de dados
    $sql = "
        INSERT INTO usuarios (nome, email, senha)
        VALUES (?, ?, ?)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $nome,
        $login,
        $senha
    ]);

    // Redireciona para o login
    header("Location: login.php?msg=sucesso");
    exit;

} catch (PDOException $e) {

    echo "Erro ao cadastrar: " . $e->getMessage();
}
?>