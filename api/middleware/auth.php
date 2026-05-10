<?php

require_once __DIR__ . '/../config/jwt.php';

function validateJWT() {

    global $JWT_SECRET;

    $headers = getallheaders();

    if (!isset($headers['Authorization'])) {

        http_response_code(401);

        echo json_encode([
            "success" => false,
            "message" => "Token requerido"
        ]);

        exit;
    }

    $token = str_replace(
        'Bearer ',
        '',
        $headers['Authorization']
    );

    try {

        return Firebase\JWT\JWT::decode(
            $token,
            new Firebase\JWT\Key(
                $JWT_SECRET,
                'HS256'
            )
        );

    } catch(Exception $e) {

        http_response_code(401);

        echo json_encode([
            "success" => false,
            "message" => "Token inválido"
        ]);

        exit;
    }
}
