<?php
header('Content-Type: application/json; charset=utf-8');
include 'conexion.php';

try {
    $sql = "SELECT id, materia, tutor, semestre, horario, telefono, usuario_teams 
            FROM tutorias_ofrecidas 
            ORDER BY id DESC";
    $stmt = $conexion->query($sql);
    $tutorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($tutorias);
} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "error" => "Error al obtener tutorías: " . $e->getMessage()
    ]);
}
?>