<?php
header('Content-Type: application/json; charset=utf-8');
include 'conexion.php';

$tutor         = trim($_POST['tutor'] ?? '');
$materia       = trim($_POST['materia'] ?? '');
$semestre      = trim($_POST['semestre'] ?? '');
$horario       = trim($_POST['horario'] ?? '');
$telefono      = trim($_POST['telefono'] ?? '');
$usuario_teams = trim($_POST['usuario_teams'] ?? '');

if ($tutor === '' || $materia === '' || $semestre === '' || $horario === '' || $telefono === '' || $usuario_teams === '') {
    echo json_encode([
        "success" => false,
        "error" => "Faltan datos obligatorios (tutor, materia, semestre, horario, teléfono o usuario de Teams)."
    ]);
    exit;
}

try {
    $sql = "INSERT INTO tutorias_ofrecidas (materia, tutor, semestre, horario, telefono, usuario_teams) 
            VALUES (:materia, :tutor, :semestre, :horario, :telefono, :usuario_teams)";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':materia'       => $materia,
        ':tutor'         => $tutor,
        ':semestre'      => $semestre,
        ':horario'       => $horario,
        ':telefono'      => $telefono,
        ':usuario_teams' => $usuario_teams
    ]);

    echo json_encode([
        "success" => true,
        "id" => $conexion->lastInsertId(),
        "mensaje" => "¡Tutoría, horario y datos de contacto guardados en la base de datos!"
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "error" => "Error al guardar: " . $e->getMessage()
    ]);
}
?>