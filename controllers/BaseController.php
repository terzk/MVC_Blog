<?php

/**
 * Main foundational controller providing shared utilities for rendering and security checks.
 */
class BaseController {
    
    /**
     * Renders a specific view template wrapped inside the global application layout.
     */
    protected function render($template, $data = []) {
        extract($data);
        ob_start();
        require_once "views/$template.php";
        $content = ob_get_clean();
        require_once "views/layout.php";
    }

    /**
     * Global middleware helper enforcing user session authentication.
     * Redirects to login page if unauthenticated.
     */
    protected function require_login() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash_error'] = "You must be logged in to access this page.";
            header("Location: index.php?action=login");
            exit;
        }
    }
}