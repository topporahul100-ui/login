<?php
require_once __DIR__ . '/config.php';
require_login();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard</title>
  <link rel="stylesheet" href="/login/css/style.css">
</head>
<body>
  <h1>Welcome</h1>
  <p>Hello, <?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>!</p>
  <p><a href="logout.php">Sign out</a></p>
</body>
</html>


