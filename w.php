<?php
if (isset($_GET['user'])) {
    $user = $_GET['user'];
} else {
    header("Location: login.php");
    exit;
}
?>
<html>
<head><title>Welcome Page</title></head>
<body>
<h2 align="center">WELCOME PAGE</h2>
<h3 align="center">Welcome, <?php echo htmlspecialchars($user); ?>!</h3>
<p align="center"><a href="login.php">Logout</a></p>
</body>
</html>

