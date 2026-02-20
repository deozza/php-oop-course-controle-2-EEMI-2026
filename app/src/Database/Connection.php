<?php

namespace App\Src\Database;

use PDO;

class Connection {
    private PDO $pdo;

    public function __construct() {
        $dsn = (new Dsn())
            ->addHostToDsn()
            ->addDbnameToDsn()
            ->addPortToDsn()
            ->addCharsetToDsn()
            ->getDsn();

        $credentials = new Credentials();

        $this->pdo = new PDO($dsn, $credentials->getUser(), $credentials->getPassword());
    }

    public function getPdo(): PDO {
        return $this->pdo;
    }
}