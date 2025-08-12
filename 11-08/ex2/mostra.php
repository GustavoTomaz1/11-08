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
    <title>Dados do Aluno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h2>Dados do Aluno</h2>
        </div>
        <div class="card-body">
            <p class="card-text"><strong>Nome:</strong> <?php echo $aluno->nome; ?></p>
            <p class="card-text"><strong>Data de Nascimento:</strong> <?php echo $aluno->nascimento; ?></p>
            <p class="card-text"><strong>Curso:</strong> <?php echo $aluno->curso; ?></p>
            <p class="card-text"><strong>Matrícula:</strong> <?php echo $aluno->matricula; ?></p>
            <a href="mostra_idade.php" class="btn btn-primary">Ver Idade</a>
            <a href="sair.php" class="btn btn-danger">Sair</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>