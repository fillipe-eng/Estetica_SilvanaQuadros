<?php
include 'conexao.php';

$id = $_GET['id'];
$sql = "DELETE FROM Academia WHERE IdAcademia='$id'";

if ($conn->query($sql) === TRUE) {
    echo "Academia deletada com sucesso!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
?>
