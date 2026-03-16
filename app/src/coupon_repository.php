<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function couponAll(): array
{
    $statement = db()->query(
        'SELECT
            coupons.id,
            coupons.user_id,
            coupons.code,
            coupons.amount,
            coupons.status,
            coupons.created_at,
            coupons.updated_at,
            users.first_name,
            users.last_name,
            users.email
         FROM coupons
         INNER JOIN users ON users.id = coupons.user_id
         ORDER BY coupons.id DESC'
    );

    return $statement->fetchAll();
}

function couponCreate(int $userId, string $code, string $amount, string $status): void
{
    $statement = db()->prepare(
        'INSERT INTO coupons (user_id, code, amount, status)
         VALUES (:user_id, :code, :amount, :status)'
    );

    $statement->execute([
        'user_id' => $userId,
        'code' => $code,
        'amount' => $amount,
        'status' => $status,
    ]);
}

function couponOptions(): array
{
    return db()
        ->query(
            'SELECT id, code, amount, status
             FROM coupons
             ORDER BY code, id'
        )
        ->fetchAll();
}
