<?php

declare(strict_types=1);

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function isPost(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function userFormValidate(string $firstName, string $lastName, string $email): array
{
    $errors = [];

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

    return $errors;
}

function couponFormValidate(int $userId, string $code, string $amount, string $status): array
{
    $errors = [];

    if ($userId <= 0) {
        $errors[] = 'User is required.';
    }

    if ($code === '') {
        $errors[] = 'Code is required.';
    }

    if ($amount === '') {
        $errors[] = 'Amount is required.';
    }

    if ($amount !== '' && !is_numeric($amount)) {
        $errors[] = 'Amount must be numeric.';
    }

    $allowedStatuses = ['available', 'used', 'expired'];

    if (!in_array($status, $allowedStatuses, true)) {
        $errors[] = 'Status is invalid.';
    }

    return $errors;
}

function orderFormValidate(int $userId, ?int $couponId, string $orderNumber, string $total, string $status): array
{
    $errors = [];

    if ($userId <= 0) {
        $errors[] = 'User is required.';
    }

    if ($couponId !== null && $couponId <= 0) {
        $errors[] = 'Coupon is invalid.';
    }

    if ($orderNumber === '') {
        $errors[] = 'Order number is required.';
    }

    if ($total === '') {
        $errors[] = 'Total is required.';
    }

    if ($total !== '' && !is_numeric($total)) {
        $errors[] = 'Total must be numeric.';
    }

    $allowedStatuses = ['pending', 'paid', 'cancelled'];

    if (!in_array($status, $allowedStatuses, true)) {
        $errors[] = 'Status is invalid.';
    }

    return $errors;
}
