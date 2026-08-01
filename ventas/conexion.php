<?php
$host = 'localhost';
$user = 'root'; // Se eliminó el 7 accidental
$password = '';
$db = 'taller_ventas';

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error){
    die("Error critico de conexion: " . $conn->connect_error);
}

// Corregido: set_charset (sin la "t" en el medio)
$conn->set_charset("utf8mb4");

// Comentamos el echo para que no ensucie tu diseño HTML
// echo "conexion exitosa"; 
?>