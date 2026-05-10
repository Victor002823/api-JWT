<?php

header("Content-Type: application/json");

require_once __DIR__ . '/middleware/auth.php';

$user = validateJWT();

echo json_encode([
    "success" => true,
    "user" => $user
]);
