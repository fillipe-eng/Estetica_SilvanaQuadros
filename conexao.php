<?php
$servername = "localhost";
$username = "root";
$password = "Naotemsenha";
$database = "ESQ";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function login($conn){
    if(isset($_POST['acessar']) && !empty($_POST['email']) && !empty($_POST['senha'])){

        $email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
        $senha = sha1($_POST['senha']);

        $query = "SELECT * FROM Cliente WHERE Email = ? AND Senha = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ss", $email, $senha);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $return = mysqli_fetch_assoc($result);

        if ($return) {
            session_start();
            $_SESSION['nome'] = $return['Nome'];
            $_SESSION['id'] = $return['IdCliente'];
            $_SESSION['ativa'] = TRUE;
            $_SESSION['email'] = $return['Email'];
            header("Location: inicio.php");
            exit(); 
        } else {
            echo "<p style='color:red; text-align:center;'>E-mail ou senha incorretos!</p>";
        }
    } 
}
    

function logout(){
    session_start();
    session_unset();
    session_destroy();
    header("Location: login.php");
} ?>