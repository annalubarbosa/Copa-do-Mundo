<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Dados da Seleção</title>
</head>
<body>
    <h1>Editar Dados </h1>

    <form method="POST" action='./views/index.php?action=atualizar'>
        <input type="hidden" name="id" value="<?= $aluno['id']?>">

        <p>
            Nome: <input type="text" name="nome" value="<?= safe($selecao['nome'])?>" required>
        </p>

        <p>
            Grupo da Copa: <input type="text" name="grupo_copa" value="<?= safe($selecao['grupo'])?>" required>
        </p>

        <p>
            Títulos Mundiais: <input type="number" name="titulos" value="<?= safe($selecao['titulos'])?>" required>
        </p>

        <button type="submit"> Salvar Alterações </button>

    </form>  
</body>
</html>