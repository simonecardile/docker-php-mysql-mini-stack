<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/user_repository.php';

if (!isPost()) {
    http_response_code(405);
    echo 'Method not allowed.';
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

if ($id > 0) {
    userDelete($id);
}

redirect('/users.php');
