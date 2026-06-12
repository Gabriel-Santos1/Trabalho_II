<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de usuário</title>
</head>

<body>
    <h1>Cadastro de usuário</h1>

    <form action="/cadastro" method="post">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="cpf">Cpf:</label>
        <input type="text" id="cpf" name="cpf" required><br><br>

        <select name="estado">
            <option value="MG">Minas Gerais</option>
            <option value="SP">São Paulo</option>
            <option value="RJ">Rio de Janeiro</option>
        </select>
        <br><br> 
        <select name="Cidade">
            <option value="MG">Rio vermelho</option>
            <option value="SP">Serra Azul</option>
            <option value="RJ">Curvelo</option>
        </select>
        <br><br> 

        <button type="submit">Cadastrar</button>

</body>

</html>