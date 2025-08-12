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
   
    if(isset($_SESSION['nome'])){
   


    $nome = $_SESSION['nome'];
    
    echo "eae $nome";
    }else{
        echo "Não existe nome registrado";
    }
    ?>
</body>
</html>