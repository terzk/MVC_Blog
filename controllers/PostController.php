<?php
require_once 'BaseController.php';
require_once 'models/PostModel.php';
require_once 'models/CategoryModel.php';

/**
 * Handles complete lifecycle requests for blog posts (Listing, View, Creation, Edit, Delete).
 */
class PostController extends BaseController {
    private $postModel;
    private $categoryModel;

    public function __construct() {
        $this->postModel = new PostModel();
        $this->categoryModel = new CategoryModel();
    }

    /**
     * Compiles and displays all active posts on the application homepage view.
     */
    public function index() {
        $posts = $this->postModel->getAll();
        $this->render('posts/post_list', ['posts' => $posts]);
    }

    /**
     * Displays details of a single post selected via query parameter ID.
     */
    public function show() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: index.php?action=home");
            exit;
        }

        $post = $this->postModel->getById($id);
        if (!$post) {
            $_SESSION['flash_error'] = "Requested post could not be found.";
            header("Location: index.php?action=home");
            exit;
        }

        $this->render('posts/post_detail', ['post' => $post]);
    }

    /**
     * Renders creation form screen for new posts (restricted to logged-in users).
     */
    public function add() {
        $this->require_login();
        $categories = $this->categoryModel->getAll();
        $this->render('posts/post_form', ['categories' => $categories]);
    }

    /**
     * Validates and saves a newly submitted post payload into storage.
     */
    public function store() {
        $this->require_login();

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $_SESSION['flash_error'] = "Security check validation failure.";
            header("Location: index.php?action=post_add");
            exit;
        }

        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $category_id = $_POST['category_id'] ?? null;
        $user_id = $_SESSION['user_id'];

        if (empty($title) || empty($content) || empty($category_id)) {
            $_SESSION['flash_error'] = "All fields are required.";
            header("Location: index.php?action=post_add");
            exit;
        }

        $success = $this->postModel->create($title, $content, $category_id, $user_id);

        if ($success) {
            $_SESSION['flash_success'] = "Your post has been published successfully!";
            header("Location: index.php?action=home");
            exit;
        } else {
            $_SESSION['flash_error'] = "An error occurred while saving the post.";
            header("Location: index.php?action=post_add");
            exit;
        }
    }

    /**
     * Renders editing window form. Restricts access to original author only.
     */
    public function edit() {
        $this->require_login();
        $id = $_GET['id'] ?? null;
        $post = $this->postModel->getById($id);

        if (!$post || $post['user_id'] !== $_SESSION['user_id']) {
            $_SESSION['flash_error'] = "You are not authorized to edit this post.";
            header("Location: index.php?action=home");
            exit;
        }

        $categories = $this->categoryModel->getAll();
        $this->render('posts/post_form_edit', ['post' => $post, 'categories' => $categories]);
    }

    /**
     * Executes changes submittal validation for updated posts payloads.
     */
    public function update() {
        $this->require_login();
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $_SESSION['flash_error'] = "CSRF verification mismatch.";
            header("Location: index.php?action=home");
            exit;
        }

        $id = $_POST['id'] ?? null;
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $category_id = $_POST['category_id'] ?? null;

        $post = $this->postModel->getById($id);
        if (!$post || $post['user_id'] !== $_SESSION['user_id']) {
            $_SESSION['flash_error'] = "Unauthorized data modification attempt.";
            header("Location: index.php?action=home");
            exit;
        }

        $this->postModel->update($id, $title, $content, $category_id);
        $_SESSION['flash_success'] = "Post updated successfully!";
        header("Location: index.php?action=post_show&id=" . $id);
        exit;
    }

    /**
     * Deletes targeted post from backend storage after authorization and CSRF checks.
     */
    public function delete() {
        $this->require_login();

        //Verify the CSRF token 
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $_SESSION['flash_error'] = "CSRF verification mismatch on deletion request.";
            header("Location: index.php?action=home");
            exit;
        }

        $id = $_POST['id'] ?? null;
        $post = $this->postModel->getById($id);

        if (!$post || $post['user_id'] !== $_SESSION['user_id']) {
            $_SESSION['flash_error'] = "Unauthorized request restriction applied.";
            header("Location: index.php?action=home");
            exit;
        }

        $this->postModel->delete($id);
        $_SESSION['flash_success'] = "Post deleted successfully.";
        header("Location: index.php?action=home");
        exit;
    }
}