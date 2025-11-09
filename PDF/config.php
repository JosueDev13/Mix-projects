<?php
$servername = "localhost";
$username = "root";
$password = ""; // Cadena vacía si no has establecido una contraseña
$dbname = "northwind";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
} else {
    echo "Conexión exitosa";
}
$conn->close();
?>
