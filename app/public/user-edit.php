<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/user_repository.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$user = userFind($id);

if ($user === null) {
    http_response_code(404);
    echo 'User not found.';
    exit;
}

$errors = [];

if (isPost()) {
    $firstName = trim((string) ($_POST['first_name'] ?? ''));
    $lastName = trim((string) ($_POST['last_name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));

    $errors = userFormValidate($firstName, $lastName, $email);

    if ($errors === []) {
        try {
            userUpdate($id, $firstName, $lastName, $email);
            redirect('/users.php');
        } catch (Throwable $e) {
            $errors[] = 'Unable to update user: ' . $e->getMessage();
        }
    }

    $user['first_name'] = $firstName;
    $user['last_name'] = $lastName;
    $user['email'] = $email;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit user</title>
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
            max-width: 800px;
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
        .nav a {
            margin-right: 12px;
        }
        .error {
            color: #b00020;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
<div class="card">
    <h1>Edit user #<?= h((string) $user['id']) ?></h1>

    <div class="nav">
        <a href="/users.php">Back to users</a>
        <a href="/">Home</a>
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

    <form method="post" action="/user-edit.php">
        <input type="hidden" name="id" value="<?= h((string) $user['id']) ?>">

        <label for="first_name">First name</label>
        <input id="first_name" name="first_name" type="text" value="<?= h($user['first_name']) ?>">

        <label for="last_name">Last name</label>
        <input id="last_name" name="last_name" type="text" value="<?= h($user['last_name']) ?>">

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= h($user['email']) ?>">

        <button type="submit">Save changes</button>
    </form>
</div>
</body>
</html>
