<?php
require_once 'BaseController.php';
require_once 'models/UserModel.php';

/**
 * Manages user authentication flows including login, logout, and sign-up requests.
 */
class AuthController extends BaseController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    /**
     * Displays the login form view page.
     */
    public function login() {
        $this->render('auth/login');
    }

    /**
     * Validates credentials and logs the user in. Protects against CSRF.
     */
    public function authenticate() {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $_SESSION['flash_error'] = "Security validation failed. Invalid CSRF token.";
            header("Location: index.php?action=home");
            exit;
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['flash_success'] = "Welcome back, " . $user['name'] . "!";
            header("Location: index.php?action=home");
            exit;
        } else {
            $_SESSION['flash_error'] = "Invalid email or password.";
            header("Location: index.php?action=login");
            exit;
        }
    }

    /**
     * Displays the registration form view page.
     */
    public function register() {
        $this->render('auth/register');
    }

    /**
     * Processes registration data form inputs and triggers user database creation.
     */
    public function storeUser() {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $_SESSION['flash_error'] = "Security token mismatch.";
            header("Location: index.php?action=register");
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            $_SESSION['flash_error'] = "All fields are required.";
            header("Location: index.php?action=register");
            exit;
        }

        $existingUser = $this->userModel->findByEmail($email);
        if ($existingUser) {
            $_SESSION['flash_error'] = "This email address is already registered.";
            header("Location: index.php?action=register");
            exit;
        }

        $success = $this->userModel->createUser($name, $email, $password);

        if ($success) {
            $_SESSION['flash_success'] = "Account created successfully! Please log in.";
            header("Location: index.php?action=login");
            exit;
        } else {
            $_SESSION['flash_error'] = "An error occurred during registration.";
            header("Location: index.php?action=register");
            exit;
        }
    }

    /**
     * Destroys current session context to log out the user out cleanly.
     */
    public function logout() {
        session_destroy();
        session_start(); 
        $_SESSION['flash_success'] = "You have been logged out successfully.";
        header("Location: index.php?action=home");
        exit;
    }
}