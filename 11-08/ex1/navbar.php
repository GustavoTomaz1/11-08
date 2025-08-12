<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Sessão PHP</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="primeira_sessao.php">Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="outra_pagina.php">Outra Página</a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <?php
                session_start();
                if (isset($_SESSION['nome'])) {
                    // Se o nome existe na sessão, exibe o nome do usuário
                    echo '<li class="nav-item">';
                    echo '<span class="navbar-text text-white">Olá, ' . $_SESSION['nome'] . '</span>';
                    echo '</li>';
                } else {
                    // Caso contrário, exibe o link para a página de login
                    echo '<li class="nav-item">';
                    echo '<a class="nav-link" href="primeira.php">Entrar</a>';
                    echo '</li>';
                }
                ?>
            </ul>
        </div>
    </div>
</nav>  

</body>
</html>