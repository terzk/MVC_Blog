<?php
require_once 'Database.php';

/**
 * Manages retrieval operations for blog post categories.
 */
class CategoryModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Fetches all registered categories sorted alphabetically.
     */
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}