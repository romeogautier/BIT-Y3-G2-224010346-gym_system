<?php
class Database {
    private static $instance = null;
    public static function getConnection() {
        if (self::$instance == null) {
            try {
                // FIX 1: Changed 'port:3307' to 'port=3307'
                // FIX 2: You MUST put your actual MySQL password in the third parameter.
                // If you don't know it, try "root" or "admin".
                
                $dsn = "mysql:host=localhost;port=3307;dbname=gym_booking;charset=utf8";
                $username = "root"; 
                $password = ""; // <--- PUT YOUR REAL PASSWORD HERE. Try "root" if "" doesn't work.
                
                self::$instance = new PDO($dsn, $username, $password);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                die("DB Error: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}
?>