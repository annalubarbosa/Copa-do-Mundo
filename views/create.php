<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Seleções de Futebol- Copa do Mundo </title>
</head>
<body>
    <h1>Seleções de Futebol da Copa do Mundo 2026</h1>
    <form method="POST" action="index.php?acao=salvar">
        <p>
            <label>Nome da Seleção</label>
            <input type="text" name="nome" required>
        </p>

        <p>
            <label>Grupo da Copa</label>
            <input type="text" name="grupo_copa" required>
        </p>

        <p>
            <label>Títulos Mundiais</label>
           <input type="number" name="titulos" required>
        </p>

        <button type="submit">Salvar Time da Seleção </button>
        <a href="index.php">Ir para a lista </a>


    </form>
    
</body>
</html>