<?php
// Datos de conexión a MySQL
$host = "db";
$user = "root";
$password = "1234";
$database = "testdb";

// Intentar conexión
$conn = new mysqli($host, $user, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    die("Error conectando a MySQL: " . $conn->connect_error);
}

echo "<h1>Hola Mundo desde PHP + MySQL + Docker Compose</h1>";
echo "<p>Conexión a MySQL exitosa ✔️</p>";
?>
