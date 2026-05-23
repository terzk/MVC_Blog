<?php
require_once 'Database.php';

/**
 * Handles database operations for the blog posts lifecycle (CRUD backend logic).
 */
class PostModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Retrieves all posts compiled with author and category details.
     
     */
    public function getAll() {
        $sql = "SELECT posts.*, users.name as author_name, categories.name as category_name 
                FROM posts 
                JOIN users ON posts.user_id = users.id 
                JOIN categories ON posts.category_id = categories.id 
                ORDER BY posts.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Fetches a single blog post along with author and category information by its ID.
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT posts.*, users.name as author_name, categories.name as category_name 
                                    FROM posts 
                                    JOIN users ON posts.user_id = users.id 
                                    JOIN categories ON posts.category_id = categories.id 
                                    WHERE posts.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Creates a new post entry in the database.
     */
    public function create($title, $content, $category_id, $user_id) {
        $stmt = $this->db->prepare("INSERT INTO posts (title, content, category_id, user_id, created_at) VALUES (?, ?, ?, ?, NOW())");
        return $stmt->execute([$title, $content, $category_id, $user_id]);
    }

    /**
     * Updates content details of an existing post record.
     */
    public function update($id, $title, $content, $category_id) {
        $stmt = $this->db->prepare("UPDATE posts SET title = ?, content = ?, category_id = ? WHERE id = ?");
        return $stmt->execute([$title, $content, $category_id, $id]);
    }

    /**
     * Removes a blog post from the database completely.
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id = ?");
        return $stmt->execute([$id]);
    }
}