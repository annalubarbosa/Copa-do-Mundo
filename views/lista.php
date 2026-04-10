<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Alunos - Sistema Escolar </title>
</head>
<body>
    <h1>Seleções Registradas 2026</h1>
    <p> <a href="index.php?action=novo"> + Cadastrar Seleção de Futebol</a></p>
    <table border="1">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Grupo da Copa</th>
                <th>Títulos Mundiais</th>
            </tr>
        </thead> 
        <tbody>
            <?php foreach($dados as $dado) : ?>
                <tr>
                    <td><?= htmlspecialchars($dado['nome']) ?> </td>
                    <td><?= htmlspecialchars($dado['grupo']) ?> </td>
                    <td><?= htmlspecialchars($dado['titulos']) ?> </td>
                    <td><?= htmlspecialchars($dado['criado_em']) ?> </td>

                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>
    
</body>
</html>