<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

        include 'navbar.php';

    $nome = $_GET['nome'];
    echo "Nome recebido: $nome";

    $_SESSION['nome'] = $nome;
    ?>
</body>
</html>