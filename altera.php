<?php
<?php
require_once 'conecta.php';
session_start();


// VERIFICA SE O USUÁRIO ESTÁ LOGADO
if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit;
}

// SALVAR ALTERAÇÕES

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validação dos dados
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $nome = trim($_POST['nome']);
    $raca = trim($_POST['raca']);
    $idade = filter_input(INPUT_POST, 'idade', FILTER_VALIDATE_INT);

    // Verifica se os dados são válidos
    if (!$id || empty($nome) || empty($raca) || $idade === false) {
        die("Dados inválidos.");
    }

    // Atualiza no banco
    $stmt = $pdo->prepare("
        UPDATE pets 
        SET nome = ?, raca = ?, idade = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $nome,
        $raca,
        $idade,
        $id
    ]);

    // Redireciona após salvar
    header("Location: relatorio.php?msg=alterado");
    exit;
}


// BUSCAR DADOS DO PET

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: relatorio.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM pets WHERE id = ?");
$stmt->execute([$id]);

$pet = $stmt->fetch(PDO::FETCH_ASSOC);

// Se não encontrar o pet
if (!$pet) {
    header("Location: relatorio.php");
    exit;
}

include_once 'header.php';
?>

<div class="container" style="max-width: 500px; margin:auto;">

    <h2>✏️ Alterar Dados do Pet</h2>

    <p>
        Edite as informações de 
        <strong><?= htmlspecialchars($pet['nome']) ?></strong>
    </p>

    <hr>

    <form method="POST">

        <input type="hidden" name="id" value="<?= $pet['id'] ?>">

        <!-- Nome -->
        <label><strong>Nome do Pet:</strong></label><br>

        <input 
            type="text" 
            name="nome"
            value="<?= htmlspecialchars($pet['nome']) ?>"
            required
            style="
                width:100%;
                padding:10px;
                margin:10px 0;
                border:1px solid #ccc;
                border-radius:6px;
            "
        >

        <!-- Raça -->
        <label><strong>Raça:</strong></label><br>

        <input 
            type="text" 
            name="raca"
            value="<?= htmlspecialchars($pet['raca']) ?>"
            required
            style="
                width:100%;
                padding:10px;
                margin:10px 0;
                border:1px solid #ccc;
                border-radius:6px;
            "
        >

        <!-- Idade -->
        <label><strong>Idade (anos):</strong></label><br>

        <input 
            type="number" 
            name="idade"
            value="<?= htmlspecialchars($pet['idade']) ?>"
            required
            style="
                width:100%;
                padding:10px;
                margin:10px 0;
                border:1px solid #ccc;
                border-radius:6px;
            "
        >

        <br>

        <!-- Botões -->
        <div style="display:flex; gap:10px;">

            <button 
                type="submit"
                style="
                    background:#27ae60;
                    color:white;
                    padding:10px 20px;
                    border:none;
                    border-radius:6px;
                    cursor:pointer;
                    font-weight:bold;
                "
            >
                ✅ Salvar Alterações
            </button>

            <a 
                href="relatorio.php"
                style="
                    background:#95a5a6;
                    color:white;
                    padding:10px 20px;
                    text-decoration:none;
                    border-radius:6px;
                    font-weight:bold;
                "
            >
                Cancelar
            </a>

        </div>

    </form>

</div>

<?php include_once 'footer.php'; ?>