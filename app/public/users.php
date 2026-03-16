<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/user_repository.php';

$errors = [];

if (isPost()) {
    $firstName = trim((string) ($_POST['first_name'] ?? ''));
    $lastName = trim((string) ($_POST['last_name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));

    $errors = userFormValidate($firstName, $lastName, $email);

    if ($errors === []) {
        try {
            userCreate($firstName, $lastName, $email);
            redirect('/users.php');
        } catch (Throwable $e) {
            $errors[] = 'Unable to create user: ' . $e->getMessage();
        }
    }
}

$users = userAll();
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
            vertical-align: top;
        }
        .error {
            color: #b00020;
            margin-bottom: 12px;
        }
        .nav a {
            margin-right: 12px;
        }
        .actions a,
        .actions button {
            margin-right: 8px;
        }
        .actions form {
            display: inline;
        }
        .button-link {
            display: inline-block;
            padding: 8px 12px;
            border: 1px solid #999;
            background: #f3f3f3;
            color: #222;
            text-decoration: none;
        }
        .danger {
            background: #b00020;
            border: 1px solid #b00020;
            color: #fff;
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
            <th>Updated at</th>
            <th>Actions</th>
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
                <td><?= h($user['updated_at']) ?></td>
                <td class="actions">
                    <a class="button-link" href="/user-edit.php?id=<?= h((string) $user['id']) ?>">Edit</a>

                    <form method="post" action="/user-delete.php" onsubmit="return confirm('Delete this user?');">
                        <input type="hidden" name="id" value="<?= h((string) $user['id']) ?>">
                        <button class="danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
