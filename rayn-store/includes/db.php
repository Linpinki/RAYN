<?php
function database(): ?PDO {
    static $pdo = false;
    if ($pdo !== false) return $pdo;
    $sqlitePath = getenv('RAYN_SQLITE_PATH');
    if ($sqlitePath !== false && $sqlitePath !== '') {
        $pdo = new PDO('sqlite:'.$sqlitePath, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON');
        return $pdo;
    }
    $host = getenv('RAYN_DB_HOST') ?: '127.0.0.1';
    $port = (int)(getenv('RAYN_DB_PORT') ?: 3306);
    $name = getenv('RAYN_DB_NAME') ?: 'rayn_store';
    $user = getenv('RAYN_DB_USER') ?: 'root';
    $pass = getenv('RAYN_DB_PASS') ?: '';
    try {
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    } catch (Throwable $e) { $pdo = null; }
    return $pdo;
}

