<?php
declare(strict_types=1);

function at_config(): array
{
    $sample = require __DIR__ . '/config.sample.php';
    $local = __DIR__ . '/config.php';
    return is_file($local) ? array_merge($sample, require $local) : $sample;
}

function at_connect(bool $withDatabase = true): PDO
{
    $c = at_config();
    $dsn = "mysql:host={$c['db_host']};port={$c['db_port']};charset=utf8mb4"
        . ($withDatabase ? ";dbname={$c['db_name']}" : '');
    return new PDO($dsn, $c['db_user'], $c['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '+07:00'",
    ]);
}

function db(): PDO
{
    static $pdo = null;
    return $pdo ??= at_connect();
}
