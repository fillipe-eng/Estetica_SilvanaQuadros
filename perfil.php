<?php session_start(); 
$seguranca = isset($_SESSION['ativa']) ? TRUE : header("location: login.php");
require_once "conexao.php";

$cliente_id = $_SESSION['id'];


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["atualizar_perfil"])) {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $senha = sha1($_POST["senha"], PASSWORD_DEFAULT);


    $stmt = $conn->prepare("UPDATE cliente SET Nome = ?, Email = ?, Senha = ? WHERE IdCliente = ?");
    $stmt->bind_param("sssi", $nome, $email, $senha, $cliente_id);
    $stmt->execute();
    $stmt->close();
}


$stmt = $conn->prepare("SELECT Nome, Email FROM cliente WHERE IdCliente = ?");
$stmt->bind_param("i", $cliente_id);
$stmt->execute();
$stmt->bind_result($nome, $email);
$stmt->fetch();
$stmt->close();


$historico = [];
$stmt = $conn->prepare("SELECT Data, Servico, Profissional FROM atendimentos WHERE Id_Cliente = ? ORDER BY Data DESC");
$stmt->bind_param("i", $cliente_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $historico[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="PT-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinica de estetica Silvana Quadros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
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

  <main>
      <div class="bg-light">
        <div class="container my-5">
          <h2 class="mb-4">Meu Perfil</h2>
      
          <div class="card mb-4 shadow-sm">
              <div class="card-header bg-dark text-warning">Editar Perfil</div>
              <div class="card-body">
                  <form method="POST">
                      <div class="mb-3">
                          <label class="form-label">Nome:</label>
                          <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($nome) ?>" required>
                      </div>
                      <div class="mb-3">
                          <label class="form-label">E-mail:</label>
                          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>" required>
                      </div>
                      <div class="mb-3">
                          <label class="form-label">Nova Senha:</label>
                          <input type="password" name="senha" class="form-control" required>
                      </div>
                      <button type="submit" name="atualizar_perfil" class="btn btn-danger">Salvar Alterações</button>
                  </form>
              </div>
          </div>



             
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-warning">Histórico de Procedimentos</div>
        <div class="card-body">
            <?php if (count($historico) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Data</th>
                                <th>Serviço</th>
                                <th>Profissional</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($historico as $atendimento): ?>
                                <tr>
                                    <td><?= date("d/m/Y", strtotime($atendimento["Data"])) ?></td>
                                    <td><?= htmlspecialchars($atendimento["Servico"]) ?></td>
                                    <td><?= htmlspecialchars($atendimento["Profissional"]) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted">Nenhum atendimento registrado.</p>
            <?php endif; ?>
        </div>
    </div>
  </div>
  </div>
</main>

<footer>
  
</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
      <?php }  ?>
</body>
</html>
