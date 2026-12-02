<?php

require_once __DIR__ . '/conexion.php';

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');

try {
    conectar()->query('SELECT id FROM materias LIMIT 1');
    echo "ok\n";
} catch (Throwable $error) {
    http_response_code(503);
    echo "Servicio no disponible\n";
}
