<?php

namespace App\Src\Database;

class Credentials {
    const string DATABASE_CONFIG_PATH = __DIR__ . '/../../config/database.json';

    private string $user;
    private string $password;

    public function __construct() {
        $config = self::getConfig();
        $this->user = $config['user'];
        $this->password = $config['password'];
    }

    public function getUser(): string {
        return $this->user;
    }

    public function getPassword(): string {
        return $this->password;
    }

    private static function getConfig(): array {
        $file = file_get_contents(self::DATABASE_CONFIG_PATH);
        return json_decode($file, true);
    }
}