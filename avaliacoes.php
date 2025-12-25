<?php

include 'conexao.php';
session_start(); 
$seguranca = isset($_SESSION['ativa']) ? TRUE : header("location: login.php");


$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST['nome']);
    $nota = (int)$_POST['nota'];
    $comentario = htmlspecialchars($_POST['comentario']);

    if ($nome && $nota && $comentario) {
        $stmt = $conn->prepare("INSERT INTO avaliacoes (nome, nota, comentario) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $nome, $nota, $comentario);
        $stmt->execute();
        $msg = "Avaliação enviada com sucesso!";
        $stmt->close();
    } else {
        $msg = "Por favor, preencha todos os campos.";
    }
}



$todas = $conn->query("SELECT * FROM avaliacoes ORDER BY data DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinica de estetica Silvana Quadros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
    
<body class="bg-light">
  <?php
    if ($seguranca) {
    ?>
    <header>
      <nav class="navbar navbar-expand-lg navbar-dark bg-dark  data-bs-theme="dark"  mb-4">
        <div class="container">
          <a class="navbar-brand link-warning link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="inicio.php">Silvana Quadros</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item">
                <a class="nav-link link-warning link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="inicio.php">Início</a>
              </li>
              <li class="nav-item">
                <a class="nav-link link-warning link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="perfil.php">Perfil</a>
              </li>
              <li class="nav-item">
                <a class="nav-link link-warning link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" aria-current="page" href="FAQ.php">Informações</a>
              </li>
              <li class="nav-item">
                <a class="nav-link link-warning link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="agendamentos.php">Agendar</a>
              </li>
              <li class="nav-item">
                <a class="nav-link link-warning link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="sair.php">Sair</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>  
  </header>

<div class="container py-5">
    <h1 class="mb-4">Nos Avalie</h1>

    <?php if ($msg): ?>
        <div class="alert alert-info"><?= $msg ?></div>
    <?php endif; ?>


    <form method="post" class="card p-4 mb-5 shadow-sm">
        <div class="mb-3">
            <label for="nome" class="form-label">Seu nome:</label>
            <input type="text" name="nome" id="nome" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="nota" class="form-label">Nota (1 a 5):</label>
            <select name="nota" id="nota" class="form-select" required>
                <option value="">Selecione</option>
                <?php for ($i=5; $i>=1; $i--): ?>
                    <option value="<?= $i ?>"><?= $i ?> estrela<?= $i > 1 ? 's' : '' ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="comentario" class="form-label">Comentário:</label>
            <textarea name="comentario" id="comentario" class="form-control" required></textarea>
        </div>
        <button class="btn btn-danger">Enviar Avaliação</button>
    </form>

   
    
    <h2>Todas as Avaliações</h2>
    <?php while ($row = $todas->fetch_assoc()): ?>
        <div class="card p-3 mb-3 shadow-sm">
            <h5><?= htmlspecialchars($row['nome']) ?> - <?= $row['nota'] ?>⭐</h5>
            <p><?= nl2br(htmlspecialchars($row['comentario'])) ?></p>
            <small class="text-muted"><?= date('d/m/Y H:i', strtotime($row['data'])) ?></small>
        </div>
    <?php endwhile; ?>

</div>
 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <?php }  ?> 
</body>
</html>
