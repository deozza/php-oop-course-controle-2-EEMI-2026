<?php

namespace App\Src\Auth;

class Auth {
    public static function check(): bool {
        return Session::get('user_id') !== null;
    }

    public static function id(): ?int {
        $id = Session::get('user_id');
        return $id ? $id : null;
    }

    public static function login(int $userId): void {
        Session::set('user_id', $userId);
    }

    public static function logout(): void {
        Session::destroy();
    }

    public static function requireLogin(): void {
        if (!self::check()) {
            header('Location: /login.php');
            exit;
        }
    }
}