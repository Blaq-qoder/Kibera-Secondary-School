<?php
session_start();
if (empty($_SESSION['admin_authenticated'])) {
    header('Location: admin.php');
    exit;
}
require_once 'db_config.php';

$contactCount = 0;
$admissionCount = 0;
$result = $mysqli->query('SELECT COUNT(*) AS total FROM contacts');
if ($result) {
    $row = $result->fetch_assoc();
    $contactCount = (int)$row['total'];
    $result->free();
}

$result = $mysqli->query('SELECT COUNT(*) AS total FROM admissions');
if ($result) {
    $row = $result->fetch_assoc();
    $admissionCount = (int)$row['total'];
    $result->free();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Settings — Kibera Secondary School</title>
  <link rel="icon" href="Images/logo.jpg" type="image/jpeg" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a href="index.html" class="brand">Kibera Secondary School</a>
      <nav class="site-nav">
        <a href="admin.php">Admin</a>
        <a href="admin_settings.php" class="active">Settings</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="page-hero">
      <div class="container">
        <span class="eyebrow">Admin settings</span>
        <h1>Manage site administration settings</h1>
        <p>Review submission counts and security notes for the website.</p>
      </div>
    </section>

    <section class="container">
      <div class="feature-card">
        <h2>Submission totals</h2>
        <p><strong>Contact messages:</strong> <?php echo $contactCount; ?></p>
        <p><strong>Admissions submissions:</strong> <?php echo $admissionCount; ?></p>
      </div>

      <div class="feature-card">
        <h2>Security settings</h2>
        <p>Change the admin password in <code>admin.php</code> for a more secure setup.</p>
        <p>Do not leave this page open in shared environments.</p>
      </div>

      <div class="feature-card">
        <h2>Quick actions</h2>
        <div class="hero-actions">
          <a href="export.php?type=contacts" class="button button-secondary">Export contacts CSV</a>
          <a href="export.php?type=admissions" class="button button-secondary">Export admissions CSV</a>
          <a href="admin.php?logout=1" class="button button-secondary">Logout</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <h3>Kibera Secondary School</h3>
        <p>Committed to academic achievement, character development, and community leadership.</p>
      </div>
      <div>
        <p><strong>Address:</strong> Karanja Road, Kibera</p>
        <p><strong>Email:</strong> kiberasecondaryschool@gmail.com</p>
        <p><strong>Phone:</strong> +254 791657299</p>
      </div>
    </div>
  </footer>
</body>
</html>
