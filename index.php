<?php
// --- Parámetros de conexión (XAMPP defaults) ---
$host = 'localhost';
$db   = 'gymtrackpro';
$user = 'root';
$pass = '';

// --- Conexión MySQLi orientada a objetos ---
$conn = new mysqli($host, $user, $pass, $db);

// --- Manejo de error de conexión ---
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

// --- Charset: importante para tildes y caracteres especiales ---
$conn->set_charset('utf8mb4');

// ... lógica de la página ...

$conn->close();
?>