<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Usuários</title>
</head>
<body>
    
    <div class="container mt-5">

    <table class="table">
        <tr>
            <th>Nome</th>
            <th>CPF</th>
            <th>Estado</th>
            <th>Cidade</th>    
        </tr>

        <?php foreach ($users as $user) : ?>
            <tr>
                <td><?= esc($user['nome']) ?></td>
                <td><?= esc($user['cpf']) ?></td>
                <td><?= esc($user['estado']) ?></td>
                <td><?= esc($user['cidade']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>