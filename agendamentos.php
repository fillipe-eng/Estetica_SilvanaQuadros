<?php
session_start();
include 'conexao.php';


if (!isset($_SESSION['ativa']) || $_SESSION['ativa'] !== true) {
    header("Location: login.php");
    exit();
}


$id_cliente = $_SESSION['id'];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $procedimento = $_POST['procedimento'];
    $data = $_POST['data'];
    $hora = $_POST['hora'];
    $servico_nome = '';


    $sql_proc = "SELECT NomeProcedimento FROM Procedimentos WHERE Idprocedimento = ?";
    $stmt_proc = $conn->prepare($sql_proc);
    $stmt_proc->bind_param("i", $procedimento);
    $stmt_proc->execute();
    $stmt_proc->bind_result($servico_nome);
    $stmt_proc->fetch();
    $stmt_proc->close();

  
    $sql_insert = "INSERT INTO Agendamentos (Id_Cliente, Id_Funcionaria, Data_Agendamento, Hora, Servico) VALUES (?, 1, ?, ?, ?)";
    $stmt = $conn->prepare($sql_insert);
    $stmt->bind_param("isss", $id_cliente, $data, $hora, $servico_nome);

    if ($stmt->execute()) {
        header("Location: avaliacoes.php");
        exit();
    } else {
        $erro = "Erro ao agendar serviço: " . $conn->error;
    }
}

$procedimentos = $conn->query("SELECT Idprocedimento, NomeProcedimento FROM Procedimentos");
?>

<!DOCTYPE html>
<html lang="PT-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinica de estetica Silvana Quadros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>


<body class="bg-light">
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
        <div class="container mt-5">
            <h2 class="mb-4 text-center">Agende seu atendimento</h2>
        
            <?php if (isset($erro)): ?>
                <div class="alert alert-danger"> <?= $erro ?> </div>
            <?php endif; ?>
        
            <form method="POST" class="bg-white p-4 shadow rounded">
                <div class="mb-3">
                    <label for="procedimento" class="form-label">Procedimento desejado:</label>
                    <select name="procedimento" id="procedimento" class="form-select" required>
                        <option value="">Selecione...</option>
                        <?php while ($row = $procedimentos->fetch_assoc()): ?>
                            <option value="<?= $row['Idprocedimento'] ?>"> <?= htmlspecialchars($row['NomeProcedimento']) ?> </option>
                        <?php endwhile; ?>
                    </select>
                </div>
        
                <div class="mb-3">
                    <label class="form-label">Profissional:</label>
                    <input type="text" class="form-control" value="Silvana Quadros" readonly>
                </div>
        
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Data:</label>
                        <input type="date" name="data" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Hora:</label>
                        <input type="time" name="hora" class="form-control" required>
                    </div>
                </div>
        
                <button type="submit" class="btn btn-danger w-100">Confirmar Agendamento</button>
            </form>
        
            <div class="text-center mt-4">
                <a href="avaliacoes.php" class="btn btn-outline-secondary">Deseja deixar uma avaliação?</a>
            </div>
        </div>

    </main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
