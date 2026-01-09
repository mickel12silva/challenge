<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos</title>
</head>

<body>
    <form action="informacoes.php" method="post">

        <label for="number">Código</label>
        <input type="number" id="num" name="codigo">
        <br><br>
        <label for="produto">Produto</label>
        <input type="text" id="prod" name="produto">
        <br><br>
        <label for="date">Data da entrega</label>
        <input type="date" id="dat" name="data da entrega">
        <br><br>
        <label for="number">Quantidade</label>
        <input type="number" id="quant" name="quantidade">
        <br><br>
        <label for="date">Data de validade</label>
        <input type="date" id="dat2" name="data de validade">
        <br><br>
        <button type="submit">Enviar</button>

    </form>
</body>

</html>