<?php
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '') {
    header('Location: contact.php?status=error');
    exit;
}

$stmt = $mysqli->prepare('INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)');
if ($stmt) {
    $stmt->bind_param('ssss', $name, $email, $subject, $message);
    $stmt->execute();
    $stmt->close();
    header('Location: contact.php?status=success');
    exit;
}

header('Location: contact.php?status=error');
exit;
