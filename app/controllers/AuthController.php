<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/User.php';

class AuthController {

    private $base;

    public function __construct() {
        $this->base = new Controller();
    }

    public function apiLogin() {
        $input = $this->base->getJson();

        if (!isset($input['username'], $input['password'])) {
            $this->base->error('Username dan password wajib diisi', 400);
            return;
        }

        $userModel = new User();
        $user = $userModel->findByUsername($input['username']);

        if (!$user || !password_verify($input['password'], $user['password'])) {
            $this->base->error('Username atau password salah', 401);
            return;
        }

        $payload = base64_encode(json_encode([
            'user_id' => $user['user_id'],
            'username' => $user['username'],
            'role' => $user['role'],
            'time' => time()
        ]));

        $token = $payload . '.' . hash_hmac('sha256', $payload, JWT_SECRET);

        $this->base->response([
            'status' => 'success',
            'token' => $token
        ]);
    }
}