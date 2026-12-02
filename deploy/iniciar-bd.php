<?php

require '/var/www/html/conexion.php';

try {
    if (!getenv('DATABASE_URL')) {
        throw new RuntimeException('Falta DATABASE_URL.');
    }

    $conexion = conectar();
    $esquema = file_get_contents(__DIR__ . '/postgresql.sql');
    if ($esquema === false) {
        throw new RuntimeException('No se pudo leer el esquema.');
    }

    $conexion->beginTransaction();
    $conexion->query('SELECT pg_advisory_xact_lock(872726139)');
    $conexion->exec($esquema);
    $conexion->commit();
    fwrite(STDOUT, "Base de datos de Engineer preparada.\n");
} catch (Throwable $error) {
    fwrite(STDERR, "No se pudo preparar la base de datos de Engineer. Revisa DATABASE_URL y los permisos.\n");
    exit(1);
}
