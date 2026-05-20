<?php
session_start();
require_once 'db_config.php';
if (empty($_SESSION['admin_authenticated'])) {
    header('Location: admin.php');
    exit;
}

$type = $_GET['type'] ?? '';
if ($type !== 'contacts' && $type !== 'admissions') {
    http_response_code(400);
    echo 'Invalid export type.';
    exit;
}

if ($type === 'contacts') {
    $filename = 'contact_submissions_' . date('Ymd_His') . '.csv';
    $query = 'SELECT name, email, subject, message, created_at FROM contacts ORDER BY created_at DESC';
    $headers = ['Submitted', 'Name', 'Email', 'Subject', 'Message'];
} else {
    $filename = 'admission_submissions_' . date('Ymd_His') . '.csv';
    $query = 'SELECT created_at, full_name, email, phone, current_school, message FROM admissions ORDER BY created_at DESC';
    $headers = ['Submitted', 'Full name', 'Email', 'Phone', 'Current school', 'Message'];
}

$result = $mysqli->query($query);
if (!$result) {
    http_response_code(500);
    echo 'Database query failed.';
    exit;
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
$output = fopen('php://output', 'w');
if ($output === false) {
    http_response_code(500);
    echo 'Unable to open output stream.';
    exit;
}
fputcsv($output, $headers);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, array_values($row));
}

$result->free();
fclose($output);
exit;
