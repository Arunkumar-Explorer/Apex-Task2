<?php
// show errors while debugging (remove when done)
ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);

require 'config.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$msg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if($title === '' || $content === ''){
        $msg = 'Please fill title and content.';
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO posts (title, content) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $title, $content);
        if(mysqli_stmt_execute($stmt)){
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            $msg = "DB error: ".mysqli_error($conn);
        }
    }
}
?>
<!doctype html>
<html>
<head><title>Create Post</title></head>
<body>
<?php if($msg) echo "<p style='color:red;'>".htmlspecialchars($msg)."</p>"; ?>
<h2>Create Post</h2>
<form method="POST" action="">
    Title: <input name="title" required><br><br>
    Content:<br>
    <textarea name="content" rows="6" cols="60" required></textarea><br><br>
    <button type="submit">Create</button>
</form>
</body>
</html>
