<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Usa POST para guardar una tutoría.']);
    exit;
}

$limites = ['materia' => 100, 'tutor' => 100, 'semestre' => 50, 'horario' => 255, 'telefono' => 50, 'usuario_teams' => 255];
$datos = [];
foreach ($limites as $campo => $limite) {
    $valor = $_POST[$campo] ?? null;
    $valor = is_string($valor) ? trim($valor) : '';
    if (!preg_match('/^.{1,' . $limite . '}$/usD', $valor) || strpos($valor, "\0") !== false) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Completa todos los campos y respeta la longitud máxima.']);
        exit;
    }
    $datos[$campo] = $valor;
}

try {
    $conexion = conectar();
    $postgres = $conexion->getAttribute(PDO::ATTR_DRIVER_NAME) === 'pgsql';
    $sql = "INSERT INTO tutorias_ofrecidas (materia, tutor, semestre, horario, telefono, usuario_teams)
            VALUES (:materia, :tutor, :semestre, :horario, :telefono, :usuario_teams)";
    if ($postgres) {
        $sql .= ' RETURNING id';
    }
    $stmt = $conexion->prepare($sql);
    $stmt->execute($datos);
    $id = $postgres ? $stmt->fetchColumn() : $conexion->lastInsertId();

    echo json_encode([
        "success" => true,
        "id" => (string) $id,
        "mensaje" => "¡Tutoría, horario y datos de contacto guardados en la base de datos!"
    ]);
} catch (Throwable $error) {
    http_response_code(503);
    echo json_encode([
        "success" => false,
        "error" => "No se pudo guardar la tutoría. Inténtalo de nuevo."
    ]);
}
