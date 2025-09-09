<?php
session_start();
require 'database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $errors[] = 'Please provide email and password.';
    } else {
        $stmt = $mysqli->prepare('SELECT first_name, last_name, password, role FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($first, $last, $hash, $role);
            $stmt->fetch();

            if (password_verify($password, $hash)) {
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $first . ' ' . $last;
                $_SESSION['user_role'] = $role;

                header('Location: home.php');
                exit;
            } else {
                $errors[] = 'Invalid credentials.';
            }
        } else {
            $errors[] = 'Invalid credentials.';
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - Student Record</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="header">
    <div class="logo"><div class="mark">SR</div><h1>Student Record — Login</h1></div>
    <div><a href="register.php" class="btn-ghost">Register</a></div>
  </div>

  <div class="card">
    <?php if ($errors): ?>
      <div style="color:#7b2d2d;background:#fff0f0;padding:10px;border-radius:8px;margin-bottom:10px">
        <?php foreach($errors as $e) echo '<div>'.htmlspecialchars($e).'</div>'; ?>
      </div>
    <?php endif; ?>

    <form method="post" action="login.php">
      <div class="form-column">
        <label>Email *</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">

        <label>Password *</label>
        <input type="password" name="password">

        <button type="submit" style="margin-top:12px">Login</button>
      </div>
    </form>
  </div>

  <div class="footer">Suico LabExam1 — Student Record</div>
</div>
</body>
</html>
