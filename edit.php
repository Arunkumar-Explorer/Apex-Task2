<?php
require 'config.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id <= 0){
    header("Location: index.php");
    exit;
}

$msg = '';
// When user submits update
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if($title === '' || $content === ''){
        $msg = 'Please fill title and content.';
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE posts SET title = ?, content = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssi", $title, $content, $id);
        if(mysqli_stmt_execute($stmt)){
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            $msg = "DB error: " . mysqli_error($conn);
        }
    }
}

// Load existing post for the form
$stmt = mysqli_prepare($conn, "SELECT title, content FROM posts WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $title, $content);
if(!mysqli_stmt_fetch($stmt)){
    mysqli_stmt_close($stmt);
    header("Location: index.php");
    exit;
}
mysqli_stmt_close($stmt);
?>
<!doctype html>
<html>
<head><title>Edit Post</title></head>
<body>
<?php if($msg) echo "<p style='color:red;'>".htmlspecialchars($msg)."</p>"; ?>
<h2>Edit Post</h2>
<form method="POST" action="">
    Title: <input name="title" value="<?= htmlspecialchars($title) ?>" required><br><br>
    Content:<br>
    <textarea name="content" rows="6" cols="60" required><?= htmlspecialchars($content) ?></textarea><br><br>
    <button type="submit">Update</button>
    <a href="index.php">Cancel</a>
</form>
</body>
</html>
