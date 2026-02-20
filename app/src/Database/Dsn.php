<?php

namespace App\Src\Database;

class Dsn {
    const string DATABASE_CONFIG_PATH = __DIR__ . '/../../config/database.json';

    private string $host;
    private string $dbname;
    private int $port;
    private string $charset;
    private string $dsn;

    public function __construct() {
        $config = self::getConfig();

        $this->host = $config['host'];
        $this->dbname = $config['database'];
        $this->port = $config['port'];
        $this->charset = $config['charset'] ?? 'UTF8';
        $this->dsn = 'mysql:';
    }

    public function addHostToDsn(): self {
        $this->dsn .= "host=$this->host;";
        return $this;
    }

    public function addDbnameToDsn(): self {
        $this->dsn .= "dbname=$this->dbname;";
        return $this;
    }

    public function addPortToDsn(): self {
        $this->dsn .= "port=$this->port;";
        return $this;
    }

    public function addCharsetToDsn(): self {
        $this->dsn .= "charset=$this->charset;";
        return $this;
    }

    public function getDsn(): string {
        return $this->dsn;
    }

    private static function getConfig(): array {
        $file = file_get_contents(self::DATABASE_CONFIG_PATH);
        return json_decode($file, true);
    }
}