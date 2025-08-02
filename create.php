<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user'])) header("Location: login.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO posts (title, content, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("ss", $_POST['title'], $_POST['content']);
    $stmt->execute();
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head><title>Create Post</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<div class="container">
    <h2>Create New Post</h2>
    <form method="POST" class="post-form">
        <input type="text" name="title" placeholder="Title" required>
        <textarea name="content" placeholder="Your content..." required></textarea>
        <button type="submit">Publish</button>
    </form>
</div>
</body>
</html>
