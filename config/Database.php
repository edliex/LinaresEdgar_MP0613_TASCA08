<?php
namespace App\Config;

use PDO;
use PDOException;
/**
 * Classe Database que gestiona la connexió a MySQL mitjançant PDO.
 */
class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    private string $host = 'localhost';
    private string $dbName = 'mini_mvc';
    private string $username = 'edgar';
    private string $password = 'assddd';

    /**
     * Constructor privat per evitar crear múltiples connexions.
     */
    private function __construct()
    {
        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset=utf8mb4";

        try {
            $this->connection = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die("Error de connexió a la base de dades: " . $e->getMessage());
        }
    }

    /**
     * Retorna l'única instància de Database.
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Retorna la connexió PDO.
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}