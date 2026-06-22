<?php

function kodaktuelDatabase(): ?PDO
{
    static $connection = null;

    if ($connection instanceof PDO) {
        return $connection;
    }

    $host = getenv('KODAKTUEL_DB_HOST') ?: '127.0.0.1';
    $port = getenv('KODAKTUEL_DB_PORT') ?: '5432';
    $database = getenv('KODAKTUEL_DB_DATABASE') ?: 'kodaktuel_workspace';
    $username = getenv('KODAKTUEL_DB_USERNAME') ?: 'kodaktuel_user';
    $password = getenv('KODAKTUEL_DB_PASSWORD') ?: '';

    try {
        $connection = new PDO(
            "pgsql:host={$host};port={$port};dbname={$database}",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 3,
            ],
        );

        return $connection;
    } catch (Throwable $exception) {
        error_log('Kod Aktuel database connection failed: '.$exception->getMessage());

        return null;
    }
}
