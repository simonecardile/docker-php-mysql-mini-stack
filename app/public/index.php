<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/helpers.php';

$env = [
    'APP_ENV' => getenv('APP_ENV') ?: null,
    'APP_NAME' => getenv('APP_NAME') ?: null,
    'APP_URL' => getenv('APP_URL') ?: null,
    'MYSQL_HOST' => getenv('MYSQL_HOST') ?: null,
    'MYSQL_PORT' => getenv('MYSQL_PORT') ?: null,
    'MYSQL_DATABASE' => getenv('MYSQL_DATABASE') ?: null,
    'MYSQL_USER' => getenv('MYSQL_USER') ?: null,
];

$dbStatus = 'Not tested yet';

try {
    db();
    $dbStatus = 'Connection OK';
} catch (Throwable $e) {
    $dbStatus = 'Connection failed: ' . $e->getMessage();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= h($env['APP_NAME']) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f7f7f7;
            color: #222;
        }
        .card {
            background: #fff;
            border: 1px solid #ddd;
            padding: 24px;
            border-radius: 10px;
            max-width: 1000px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 16px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .ok {
            color: green;
            font-weight: bold;
        }
        .nav a {
            margin-right: 12px;
        }
    </style>
</head>
<body>
<div class="card">
    <h1><?= h($env['APP_NAME']) ?></h1>
    <p>This is the bootstrap page of the Docker PHP MySQL Mini Stack.</p>

    <div class="nav">
        <a href="/users.php">Users</a>
        <a href="/coupons.php">Coupons</a>
        <a href="/orders.php">Orders</a>
        <a href="http://localhost:8081" target="_blank" rel="noreferrer">Adminer</a>
        <a href="http://localhost:8025" target="_blank" rel="noreferrer">Mailpit</a>
    </div>

    <h2>Environment</h2>
    <table>
        <tbody>
        <?php foreach ($env as $key => $value): ?>
            <tr>
                <th><?= h($key) ?></th>
                <td><?= h($value) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Database</h2>
    <p class="ok"><?= h($dbStatus) ?></p>
</div>
</body>
</html>
