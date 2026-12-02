<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/conexion.php';

try {
    $sql = "SELECT id, materia, tutor, semestre, horario, telefono, usuario_teams
            FROM tutorias_ofrecidas
            ORDER BY id DESC";
    $stmt = conectar()->query($sql);
    $tutorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($tutorias);
} catch (Throwable $error) {
    http_response_code(503);
    echo json_encode([
        "success" => false,
        "error" => "No se pudieron obtener las tutorías."
    ]);
}
