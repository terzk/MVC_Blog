<?php

/**
 * Core Database connection manager using the Singleton pattern.
 * Ensures a single PDO instance is shared across the application lifecycle.
 */
class Database {
    private static $instance = null;
    
   // Establishes or returns the existing PDO database connection.
   
    public static function getConnection() {
        if (self::$instance === null) {
            try {
                self::$instance = new PDO(
                    'mysql:host=localhost;dbname=mvc_blog;charset=utf8mb4', 
                    'root', 
                    ''
                );
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Connection error: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}