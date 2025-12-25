<?php
session_start();
include 'conexao.php';


if (!isset($_SESSION['ativa']) || $_SESSION['ativa'] !== true) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="PT-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinica de estetica Silvana Quadros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #fff;
        }
        .carousel-container, .avaliacoes-container {
            width: 80%;
            margin: 4rem auto;
        }
        /* .carousel-container img{
            max-height: 50rem;
            object-fit: cover;
        } */
        .card-link {
            text-decoration: none;
            color: inherit;
        }
    </style>
</head>
<body>
    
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

    <main>

        <div class="carousel-container">
            <div id="carouselProcedimentos" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
                <div class="carousel-inner">
                    <?php for ($i = 1; $i <= 6; $i++): ?>
                        <div class="carousel-item <?= $i === 1 ? 'active' : '' ?>">
                            <img src="imagens/procedimento<?= $i ?>.jpg" class="d-block w-100" alt="Procedimento <?= $i ?>">
                        </div>
                    <?php endfor; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselProcedimentos" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselProcedimentos" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    
    
        <div class="container text-center mb-5">
            <div class="row">
                <div class="col-md-6">
                    <a href="agendamentos.php" class="card card-link shadow p-4">
                        <h4>Agende seu atendimento</h4>
                        <p>Garanta seu horário com nossas profissionais especializadas!</p>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="FAQ.php" class="card card-link shadow p-4">
                        <h4>Conheça nossos procedimentos</h4>
                        <p>Descubra todos os serviços oferecidos na clínica.</p>
                    </a>
                </div>
            </div>
        </div>
    
    
        <div class="avaliacoes-container">
            <h4 class="text-center mb-4">O que estão dizendo sobre nós ❤️</h4>
            <div id="carouselAvaliacoes" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php
                    $sql = "SELECT Nome, Comentario, Nota FROM avaliacoes ORDER BY data DESC LIMIT 10";
                    $result = $conn->query($sql);
                    $i = 0;
                    while ($row = $result->fetch_assoc()):
                    ?>
                        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                            <div class="card p-4 mx-auto" style="width: 60%;">
                                <h5 class="card-title"><?= htmlspecialchars($row['Nome']) ?></h5>
                                <p class="card-text">"<?= htmlspecialchars($row['Comentario']) ?>"</p>
                                <p class="text-warning">Nota: <?= $row['Nota'] ?>/5 ⭐</p>
                            </div>
                        </div>
                    <?php $i++; endwhile; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselAvaliacoes" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselAvaliacoes" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>


    </main>    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>
