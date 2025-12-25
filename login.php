<?php require_once "conexao.php";
if (isset($_POST['acessar'])) {
    login($conn);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Clínica Silvana Quadros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }
        .landing {
            background: linear-gradient(rgba(255,255,255,0.8), rgba(255,255,255,0.8)), url('https://images.unsplash.com/photo-1556228724-4c5d5201d774') center/cover no-repeat;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }
        .login-container {
            display: none;
            height: 100vh;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body>
    <div class="landing bg-secondary-subtle" id="landing" >
        <h1 class="mb-4 text-warning">Bem-vinda à Clínica de Estética Silvana Quadros</h1>
        <p class="lead mb-4">A clínica mais bem conceituada da região está pronta para te receber com carinho e excelência. <br> Cuide-se com quem entende de beleza e bem-estar.</p>
        <button class="btn btn-danger btn-lg" onclick="mostrarLogin()">Acessar meu espaço</button>
    </div>

    <div class="login-container d-flex" id="login">
        <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
            <h3 class="text-center mb-4">Login</h3>
            
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" name="senha" class="form-control" required>
                </div>
                <button type="submit" name="acessar" class="btn btn-danger w-100">Entrar</button>
            </form>
            <div class="mt-3 text-center">
                <small><a href="cadastro.php">Ainda não tem cadastro? Cadastre-se aqui</a></small>
            </div>
        </div>
    </div>

    <script>
        function mostrarLogin() {
            document.getElementById('landing').style.display = 'none';
            document.getElementById('login').style.display = 'flex';
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
