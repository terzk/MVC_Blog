<?php
// tests/test_user.php

require_once '../models/Database.php';
require_once '../models/UserModel.php';
require_once '../models/CategoryModel.php';
require_once '../models/PostModel.php';

echo "<h2>Running the tests ...</h2>";
echo "<hr>";

try {
    $userModel = new UserModel();

    // Test 1: Check unknown email handling
    $fakeUser = $userModel->findByEmail('nonexistent_email_12345@test.com');
    if ($fakeUser === false) {
        echo "<p style='color: green;'> <b>Test 1 (User):</b> Passed correctly.</p>";
    } else {
        echo "<p style='color: red;'> <b>Test 1 (User):</b> Failed.</p>";
    }

    // Test 2: Check seeded account retrieval
    $adminUser = $userModel->findByEmail('admin@blog.com');
    if ($adminUser && $adminUser['name'] === 'Tarik') {
        echo "<p style='color: green;'> <b>Test 2 (User):</b> Passed correctly.</p>";
    } else {
        echo "<p style='color: red;'> <b>Test 2 (User):</b> Failed.</p>";
    }

    $categoryModel = new CategoryModel();

    // Test 3: Check if categories exist and are loaded as an array
    $categories = $categoryModel->getAll();
    if (is_array($categories) && count($categories) > 0) {
        echo "<p style='color: green;'> <b>Test 3 (Category):</b> Passed correctly. (Found: " . count($categories) . " items).</p>";
    } else {
        echo "<p style='color: red;'> <b>Test 3 (Category):</b> Failed.</p>";
    }

    $postModel = new PostModel();

    // Test 4: Verify post collection structure type
    $posts = $postModel->getAll();
    if (is_array($posts)) {
        echo "<p style='color: green;'> <b>Test 4 (Post):</b> Passed correctly.</p>";
    } else {
        echo "<p style='color: red;'> <b>Test 4 (Post):</b> Failed.</p>";
    }

    // Test 5: Check non-existent post request handling
    $fakePost = $postModel->getById(99999);
    if ($fakePost === false) {
        echo "<p style='color: green;'> <b>Test 5 (Post):</b> Passed correctly.</p>";
    } else {
        echo "<p style='color: red;'> <b>Test 5 (Post):</b> Failed.</p>";
    }

} catch (Exception $e) {
    echo "<p style='color: red; font-weight: bold;'> Error: " . $e->getMessage() . "</p>";
}