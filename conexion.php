<?php

function conectar(): PDO
{
    $opciones = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
    $url = getenv('DATABASE_URL');

    if ($url !== false && $url !== '') {
        $partes = parse_url($url);
        if (!$partes || !in_array($partes['scheme'] ?? '', ['postgres', 'postgresql'], true)
            || empty($partes['host']) || empty($partes['path']) || !isset($partes['user'])) {
            throw new RuntimeException('DATABASE_URL debe ser una URL de PostgreSQL válida.');
        }

        parse_str($partes['query'] ?? '', $parametros);
        $ssl = $parametros['sslmode'] ?? 'require';
        if (!in_array($ssl, ['disable', 'require', 'verify-full'], true)) {
            throw new RuntimeException('Modo TLS de PostgreSQL inválido.');
        }

        $host = $partes['host'];
        $puerto = $partes['port'] ?? 5432;
        $base = rawurldecode(ltrim($partes['path'], '/'));
        if (!preg_match('/^[a-zA-Z0-9.\-]+$/D', $host) || !preg_match('/^[a-zA-Z0-9_\-]+$/D', $base)) {
            throw new RuntimeException('Servidor o base de datos de PostgreSQL inválidos.');
        }
        $dsn = "pgsql:host=$host;port=$puerto;dbname=$base;sslmode=$ssl;connect_timeout=5";
        if ($ssl === 'verify-full') {
            $dsn .= ';sslrootcert=system';
        }

        return new PDO($dsn, rawurldecode($partes['user']), rawurldecode($partes['pass'] ?? ''), $opciones);
    }

    $host = getenv('DB_HOST') ?: 'localhost';
    $puerto = getenv('DB_PORT') ?: '3306';
    $base = getenv('DB_NAME') ?: 'engineer_db';
    $usuario = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASSWORD');

    return new PDO("mysql:host=$host;port=$puerto;dbname=$base;charset=utf8mb4", $usuario, $password === false ? '' : $password, $opciones);
}
