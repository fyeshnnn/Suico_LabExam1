<?php
session_start();
require 'database.php';
if (!isset($_SESSION['user_email'])) {
    header('Location: login.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $first = trim($_POST['first_name'] ?? '');
    $middle = trim($_POST['middle_name'] ?? '');
    $last = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if (!$id || !$first || !$last || !$email) {
        $errors[] = 'Please fill the required fields.';
    } else {
        $stmt = $mysqli->prepare('INSERT INTO students (id, first_name, middle_name, last_name, email, course) VALUES (?,?,?,?,?,?)');
        $stmt->bind_param('ssssss', $id, $first, $middle, $last, $email, $course);
        if ($stmt->execute()) {
            header('Location: home.php');
            exit;
        } else {
            $errors[] = 'Failed to add student. Maybe the ID already exists.';
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add Student - Student Record</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="header">
    <div class="logo"><div class="mark">SR</div><h1>Add Student</h1></div>
    <div><a href="home.php" class="btn-ghost">Back</a></div>
  </div>

  <div class="card">
    <?php if ($errors): ?>
      <div style="color:#7b2d2d;background:#fff0f0;padding:10px;border-radius:8px;margin-bottom:10px">
        <?php foreach($errors as $e) echo '<div>'.htmlspecialchars($e).'</div>'; ?>
      </div>
    <?php endif; ?>

    <form method="post" action="add.php">
      <div class="form-column">
        <label>ID *</label>
        <input type="text" name="id" value="<?php echo htmlspecialchars($_POST['id'] ?? ''); ?>">

        <label>First Name *</label>
        <input type="text" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">

        <label>Middle Name</label>
        <input type="text" name="middle_name" value="<?php echo htmlspecialchars($_POST['middle_name'] ?? ''); ?>">

        <label>Last Name *</label>
        <input type="text" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">

        <label>Email *</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">

        <label>Course</label>
        <input type="text" name="course" value="<?php echo htmlspecialchars($_POST['course'] ?? ''); ?>">

        <button type="submit" style="margin-top:12px">Add Student</button>
      </div>
    </form>
  </div>

  <div class="footer">Suico — Student Record</div>
</div>
</body>
</html>
