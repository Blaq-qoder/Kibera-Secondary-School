<?php
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admissions.php');
    exit;
}

$fullName = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$currentSchool = trim($_POST['current_school'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($fullName === '' || $email === '') {
    header('Location: admissions.php?status=error');
    exit;
}

$stmt = $mysqli->prepare('INSERT INTO admissions (full_name, email, phone, current_school, message) VALUES (?, ?, ?, ?, ?)');
if ($stmt) {
    $stmt->bind_param('sssss', $fullName, $email, $phone, $currentSchool, $message);
    $stmt->execute();
    $stmt->close();
    header('Location: admissions.php?status=success');
    exit;
}

header('Location: admissions.php?status=error');
exit;
