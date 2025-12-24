<?php
require_once __DIR__ . '/config.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($username === '' || strlen($username) < 3) {
        $errors[] = 'Username must be at least 3 characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if ($password !== $password_confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        // Check existing
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1');
        $stmt->execute([':username' => $username, ':email' => $email]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($existing) {
            $errors[] = 'Username or email already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (:username, :email, :password)');
            $insert->execute([':username' => $username, ':email' => $email, ':password' => $hash]);
            flash('success', 'Registration successful. You can now log in.');
            header('Location: login.php');
            exit;
        }
    }
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Sign Up</title>
  <link rel="stylesheet" href="/login/css/style.css">
  <style>/* small inline fallback */ body{font-family:Arial,Helvetica,sans-serif;padding:20px}</style>
</head>
<body>
  <h1>Create account</h1>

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

  <form method="post" action="signup.php">
    <label>Username<br><input type="text" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" required></label><br>
    <label>Email<br><input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required></label><br>
    <label>Password<br><input type="password" name="password" required></label><br>
    <label>Confirm Password<br><input type="password" name="password_confirm" required></label><br>
    <button type="submit">Sign up</button>
  </form>

  <p>Already registered? <a href="login.php">Log in</a></p>
</body>
</html>
