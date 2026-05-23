<?php
require_once 'models/Database.php';

try {
    $db = Database::getConnection();

    $categories = ['Technology', 'Travel', 'Cooking', 'Fashion'];
    $stmtCat = $db->prepare("INSERT IGNORE INTO categories (name) VALUES (?)");
    foreach ($categories as $cat) {
        $stmtCat->execute([$cat]);
    }

    $name = "Tarik";
    $email = "admin@blog.com";
    $password_plain = "secret123"; 
    $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

    $stmtCheck = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmtCheck->execute([$email]);
    
    if (!$stmtCheck->fetch()) {
        $stmtUser = $db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmtUser->execute([$name, $email, $password_hashed]);
        echo "<h3 style='color: green;'>Success: Database initialized successfully!</h3>";
        echo "<p>Test Account Credentials:<br>Email: <b>admin@blog.com</b><br>Password: <b>secret123</b></p>";
    } else {
        echo "<h3 style='color: orange;'>Database already seeded.</h3>";
    }

} catch (PDOException $e) {
    die("Initialization error: " . $e->getMessage());
}