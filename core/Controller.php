<?php

class Controller {

    public function getJson() {
        return json_decode(file_get_contents('php://input'), true);
    }

    public function response($data, $code = 200) {
        http_response_code($code);
        echo json_encode($data);
    }

    public function error($message, $code) {
        http_response_code($code);
        echo json_encode([
            'status' => 'error',
            'message' => $message
        ]);
    }

    public function getBearerToken() {
        $headers = getallheaders();

        if (!isset($headers['Authorization'])) {
            return null;
        }

        if (preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
            return $matches[1];
        }

        return null;
    }

    public function validateToken() {
        $token = $this->getBearerToken();

        if (!$token) {
            $this->error('Unauthorized', 401);
            exit;
        }

        $parts = explode('.', $token);
        if (count($parts) !== 2) {
            $this->error('Invalid token', 401);
            exit;
        }

        [$payload, $signature] = $parts;
        $check = hash_hmac('sha256', $payload, JWT_SECRET);

        if(!hash_equals($check, $signature)) {
            $this->error('Invalid token', 401);
            exit;
        }

        return json_decode(base64_decode($payload), true);
    }
}