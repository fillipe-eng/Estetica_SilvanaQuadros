<?php

include 'conexao.php';
session_start(); 
// $seguranca = isset($_SESSION['ativa']) ? TRUE : header("location: login.php");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = sha1($_POST['senha']);
 
    if (empty($nome) || empty($email) || empty($senha)) {
        echo "Todos os campos são obrigatórios.";
    } else {
        $sql = "INSERT INTO Cliente (Nome, Email, Senha) 
        VALUES ('$nome', '$email', '$senha')";

        if ($conn->query($sql) === TRUE) {
            echo "Cliente adicionado com sucesso!";
            header("Location: inicio.php");
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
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
            background: #f2f2f2;
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            margin-top: 80px;
        }
        .card {
            border: none;
            border-radius: 10px;
        }
    </style>

    <script>
        function validarFormulario() {
            var nome = document.forms["formulario"]["nome"].value;
            var email = document.forms["formulario"]["email"].value;
            var senha = document.forms["formulario"]["senha"].value;
        }
    </script>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
            <h3 class="text-center mb-4">Criar conta</h3>
            <?php if (isset($erro)) : ?>
                <div class="alert alert-danger"><?= $erro ?></div>
            <?php endif; ?>
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" onsubmit="return validarFormulario()">
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome completo</label>
                    <input type="text" name="nome" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" name="senha" class="form-control" required>
                </div>
                <button type="submit" name="cadastrar" class="btn btn-success w-100">Cadastrar</button>
            </form>
            <div class="mt-3 text-center">
                <small><a href="login.php">Já tem conta? Faça login</a></small>
            </div>
        </div>
    </div>
</body>
</html>
