<?php include_once 'header.php'; ?>

<div class="container" style="max-width: 450px;">
    <div style="text-align: center; margin-bottom: 20px;">
        <span style="font-size: 3rem;">📝</span>
        <h2 style="margin: 10px 0;">Criar Conta DogsFood</h2>
        <p style="color: #666;">Junte-se à revolução Pet Tech</p>
    </div>

    <form action="form.php" method="POST">
        <label style="font-weight: bold;">Nome Completo:</label>
        <input type="text" name="nome" required style="width:100%; margin: 10px 0; padding: 12px; border-radius: 5px; border: 1px solid #ccc; box-sizing: border-box;">
        
        <label style="font-weight: bold;">E-mail:</label>
        <input type="email" name="login" required style="width:100%; margin: 10px 0; padding: 12px; border-radius: 5px; border: 1px solid #ccc; box-sizing: border-box;">
        
        <label style="font-weight: bold;">Senha:</label>
        <input type="password" name="senha" required style="width:100%; margin: 10px 0; padding: 12px; border-radius: 5px; border: 1px solid #ccc; box-sizing: border-box;">
        
        <button type="submit" style="background: #27ae60; color: white; border: none; padding: 15px; cursor: pointer; width: 100%; font-weight: bold; border-radius: 5px; font-size: 1rem; margin-top: 10px;">
            Finalizar Cadastro
        </button>
    </form>
    
    <p style="margin-top: 20px; text-align: center;">
        Já possui uma conta? <a href="login.php" style="color: #2c3e50; font-weight: bold;">Entrar agora</a>
    </p>
</div>

<?php include_once 'footer.php'; ?>