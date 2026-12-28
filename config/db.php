<?php
$host   = getenv('POSTGRES_HOST');
$dbname = getenv('POSTGRES_DB');
$user   = getenv('POSTGRES_USER');
$pass   = getenv('POSTGRES_PASSWORD');

try {
    $pdo = new PDO(
        'pgsql:host=' . $host . ';dbname=' . $dbname . ';',
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die($e->getMessage());
}
