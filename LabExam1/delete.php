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

$id = $_GET['id'] ?? '';

if ($id) {
    $del = $mysqli->prepare('DELETE FROM students WHERE id = ?');
    $del->bind_param('s', $id);
    $del->execute();
    $del->close();

    $d2 = $mysqli->prepare('DELETE FROM users WHERE id = ?');
    $d2->bind_param('s', $id);
    $d2->execute();
    $d2->close();
}

header('Location: home.php');
exit;
