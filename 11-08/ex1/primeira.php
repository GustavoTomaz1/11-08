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
    ?>
    <br>
    <form action="salva.php">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome">
        <button type="submit">Enviar</button>
    </form>

    <?php
        if (isset($_POST['nome'])) {

            $nome = htmlspecialchars($_POST['nome']);
            echo "<h2>Olá, " . $nome . "!</h2>";
        }
    
    ?>

</body>
</html>