<?php
require_once 'conecta.php';
include_once 'header.php';

// Inicializa o carrinho se não existir
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// 2. LÓGICA DE ADIÇÃO (Evita duplicar ao dar F5)
if (isset($_GET['add'])) {
    $_SESSION['carrinho'][] = [
        "nome" => "Alimentador Inteligente DogsFood",
        "preco" => 299.00
    ];
    // Redireciona para o próprio carrinho.php 
    header("Location: carrinho.php");
    exit;
}

// LÓGICA DE ESVAZIAR TUDO
if (isset($_GET['esvaziar'])) {
    unset($_SESSION['carrinho']);
    header("Location: carrinho.php");
    exit;
}

// LÓGICA DE EXCLUSÃO SELETIVA 
if (isset($_POST['excluir_selecionados']) && isset($_POST['remover'])) {
    foreach ($_POST['remover'] as $indice) {
        unset($_SESSION['carrinho'][$indice]);
    }
    // Reorganiza os índices (0, 1, 2...) para não dar erro na próxima exclusão
    $_SESSION['carrinho'] = array_values($_SESSION['carrinho']);
    header("Location: carrinho.php");
    exit;
}
?>

<div class="container">
    <h2 style="color: #2c3e50;">🛒 Seu Carrinho de Compras</h2>

    <?php if (empty($_SESSION['carrinho'])): ?>
        <div style="text-align: center; padding: 40px;">
            <p style="font-size: 1.2rem; color: #7f8c8d;">Seu carrinho está vazio.</p>
            <a href="index.php" style="background: #2c3e50; color: white; padding: 10px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;">
                ← Voltar para a loja
            </a>
        </div>
    <?php else: ?>
        
        <form method="POST">
            <table style="width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <tr style="background: #f8f9fa; text-align: left; border-bottom: 2px solid #eee;">
                    <th style="padding: 15px; width: 50px;">Sel.</th>
                    <th style="padding: 15px;">Produto</th>
                    <th style="padding: 15px;">Preço</th>
                </tr>
                
                <?php 
                $total = 0;
                foreach ($_SESSION['carrinho'] as $indice => $item): 
                    $total += $item['preco'];
                ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 15px; text-align: center;">
                        <input type="checkbox" name="remover[]" value="<?= $indice ?>" style="transform: scale(1.3);">
                    </td>
                    <td style="padding: 15px; font-weight: 500;"><?= $item['nome'] ?></td>
                    <td style="padding: 15px;">R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>

                <tr style="background: #fcfcfc;">
                    <td></td>
                    <td style="padding: 20px 15px; font-weight: bold; font-size: 1.3rem; text-align: right;">Total:</td>
                    <td style="padding: 20px 15px; font-weight: bold; font-size: 1.3rem; color: #27ae60;">
                        R$ <?= number_format($total, 2, ',', '.') ?>
                    </td>
                </tr>
            </table>

            <div style="margin-top: 30px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                
                <button type="submit" name="excluir_selecionados" style="background: #e74c3c; color: white; padding: 12px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; display: flex; align-items: center; gap: 8px;">
                    🗑️ Excluir Selecionados
                </button>

                <a href="carrinho.php?esvaziar=1" onclick="return confirm('Deseja limpar todo o carrinho?')" style="background: #95a5a6; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">
                    🚫 Esvaziar Tudo
                </a>

                <a href="index.php" style="color: #2c3e50; font-weight: bold; text-decoration: none; margin-left: 10px;">
                    + Continuar Comprando
                </a>

                <button type="button" onclick="alert('Sistema de pagamento em manutenção!')" style="background: #27ae60; color: white; padding: 15px 30px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 1.1rem; margin-left: auto; box-shadow: 0 4px 10px rgba(39, 174, 96, 0.3);">
                    ✅ Finalizar Compra
                </button>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include_once 'footer.php'; ?>