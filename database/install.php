<?php
/**
 * Creates the database and tables. Never drops or overwrites anything.
 *   php database/install.php          tables and pass criteria only
 *   php database/install.php --demo   also adds fictional students and activities
 */
declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
date_default_timezone_set('Asia/Bangkok');
require __DIR__ . '/../ActivityTranscript/inc/db.php';

$name = at_config()['db_name'];
if (!preg_match('/^\w+$/', $name)) {
    exit("Invalid db_name\n");
}
$pdo = at_connect(false);
$pdo->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo->exec("USE `$name`");
if ($pdo->query('SHOW TABLES')->fetch()) {
    fwrite(STDERR, "Database `$name` already has tables; nothing was changed.\n");
    exit(1);
}
$sql = preg_replace('/^--.*$/m', '', file_get_contents(__DIR__ . '/schema.sql'));
foreach (array_filter(array_map('trim', preg_split('/;\s*(?:\r?\n|$)/', $sql))) as $statement) {
    $pdo->exec($statement);
}
echo "Created `$name`.\n";
if (in_array('--demo', $argv, true)) {
    require __DIR__ . '/demo.php';
    seed_demo($pdo);
    echo "Added demo data. The sign-in values are in database/demo.php.\n";
}
