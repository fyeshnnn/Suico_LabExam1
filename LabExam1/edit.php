<?php
session_start();
require 'database.php';

if (!isset($_SESSION['user_email'])) {
    header('Location: login.php');
    exit;
}

if ($_SESSION['user_role'] !== 'admin') {
    header('Location: home.php');
    exit;
}

$errors = [];
$orig_id = $_GET['id'] ?? '';
if (!$orig_id) { 
    header('Location: home.php'); 
    exit; 
}

// fetch existing student
$stmt = $mysqli->prepare('SELECT id, first_name, middle_name, last_name, email, course FROM students WHERE id = ? LIMIT 1');
$stmt->bind_param('s', $orig_id);
$stmt->execute();
$res = $stmt->get_result();
$student = $res->fetch_assoc();
$stmt->close();

if (!$student) { 
    header('Location: home.php'); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_id = trim($_POST['id'] ?? '');
    $first  = trim($_POST['first_name'] ?? '');
    $middle = trim($_POST['middle_name'] ?? '');
    $last   = trim($_POST['last_name'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if (!$new_id || !$first || !$last || !$email) {
        $errors[] = 'Please fill required fields.';
    } else {
        $up = $mysqli->prepare('UPDATE students 
            SET id=?, first_name=?, middle_name=?, last_name=?, email=?, course=? 
            WHERE id=?');
        $up->bind_param('sssssss', $new_id, $first, $middle, $last, $email, $course, $orig_id);
        $ok1 = $up->execute();
        $up->close();

        $up2 = $mysqli->prepare('UPDATE users 
            SET id=?, first_name=?, middle_name=?, last_name=?, email=?, course=? 
            WHERE id=?');
        $up2->bind_param('sssssss', $new_id, $first, $middle, $last, $email, $course, $orig_id);
        $ok2 = $up2->execute();
        $up2->close();

        if ($ok1 && $ok2) {
            header('Location: home.php');
            exit;
        } else {
            $errors[] = 'Failed to update. The ID or email may already exist.';
        }
    }
}

$val = function($k) use ($student) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        return htmlspecialchars($_POST[$k] ?? '');
    }
    return htmlspecialchars($student[$k] ?? '');
};
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Student - Student Record</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="header">
    <div class="logo"><div class="mark">SR</div><h1>Edit Student</h1></div>
    <div><a href="home.php" class="btn-ghost">Back</a></div>
  </div>

  <div class="card">
    <?php if ($errors): ?>
      <div style="color:#7b2d2d;background:#fff0f0;padding:10px;border-radius:8px;margin-bottom:10px">
        <?php foreach($errors as $e) echo '<div>'.htmlspecialchars($e).'</div>'; ?>
      </div>
    <?php endif; ?>

    <form method="post" action="edit.php?id=<?php echo urlencode($orig_id); ?>">
      <div class="form-column">
        <label>ID *</label>
        <input type="text" name="id" value="<?php echo $val('id'); ?>">

        <label>First Name *</label>
        <input type="text" name="first_name" value="<?php echo $val('first_name'); ?>">

        <label>Middle Name</label>
        <input type="text" name="middle_name" value="<?php echo $val('middle_name'); ?>">

        <label>Last Name *</label>
        <input type="text" name="last_name" value="<?php echo $val('last_name'); ?>">

        <label>Email *</label>
        <input type="email" name="email" value="<?php echo $val('email'); ?>">

        <label>Course</label>
        <input type="text" name="course" value="<?php echo $val('course'); ?>">

        <button type="submit" style="margin-top:12px">Update</button>
      </div>
    </form>
  </div>

  <div class="footer">Suico LabExam1 — Student Record</div>
</div>
</body>
</html>
