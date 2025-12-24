<?php
require_once __DIR__ . '/config.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? ''); // username or email
    $password = $_POST['password'] ?? '';

    if ($identifier === '' || $password === '') {
        $errors[] = 'Please provide your username/email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = :ident OR email = :ident LIMIT 1');
        $stmt->execute([':ident' => $identifier]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            // success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Invalid credentials.';
        }
    }
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Log In</title>
  <link rel="stylesheet" href="/login/css/style.css">
</head>
<body>
  <h1>Log in</h1>

  <?php if ($msg = flash('success')): ?>
    <div class="notice success"><?php echo htmlspecialchars($msg); ?></div>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <div class="notice error">
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?php echo htmlspecialchars($e); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="login.php">
    <label>Username or Email<br><input type="text" name="identifier" value="<?php echo htmlspecialchars($identifier ?? ''); ?>" required></label><br>
    <label>Password<br><input type="password" name="password" required></label><br>
    <button type="submit">Log in</button>
  </form>

  <p>Don't have an account? <a href="signup.php">Sign up</a></p>
</body>
</html>

