<?php
/** Base model: shared PDO connection to the MySQL database in XAMPP. */
abstract class Model
{
    private static ?PDO $pdo = null;

    protected function db(): PDO
    {
        if (!self::$pdo) {
            try {
                self::$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,   // real prepared statements + native int types
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '+06:00'",
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                exit('Database connection failed. Start MySQL in XAMPP and run database/install.php. (' . $e->getMessage() . ')');
            }
        }
        return self::$pdo;
    }

    protected function query(string $sql, array $params = []): PDOStatement
    {
        $st = $this->db()->prepare($sql);
        $st->execute($params);
        return $st;
    }
}
