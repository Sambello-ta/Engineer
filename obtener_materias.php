<?php
header('Content-Type: application/json; charset=utf-8');
include 'conexion.php';

try {
    $query = $conexion->query("SELECT * FROM materias");
    $materias = $query->fetchAll(PDO::FETCH_ASSOC);
    
    // Devolver los datos en formato JSON
    echo json_encode($materias);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>