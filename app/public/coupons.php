<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/user_repository.php';
require_once __DIR__ . '/../src/coupon_repository.php';

$errors = [];
$users = userOptions();

if (isPost()) {
    $userId = (int) ($_POST['user_id'] ?? 0);
    $code = trim((string) ($_POST['code'] ?? ''));
    $amount = trim((string) ($_POST['amount'] ?? ''));
    $status = trim((string) ($_POST['status'] ?? 'available'));

    $errors = couponFormValidate($userId, $code, $amount, $status);

    if ($errors === []) {
        try {
            couponCreate($userId, $code, $amount, $status);
            redirect('/coupons.php');
        } catch (Throwable $e) {
            $errors[] = 'Unable to create coupon: ' . $e->getMessage();
        }
    }
}

$coupons = couponAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coupons</title>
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
            max-width: 1200px;
            margin-bottom: 24px;
        }
        form label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"],
        select {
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
    </style>
</head>
<body>
<div class="card">
    <h1>Coupons</h1>

    <div class="nav">
        <a href="/">Home</a>
        <a href="/users.php">Users</a>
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

    <form method="post" action="/coupons.php">
        <label for="user_id">User</label>
        <select id="user_id" name="user_id">
            <option value="">Select a user</option>
            <?php foreach ($users as $user): ?>
                <option
                    value="<?= h((string) $user['id']) ?>"
                    <?= ((string) ($user['id']) === (string) ($_POST['user_id'] ?? '')) ? 'selected' : '' ?>
                >
                    <?= h($user['first_name'] . ' ' . $user['last_name'] . ' (' . $user['email'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="code">Code</label>
        <input id="code" name="code" type="text" value="<?= h($_POST['code'] ?? '') ?>">

        <label for="amount">Amount</label>
        <input id="amount" name="amount" type="number" step="0.01" value="<?= h($_POST['amount'] ?? '') ?>">

        <label for="status">Status</label>
        <select id="status" name="status">
            <?php
            $statuses = ['available', 'used', 'expired'];
            $currentStatus = (string) ($_POST['status'] ?? 'available');
            ?>
            <?php foreach ($statuses as $status): ?>
                <option value="<?= h($status) ?>" <?= $status === $currentStatus ? 'selected' : '' ?>>
                    <?= h($status) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Create coupon</button>
    </form>
</div>

<div class="card">
    <h2>Coupon list</h2>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Code</th>
            <th>Amount</th>
            <th>Status</th>
            <th>User</th>
            <th>Email</th>
            <th>Created at</th>
            <th>Updated at</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($coupons as $coupon): ?>
            <tr>
                <td><?= h((string) $coupon['id']) ?></td>
                <td><?= h($coupon['code']) ?></td>
                <td><?= h((string) $coupon['amount']) ?></td>
                <td><?= h($coupon['status']) ?></td>
                <td><?= h($coupon['first_name'] . ' ' . $coupon['last_name']) ?></td>
                <td><?= h($coupon['email']) ?></td>
                <td><?= h($coupon['created_at']) ?></td>
                <td><?= h($coupon['updated_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
