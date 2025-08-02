<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user'])) header("Location: login.php");

$id = $_GET['id'];
$post = $conn->query("SELECT * FROM posts WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
    $stmt->bind_param("ssi", $_POST['title'], $_POST['content'], $id);
    $stmt->execute();
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit Post</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<div class="container">
    <h2>Edit Post</h2>
    <form method="POST" class="post-form">
        <input type="text" name="title" value="<?= $post['title'] ?>" required>
        <textarea name="content" required><?= $post['content'] ?></textarea>
        <button type="submit">Update</button>
    </form>
</div>
</body>
</html>
