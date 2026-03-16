<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/user_repository.php';
require_once __DIR__ . '/../src/coupon_repository.php';
require_once __DIR__ . '/../src/order_repository.php';
require_once __DIR__ . '/../src/mailer.php';

$errors = [];
$users = userOptions();
$coupons = couponOptions();

$mailStatus = (string) ($_GET['mail'] ?? '');

if (isPost()) {
    $userId = (int) ($_POST['user_id'] ?? 0);

    $couponRaw = trim((string) ($_POST['coupon_id'] ?? ''));
    $couponId = $couponRaw === '' ? null : (int) $couponRaw;

    $orderNumber = trim((string) ($_POST['order_number'] ?? ''));
    $total = trim((string) ($_POST['total'] ?? ''));
    $status = trim((string) ($_POST['status'] ?? 'pending'));

    $errors = orderFormValidate($userId, $couponId, $orderNumber, $total, $status);

    if ($errors === []) {
        try {
            orderCreate($userId, $couponId, $orderNumber, $total, $status);

            $user = userFind($userId);

            if ($user !== null) {
                try {
                    sendOrderConfirmationEmail($user, $orderNumber, $total, $status);
                    redirect('/orders.php?mail=sent');
                } catch (Throwable $e) {
                    redirect('/orders.php?mail=failed');
                }
            }

            redirect('/orders.php');
        } catch (Throwable $e) {
            $errors[] = 'Unable to create order: ' . $e->getMessage();
        }
    }
}

$orders = orderAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orders</title>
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
            max-width: 1250px;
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
    <h1>Orders</h1>

    <div class="nav">
        <a href="/">Home</a>
        <a href="/users.php">Users</a>
        <a href="/coupons.php">Coupons</a>
        <a href="http://localhost:8081" target="_blank" rel="noreferrer">Adminer</a>
    </div>

    <?php if ($mailStatus === 'sent'): ?>
        <p style="color: green; font-weight: bold;">Order created and confirmation email sent.</p>
    <?php endif; ?>

    <?php if ($mailStatus === 'failed'): ?>
        <p style="color: #b00020; font-weight: bold;">Order created, but email sending failed.</p>
    <?php endif; ?>

    <?php if ($errors !== []): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= h($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="/orders.php">
        <label for="user_id">User</label>
        <select id="user_id" name="user_id">
            <option value="">Select a user</option>
            <?php foreach ($users as $user): ?>
                <option
                    value="<?= h((string) $user['id']) ?>"
                    <?= ((string) $user['id'] === (string) ($_POST['user_id'] ?? '')) ? 'selected' : '' ?>
                >
                    <?= h($user['first_name'] . ' ' . $user['last_name'] . ' (' . $user['email'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="coupon_id">Coupon (optional)</label>
        <select id="coupon_id" name="coupon_id">
            <option value="">No coupon</option>
            <?php foreach ($coupons as $coupon): ?>
                <option
                    value="<?= h((string) $coupon['id']) ?>"
                    <?= ((string) $coupon['id'] === (string) ($_POST['coupon_id'] ?? '')) ? 'selected' : '' ?>
                >
                    <?= h($coupon['code'] . ' - ' . $coupon['amount'] . ' - ' . $coupon['status']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="order_number">Order number</label>
        <input id="order_number" name="order_number" type="text" value="<?= h($_POST['order_number'] ?? '') ?>">

        <label for="total">Total</label>
        <input id="total" name="total" type="number" step="0.01" value="<?= h($_POST['total'] ?? '') ?>">

        <label for="status">Status</label>
        <select id="status" name="status">
            <?php
            $statuses = ['pending', 'paid', 'cancelled'];
            $currentStatus = (string) ($_POST['status'] ?? 'pending');
            ?>
            <?php foreach ($statuses as $status): ?>
                <option value="<?= h($status) ?>" <?= $status === $currentStatus ? 'selected' : '' ?>>
                    <?= h($status) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Create order</button>
    </form>
</div>

<div class="card">
    <h2>Order list</h2>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Order number</th>
            <th>Total</th>
            <th>Status</th>
            <th>User</th>
            <th>Email</th>
            <th>Coupon</th>
            <th>Created at</th>
            <th>Updated at</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= h((string) $order['id']) ?></td>
                <td><?= h($order['order_number']) ?></td>
                <td><?= h((string) $order['total']) ?></td>
                <td><?= h($order['status']) ?></td>
                <td><?= h($order['first_name'] . ' ' . $order['last_name']) ?></td>
                <td><?= h($order['email']) ?></td>
                <td><?= h($order['coupon_code'] !== null ? $order['coupon_code'] : '—') ?></td>
                <td><?= h($order['created_at']) ?></td>
                <td><?= h($order['updated_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
