<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$JWT_SECRET = "jwt_super_secret_key_for_termux_mobile_server_2026_secure";
$JWT_EXPIRE = 3600;
