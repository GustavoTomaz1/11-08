<?php
session_start();
require_once 'aluno.php';

if (!isset($_SESSION['aluno'])) {
    header('Location: formulario.php');
    exit;
}

$aluno = unserialize($_SESSION['aluno']);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idade do Aluno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="alert alert-info">
        <h2><?php echo "{$aluno->nome}, {$aluno->idade()} anos"; ?></h2>
    </div>
    <a href="mostra.php" class="btn btn-secondary">Voltar</a>
    <a href="sair.php" class="btn btn-danger">Sair</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>