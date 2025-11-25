<?php
require 'config.php'; // config.php handles session_start()

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';

    if ($u === '' || $p === '') {
        $error = "Please enter username and password.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, password FROM users WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $u);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $id, $hash);
        if (mysqli_stmt_fetch($stmt)) {
            if (password_verify($p, $hash)) {
                $_SESSION['user'] = $id;
                mysqli_stmt_close($stmt);
                header("Location: index.php");
                exit;
            } else {
                $error = "Invalid username or password.";
            }
        } else {
            $error = "Invalid username or password.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
<h2>Login</h2>
<?php if ($error): ?><p style="color:red;"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
<form method="POST" action="">
    Username: <input name="username" value=""><br><br>
    Password: <input type="password" name="password" value=""><br><br>
    <button type="submit">Login</button>
</form>
<p><a href="register.php">Create account</a></p>
</body>
</html>
