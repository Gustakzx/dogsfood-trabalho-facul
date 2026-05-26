<?php

require_once 'conecta.php';

session_start();


// VERIFICA SE ESTÁ LOGADO

if (!isset($_SESSION['logado'])) {

    header("Location: login.php");
    exit;
}


// ACEITA SOMENTE POST

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: relatorio.php");
    exit;
}

try {

   
    // EXCLUIR CONTA DO USUÁRIO
 
    if (isset($_POST['excluir_conta'])) {

        $id_usuario = $_SESSION['id_usuario'];

        // Remove usuário
        // ON DELETE CASCADE remove os pets automaticamente
        $stmt = $pdo->prepare("
            DELETE FROM usuarios
            WHERE id_usuarios = ?
        ");

        $stmt->execute([$id_usuario]);

        // Encerra sessão
        session_destroy();

        header("Location: index.php?msg=conta_excluida");
        exit;
    }

    
    // EXCLUIR O PET
    
    if (isset($_POST['id'])) {

        $id_pet = filter_input(
            INPUT_POST,
            'id',
            FILTER_VALIDATE_INT
        );

        if (!$id_pet) {

            header("Location: relatorio.php");
            exit;
        }

        $id_usuario = $_SESSION['id_usuario'];

        
        // só exclui pets do usuário estiver logado
        $stmt = $pdo->prepare("
            DELETE FROM pets
            WHERE id = ?
            AND id_usuario = ?
        ");

        $stmt->execute([
            $id_pet,
            $id_usuario
        ]);

        header("Location: relatorio.php?msg=pet_excluido");
        exit;
    }

    // Redireciona para o relatório após salvar
    header("Location: relatorio.php");
    exit;

} catch (PDOException $e) {

    die("
        <h2>Erro no sistema:</h2>
        <p>" . $e->getMessage() . "</p>
    ");
}
?>