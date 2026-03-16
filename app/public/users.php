<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/helpers.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim((string) ($_POST['first_name'] ?? ''));
    $lastName = trim((string) ($_POST['last_name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));

    if ($firstName === '') {
        $errors[] = 'First name is required.';
    }

    if ($lastName === '') {
        $errors[] = 'Last name is required.';
    }

    if ($email === '') {
        $errors[] = 'Email is required.';
    }

    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Email format is invalid.';
    }

    if ($errors === []) {
        $statement = db()->prepare(
            'INSERT INTO users (first_name, last_name, email) VALUES (:first_name, :last_name, :email)'
        );

        $statement->execute([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
        ]);

        redirect('/users.php');
    }
}

$users = db()
    ->query('SELECT id, first_name, last_name, email, created_at FROM users ORDER BY id DESC')
    ->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users</title>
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
            max-width: 1100px;
            margin-bottom: 24px;
        }
        form label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="email"] {
            width: 100%;
            max-width: 500px;
            padding: 10px;
            margin-top: 6px;
        }
        button {
            margin-top: 16px;
            padding: 10px 16px;
            cursor: pointer;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .error {
            color: #b00020;
            margin-bottom: 12px;
        }
        .nav a {
            margin-right: 12px;
        }
    </style>
</head>
<body>
<div class="card">
    <h1>Users</h1>

    <div class="nav">
        <a href="/">Home</a>
        <a href="http://localhost:8081" target="_blank" rel="noreferrer">Adminer</a>
    </div>

    <?php if ($errors !== []): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= h($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="/users.php">
        <label for="first_name">First name</label>
        <input id="first_name" name="first_name" type="text" value="<?= h($_POST['first_name'] ?? '') ?>">

        <label for="last_name">Last name</label>
        <input id="last_name" name="last_name" type="text" value="<?= h($_POST['last_name'] ?? '') ?>">

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= h($_POST['email'] ?? '') ?>">

        <button type="submit">Create user</button>
    </form>
</div>

<div class="card">
    <h2>User list</h2>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>First name</th>
            <th>Last name</th>
            <th>Email</th>
            <th>Created at</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= h((string) $user['id']) ?></td>
                <td><?= h($user['first_name']) ?></td>
                <td><?= h($user['last_name']) ?></td>
                <td><?= h($user['email']) ?></td>
                <td><?= h($user['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
