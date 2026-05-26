<form action="exclui.php" method="POST"
      onsubmit="return confirm('Tem certeza que deseja excluir este pet?');">

    <input type="hidden" name="id" value="<?= $pet['id'] ?>">

    <button 
        type="submit"
        style="
            background:#e74c3c;
            color:white;
            border:none;
            padding:8px 15px;
            border-radius:5px;
            cursor:pointer;
            font-weight:bold;
        "
    >
        🗑️ Excluir
    </button>

</form>