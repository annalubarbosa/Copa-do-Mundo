<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container-dashboard">

        <h1>Resumo das Seleções </h1>
        
        <div class="resumo">
            <h2>Total de seleções: <strong><?= $resumo['total_selecoes'] ?></strong></h2>
            <h2>Total de títulos mundiais: <strong><?= $resumo['total_titulos'] ?></strong></h2>
        </div>

            <h2>Títulos por Grupo</h2>
            <table class="titulos_por_grupo">
                <thead>
                    <tr>
                            <th>Grupo</th>
                            <th>Total de Títulos</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($selecaoPorGrupo as $g): ?>
                        <tr>
                            <td><strong>Grupo <?= $g['grupo'] ?></strong></td>
                            <td><?= $g['total'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            

            </table>
              
        </div>

            <h2>Filtrar por Grupo</h2>
            <div class="filtros">
                <a href="index.php?action=dashboard">Todos os Grupos</a>
                <?php 
                $grupos = ['A','B','C','D','E','F','G','H','I','J','K','L'];
                foreach($grupos as $grupo): 
                ?>
                <a href="index.php?action=dashboard&grupo=<?= $grupo ?>">Grupo <?= $grupo ?></a>
                <?php endforeach; ?>
            </div>

            <?php if (!empty($selecoes)): ?>
                <h3>Seleções do Grupo <?= htmlspecialchars($grupoFiltro) ?></h3>
                <table class="titulos_por_grupo">

                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Grupo</th>
                            <th>Títulos</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($selecoes as $s): ?>
                            <tr>
                                <td><?= htmlspecialchars($s['nome']) ?></td>
                                <td><strong><?= $s['grupo'] ?></strong></td>
                                <td><?= $s['titulos'] ?></td>
                                <td>
                                    <a href="index.php?action=editar&id=<?= $s['id'] ?>" class="btn">Editar</a>
                                    <a href="index.php?action=jogadores&id=<?= $s['id'] ?>" class="btn">Elenco</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                 </table>
            <?php else: ?>
                <p><em>Selecione um grupo acima para ver as seleções.</em></p>
            <?php endif; ?>

            <a href="index.php" class="back-link">← Voltar para Seleções</a>
        </div>
        
    </div>
</body>
</html>