<?php
session_start();
require_once 'aluno.php';

$aluno = new Aluno(
    $_POST['nome'],
    $_POST['nascimento'],
    $_POST['curso'],
    $_POST['matricula']
);

$_SESSION['aluno'] = serialize($aluno);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dados Recebidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="alert alert-success">
        Dados do aluno cadastrados com sucesso!
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#alunoModal">
        Mostrar Dados
    </button>
    <a href="mostra.php" class="btn btn-secondary">Ver Card</a>
    <a href="mostra_idade.php" class="btn btn-info">Ver Idade</a>
</div>

<div class="modal fade" id="alunoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Dados do Aluno</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php
                $aluno = unserialize($_SESSION['aluno']);
                echo "<p><strong>Nome:</strong> {$aluno->nome}</p>";
                echo "<p><strong>Nascimento:</strong> {$aluno->nascimento}</p>";
                echo "<p><strong>Curso:</strong> {$aluno->curso}</p>";
                echo "<p><strong>Matrícula:</strong> {$aluno->matricula}</p>";
                ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>