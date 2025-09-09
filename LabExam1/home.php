<?php
session_start();
require 'database.php';

if (!isset($_SESSION['user_email'])) {
    header('Location: login.php');
    exit;
}
$search = trim($_GET['search'] ?? '');
if ($search) {
    $like = "%{$search}%";
    $stmt = $mysqli->prepare('SELECT id, first_name, middle_name, last_name, email, course FROM students WHERE id LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR email LIKE ? ORDER BY created_at DESC');
    $stmt->bind_param('ssss', $like, $like, $like, $like);
} else {
    $stmt = $mysqli->prepare('SELECT id, first_name, middle_name, last_name, email, course FROM students ORDER BY created_at DESC');
}
$stmt->execute();
$res = $stmt->get_result();
$students = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Home - Student Record</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="header">
    <div class="logo"><div class="mark">SR</div><h1>Student Record — Home</h1></div>
    <div>
      <span style="color:var(--muted)">Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
      &nbsp; <a href="logout.php" class="btn-ghost">Logout</a>
    </div>
  </div>

  <div class="card">
    <div class="topbar">
  <div><strong>Students List</strong></div>
  <div class="search">
    <form method="get" action="home.php" style="display:flex;gap:8px">
      <input type="text" name="search" placeholder="Search by name, id or email" value="<?php echo htmlspecialchars($search); ?>">
      <button type="submit">Search</button>
    </form>

    <?php if ($_SESSION['user_role'] === 'admin'): ?>
    <div style="margin-left:10px"><a href="add.php" class="btn-ghost">Add New</a></div>
      <?php endif; ?>
  </div>
</div>

<table class="table">
  <thead>
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th></tr>
  </thead>
  <tbody>
    <?php if (!$students): ?>
      <tr><td colspan="5" style="text-align:center;color:var(--muted)">No students yet.</td></tr>
    <?php else: ?>
      <?php foreach($students as $s): ?>
        <tr>
          <td><?php echo htmlspecialchars($s['id']); ?></td>
          <td><?php echo htmlspecialchars($s['first_name'].' '.($s['middle_name']? $s['middle_name'].' ':'').$s['last_name']); ?></td>
          <td><?php echo htmlspecialchars($s['email']); ?></td>
          <td><?php echo htmlspecialchars($s['course']); ?></td>
         <td class="actions">
          <?php if ($_SESSION['user_role'] === 'admin'): ?>
            <a href="edit.php?id=<?php echo urlencode($s['id']); ?>">Edit</a>
               <a href="delete.php?id=<?php echo urlencode($s['id']); ?>" class="del" onclick="return confirm('Delete this record?')">Delete</a>
            <?php else: ?>
             <span style="color:var(--muted)">View only</span>
            <?php endif; ?>
              </td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
  </tbody>
</table>
