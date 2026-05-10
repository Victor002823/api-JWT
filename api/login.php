<?php

header("Content-Type: application/json");

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/jwt.php';

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE email = ?"
);

$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {

    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "Usuario no encontrado"
    ]);

    exit;
}

if (!password_verify($password, $user['password'])) {

    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "Password incorrecto"
    ]);

    exit;
}

$payload = [
    "iat" => time(),
    "exp" => time() + $JWT_EXPIRE,
    "data" => [
        "id" => $user['id'],
        "email" => $user['email']
    ]
];

$jwt = Firebase\JWT\JWT::encode(
    $payload,
    $JWT_SECRET,
    'HS256'
);

echo json_encode([
    "success" => true,
    "token" => $jwt
]);
