<?php
require 'config.php';

// If not logged in → go to login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// Fetch posts
$posts = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");
?>
<h1>Welcome to Dashboard</h1>

<a href="create.php">Create New Post</a> |
<a href="logout.php">Logout</a>
<hr>

<?php while($p = mysqli_fetch_assoc($posts)): ?>
    <h3><?= $p['title'] ?></h3>
    <p><?= $p['content'] ?></p>

    <a href="edit.php?id=<?= $p['id'] ?>">Edit</a> |
    <a href="delete.php?id=<?= $p['id'] ?>">Delete</a>
    <hr>
<?php endwhile; ?>
