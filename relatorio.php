<?php

require_once 'conecta.php';

session_start();


// PROTEÇÃO DE LOGIN

if (!isset($_SESSION['logado'])) {

    header("Location: login.php");
    exit;
}

// Include somente após os headers
include_once 'header.php';

// BUSCA OS PETS DO USUÁRIO LOGADO

$id_dono = $_SESSION['id_usuario'];

$stmt = $pdo->prepare("
    SELECT * FROM pets
    WHERE id_usuario = ?
");

$stmt->execute([$id_dono]);

$meus_pets = $stmt->fetchAll();

?>

<div class="container">

    <h2>🐶 Meus Pets Cadastrados</h2>

    <p>
        Bem-vindo,
        <strong>
            <?= htmlspecialchars($_SESSION['user_nome']) ?>
        </strong>!
    </p>

    <table
        border="1"

        style="
            width:100%;
            border-collapse:collapse;
            background:white;
        "
    >

        <tr
            style="
                background:#2c3e50;
                color:white;
            "
        >

            <th style="padding:10px;">
                Nome do Pet
            </th>

            <th>Raça</th>

            <th>Idade</th>

            <th>Ações</th>

        </tr>

        <?php if (count($meus_pets) > 0): ?>

            <?php foreach ($meus_pets as $pet): ?>

                <tr style="text-align:center;">

                    <td style="padding:10px;">

                        <?= htmlspecialchars($pet['nome']) ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($pet['raca']) ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($pet['idade']) ?> anos

                    </td>

                    <td>

                        <div
                            style="
                                display:flex;
                                gap:5px;
                                justify-content:center;
                                flex-wrap:wrap;
                            "
                        >

                            <!-- EDITAR -->
                            <a
                                href="altera.php?id=<?= $pet['id'] ?>"

                                style="
                                    background:#3498db;
                                    color:white;
                                    padding:5px 10px;
                                    text-decoration:none;
                                    border-radius:3px;
                                    font-size:0.8rem;
                                "
                            >

                                ✏️ Editar

                            </a>

                            <!-- EXCLUIR PET -->
                            <form
                                action="exclui.php"
                                method="POST"

                                onsubmit="
                                    return confirm(
                                        'Excluir este pet?'
                                    );
                                "
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= $pet['id'] ?>"
                                >

                                <button
                                    type="submit"

                                    style="
                                        background:#e74c3c;
                                        color:white;
                                        border:none;
                                        padding:5px 10px;
                                        cursor:pointer;
                                        border-radius:3px;
                                        font-size:0.8rem;
                                    "
                                >

                                    ❌ Excluir

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>

                <td
                    colspan="4"

                    style="
                        text-align:center;
                        padding:20px;
                    "
                >

                    Nenhum pet cadastrado.

                </td>

            </tr>

        <?php endif; ?>

    </table>

    <br>

    <!-- NOVO PET -->
    <a
        href="insere.php"

        style="
            background:#27ae60;
            color:white;
            padding:10px 20px;
            text-decoration:none;
            border-radius:5px;
            display:inline-block;
            font-weight:bold;
        "
    >

        + Novo Pet

    </a>

    <!-- EXCLUIR CONTA -->
    <div
        style="
            margin-top:60px;
            padding:20px;
            border:1px solid #ffcccc;
            background:#fff5f5;
            border-radius:10px;
            text-align:center;
        "
    >

        <h3
            style="
                color:#c0392b;
                margin-top:0;
            "
        >

            ⚠️ Configurações da Conta

        </h3>

        <p
            style="
                color:#666;
                font-size:0.9rem;
            "
        >

            Deseja encerrar sua conta no DogsFood?

            <br>

            Ao excluir sua conta,
            todos os seus pets serão removidos
            permanentemente.

        </p>

        <form
            action="exclui.php"
            method="POST"

            onsubmit="
                return confirm(
                    'ATENÇÃO: Você tem certeza que deseja EXCLUIR SUA CONTA? Todos os seus pets cadastrados serão apagados e você será deslogado.'
                );
            "
        >

            <input
                type="hidden"
                name="excluir_conta"
                value="1"
            >

            <button
                type="submit"

                style="
                    background:transparent;
                    color:#e74c3c;
                    border:1px solid #e74c3c;
                    padding:8px 15px;
                    cursor:pointer;
                    border-radius:5px;
                    font-weight:bold;
                "
            >

                🗑️ Excluir Minha Conta

            </button>

        </form>

    </div>

</div>

<?php include_once 'footer.php'; ?>