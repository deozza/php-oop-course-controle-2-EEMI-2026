<?php

namespace Api\Lib\Database;

// {
//     "host": "php-oop-exercice-db",
//     "user": "root",
//     "password": "password",
//     "database": "blog",
//     "port": 3306
// }

// mysql:host=localhost;port=3307;dbname=testdb

class Dsn
{
    const string DATABASE_CONFIG_FILE_URL = __DIR__.'/../../config/database.json';

    private string $host;
    private string $user;
    private string $password;
    private string $database;
    private int $port;
    private string $dsn;

    public function __construct()
    {
        $config = self::getConfig();
        $this->host = $config['host'];
        $this->user = $config['user'];
        $this->password = $config['password'];
        $this->database = $config['database'];
        $this->port = $config['port'];
        $this->dsn = "mysql:";
    }

    public function addHostToDsn(): self
    {
        $this->dsn .= "host=$this->host;";
        return $this;
    }

    public function addPortToDsn(): self
    {
        $this->dsn .= "port=$this->port;";
        return $this;
    }

    public function addDatabaseToDsn(): self
    {
        $this->dsn .= "dbname=$this->database;";
        return $this;
    }

    public function getHost(): string
    {
        return $this->host;
    }

    public function getUser(): string
    {
        return $this->user;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getDatabase(): string
    {
        return $this->database;
    }

    public function getPort(): int
    {
        return $this->port;
    }

    public static function getConfig(): array
    {
        $config = json_decode(file_get_contents(self::DATABASE_CONFIG_FILE_URL), true);
        return $config;
    }
}