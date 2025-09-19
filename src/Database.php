<?php
namespace App;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $pdo = null;

    public static function getConnection(string $path = __DIR__ . '/../../data/db.sqlite'): PDO
    {
        if (self::$pdo === null) {
            $dir = dirname($path);
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            $dsn = 'sqlite:' . $path;
            self::$pdo = new PDO($dsn);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return self::$pdo;
    }
}
