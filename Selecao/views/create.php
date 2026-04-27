<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Seleções de Futebol- Copa do Mundo </title>   
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Seleções de Futebol da Copa do Mundo 2026</h1>
    <form method="POST" action="index.php?action=salvar" enctype="multipart/form-data">
        <p>
            <label>Nome da Seleção:</label>
            <input type="text" name="nome" required>
        </p>

        <p>
            <label>Grupo da Copa: </label>
            <input type="text" name="grupo" required>
        </p>

        <p>
            <label>Títulos Mundiais: </label>
            <input type="number" name="titulos" min="0" required>
        </p>

        <p>
            <label>Criado Em: </label>
            <input type="datetime-local" name="criado_em" value="<?= date('Y-m-d\TH:i') ?>">
            
        </p>
        
        <p>
            <label>Bandeira: </label>
            <input type="file" name="bandeira" id="selecaoSelect" accept="image/*" required >
            <small>JPG/PNG ate 2MB</small>
        </p>

        <button type="submit">Salvar Time da Seleção </button>
        <a href="index.php">Ir para a lista </a>


    </form>

    <script src="main.js"></script>

</body>
</html>