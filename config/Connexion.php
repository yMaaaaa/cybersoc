<?php
class Connexion
{
    private static ?PDO $pdo = null;

    public static function getConnexion(): PDO{
        if (self::$pdo === null) {
            self::$pdo = new PDO('mysql:host=localhost;dbname=cybersoc;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        }
        return self::$pdo;
    }
}