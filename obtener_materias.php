<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/conexion.php';

try {
    $query = conectar()->query('SELECT id, nombre_materia, semestre_sugerido FROM materias ORDER BY id');
    echo json_encode($query->fetchAll(PDO::FETCH_ASSOC));
} catch (Throwable $error) {
    http_response_code(503);
    echo json_encode(['error' => 'No se pudieron obtener las materias.']);
}
