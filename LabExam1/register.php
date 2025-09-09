<?php
session_start();
require 'database.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? ''; // admin or student
    $id = trim($_POST['id'] ?? '');
    $first = trim($_POST['first_name'] ?? '');
    $middle = trim($_POST['middle_name'] ?? '');
    $last = trim($_POST['last_name'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($role === 'admin') {
    $roleVal = 'admin';
    $nullCourse = null;
    $ins = $mysqli->prepare('INSERT INTO users (id, first_name, middle_name, last_name, course, email, password, role) VALUES (?,?,?,?,?,?,?,?)');
    $ins->bind_param('ssssssss', $id, $first, $middle, $last, $nullCourse, $email, $hash, $roleVal);
} else {
    $roleVal = 'student';
    $ins = $mysqli->prepare('INSERT INTO users (id, first_name, middle_name, last_name, course, email, password, role) VALUES (?,?,?,?,?,?,?,?)');
    $ins->bind_param('ssssssss', $id, $first, $middle, $last, $course, $email, $hash, $roleVal);
}

    if (!$errors) {
        $stmt = $mysqli->prepare('SELECT email FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Email already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            if ($role === 'admin') {
                $ins = $mysqli->prepare('INSERT INTO users (first_name, middle_name, last_name, email, password, role) VALUES (?,?,?,?,?,?)');
                $roleVal = 'admin';
                $ins->bind_param('ssssss', $first, $middle, $last, $email, $hash, $roleVal);
            } else {
                $ins = $mysqli->prepare('INSERT INTO users (id, first_name, middle_name, last_name, course, email, password, role) VALUES (?,?,?,?,?,?,?,?)');
                $roleVal = 'student';
                $ins->bind_param('ssssssss', $id, $first, $middle, $last, $course, $email, $hash, $roleVal);
            }

            if ($ins->execute()) {
                if ($role === 'student') {
                    $ins2 = $mysqli->prepare('INSERT INTO students (id, first_name, middle_name, last_name, email, course) VALUES (?,?,?,?,?,?)');
                    $ins2->bind_param('ssssss', $id, $first, $middle, $last, $email, $course);
                    $ins2->execute();
                }

                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $first . ' ' . $last;
                $_SESSION['user_role'] = $role;

                header('Location: home.php');
                exit;
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - Student Record</title>
  <link rel="stylesheet" href="style.css">
  <script>
  function toggleFields() {
      let role = document.querySelector('select[name="role"]').value;
      document.getElementById('student-fields').style.display = (role === 'student') ? 'block' : 'none';
      document.getElementById('admin-fields').style.display = (role === 'admin') ? 'block' : 'none';
  }
  </script>
</head>
<body>
<div class="container">
  <div class="header">
    <div class="logo"><div class="mark">SR</div><h1>Student Record — Register</h1></div>
    <div><a href="login.php" class="btn-ghost">Login</a></div>
  </div>

  <div class="card">
    <?php if ($errors): ?>
      <div style="color:#7b2d2d;background:#fff0f0;padding:10px;border-radius:8px;margin-bottom:10px">
        <?php foreach($errors as $e) echo '<div>'.htmlspecialchars($e).'</div>'; ?>
      </div>
    <?php endif; ?>

    <form method="post" action="register.php">
      <div class="form-column">
        <label>Register As *</label>
        <select name="role" onchange="toggleFields()">
          <option value="">Select </option>
          <option value="student" <?php if(($_POST['role']??'')==='student') echo 'selected'; ?>>Student</option>
          <option value="admin" <?php if(($_POST['role']??'')==='admin') echo 'selected'; ?>>Admin</option>
        </select>

        <div id="student-fields" style="display:<?php echo (($_POST['role']??'')==='student')?'block':'none'; ?>">
          <label>ID *</label>
          <input type="text" name="id" value="<?php echo htmlspecialchars($_POST['id'] ?? ''); ?>">

          <label>Course</label>
          <input type="text" name="course" value="<?php echo htmlspecialchars($_POST['course'] ?? ''); ?>">
        </div>

        <div id="admin-fields" style="display:<?php echo (($_POST['role']??'')==='admin')?'block':'none'; ?>">

        </div>

        <label>First Name *</label>
        <input type="text" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">

        <label>Middle Name</label>
        <input type="text" name="middle_name" value="<?php echo htmlspecialchars($_POST['middle_name'] ?? ''); ?>">

        <label>Last Name *</label>
        <input type="text" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">

        <label>Email *</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">

        <label>Password *</label>
        <input type="password" name="password">

        <button type="submit" style="margin-top:12px">Register</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
