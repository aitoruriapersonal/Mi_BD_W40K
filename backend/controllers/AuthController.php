<?php

class AuthController {
    public function __construct(private readonly Usuario $usuarioModel) {}

    public function login(array $data): void {
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        if ($email === '' || $password === '') {
            json_response(['error' => 'Email y password son obligatorios'], 422);
            return;
        }

        $user = $this->usuarioModel->findByEmail($email);
        if (!$user || !(int) ($user['activo'] ?? 0)) {
            json_response(['error' => 'Credenciales inválidas'], 401);
            return;
        }

        if (!password_verify($password, $user['password_hash'])) {
            json_response(['error' => 'Credenciales inválidas'], 401);
            return;
        }

        $token = AuthMiddleware::generateToken([
            'sub' => (int) $user['id'],
            'email' => (string) $user['email'],
            'rol' => (string) $user['rol'],
        ]);

        unset($user['password_hash']);
        json_response(['token' => $token, 'user' => $user]);
    }
}
