<?php

namespace Api\Lib\Database;

class DatabaseLogin
{
    private \PDO | null $login;
    private string $user;
    private string $password;

    public function __construct(Dsn $dsn)
    {
        $this->user = $dsn->getUser();
        $this->password = $dsn->getPassword();
        $this->login = $this->connect($dsn);
    }

    private function connect(Dsn $dsn): \PDO
    {
        try {
            return new \PDO($dsn->addHostToDsn()->addPortToDsn()->addDatabaseToDsn()->getDsn(), $this->user, $this->password);
        } catch (\PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    public function getLogin(): \PDO
    {
        return $this->login;
    }

    public function deleteLogin(): void
    {
        $this->login = null;
    }
}