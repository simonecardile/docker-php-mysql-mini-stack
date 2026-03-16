<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function userAll(): array
{
    return db()
        ->query('SELECT id, first_name, last_name, email, created_at, updated_at FROM users ORDER BY id DESC')
        ->fetchAll();
}

function userFind(int $id): ?array
{
    $statement = db()->prepare(
        'SELECT id, first_name, last_name, email, created_at, updated_at
         FROM users
         WHERE id = :id
         LIMIT 1'
    );

    $statement->execute(['id' => $id]);

    $user = $statement->fetch();

    return $user === false ? null : $user;
}

function userCreate(string $firstName, string $lastName, string $email): void
{
    $statement = db()->prepare(
        'INSERT INTO users (first_name, last_name, email)
         VALUES (:first_name, :last_name, :email)'
    );

    $statement->execute([
        'first_name' => $firstName,
        'last_name' => $lastName,
        'email' => $email,
    ]);
}

function userUpdate(int $id, string $firstName, string $lastName, string $email): void
{
    $statement = db()->prepare(
        'UPDATE users
         SET first_name = :first_name,
             last_name = :last_name,
             email = :email
         WHERE id = :id'
    );

    $statement->execute([
        'id' => $id,
        'first_name' => $firstName,
        'last_name' => $lastName,
        'email' => $email,
    ]);
}

function userDelete(int $id): void
{
    $statement = db()->prepare('DELETE FROM users WHERE id = :id');
    $statement->execute(['id' => $id]);
}

function userOptions(): array
{
    return db()
        ->query('SELECT id, first_name, last_name, email FROM users ORDER BY first_name, last_name, id')
        ->fetchAll();
}
