<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function orderAll(): array
{
    $statement = db()->query(
        'SELECT
            orders.id,
            orders.user_id,
            orders.coupon_id,
            orders.order_number,
            orders.total,
            orders.status,
            orders.created_at,
            orders.updated_at,
            users.first_name,
            users.last_name,
            users.email,
            coupons.code AS coupon_code
         FROM orders
         INNER JOIN users ON users.id = orders.user_id
         LEFT JOIN coupons ON coupons.id = orders.coupon_id
         ORDER BY orders.id DESC'
    );

    return $statement->fetchAll();
}

function orderCreate(int $userId, ?int $couponId, string $orderNumber, string $total, string $status): void
{
    $statement = db()->prepare(
        'INSERT INTO orders (user_id, coupon_id, order_number, total, status)
         VALUES (:user_id, :coupon_id, :order_number, :total, :status)'
    );

    $statement->execute([
        'user_id' => $userId,
        'coupon_id' => $couponId,
        'order_number' => $orderNumber,
        'total' => $total,
        'status' => $status,
    ]);
}
