<?php
$servidor = "localhost";
$usuario = "root";
$password = ""; // no hay contraseña
$base_datos = "engineer_db";

// Crear la conexión usando PDO para mayor seguridad
try {
    $conexion = new PDO("mysql:host=$servidor;dbname=$base_datos;charset=utf8mb4", $usuario, $password);
    // Habilitar excepciones para detectar errores rápido
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "¡Conexión exitosa!"; // Descomenta esta línea si quieres probar que conecta
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>