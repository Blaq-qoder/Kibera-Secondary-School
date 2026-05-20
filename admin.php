<?php
session_start();
require_once 'db_config.php';

// Update this password before using in production.
const ADMIN_PASSWORD = 'victor@2026';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

if (isset($_POST['password'])) {
    if ($_POST['password'] === ADMIN_PASSWORD) {
        $_SESSION['admin_authenticated'] = true;
    } else {
        $loginError = 'Invalid password. Please try again.';
    }
}

$authenticated = !empty($_SESSION['admin_authenticated']);

$contacts = [];
$admissions = [];
if ($authenticated) {
    $result = $mysqli->query('SELECT name, email, subject, message, created_at FROM contacts ORDER BY created_at DESC');
    if ($result) {
        $contacts = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
    }

    $result = $mysqli->query('SELECT full_name, email, phone, current_school, message, created_at FROM admissions ORDER BY created_at DESC');
    if ($result) {
        $admissions = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard — Kibera Secondary School</title>
  <link rel="icon" href="Images/logo.jpg" type="image/jpeg" />
  <link rel="stylesheet" href="styles.css" />
  <script defer src="script.js"></script>
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a href="index.html" class="brand">Kibera Secondary School</a>
      <nav class="site-nav">
        <a href="admin.php" class="active">Admin</a>
        <a href="admin_settings.php">Settings</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="page-hero">
      <div class="container">
        <span class="eyebrow">Admin dashboard</span>
        <h1>Secure submissions management</h1>
        <p>View and export contact and admission submissions from the website.</p>
      </div>
    </section>

    <section class="container">
      <?php if (!$authenticated): ?>
        <div class="feature-card">
          <h2>Admin login</h2>
          <p>Enter the admin password to access submission reports and export options.</p>
          <?php if (!empty($loginError)): ?>
            <div class="form-alert"><?php echo htmlspecialchars($loginError); ?></div>
          <?php endif; ?>
          <form action="admin.php" method="post" class="admission-form">
            <label>Password<input type="password" name="password" required></label>
            <button type="submit" class="button button-primary">Sign in</button>
          </form>
        </div>
      <?php else: ?>
        <div class="feature-card">
          <div class="hero-actions">
            <a href="export.php?type=contacts" class="button button-secondary">Export contacts CSV</a>
            <a href="export.php?type=admissions" class="button button-secondary">Export admissions CSV</a>
            <a href="admin.php?logout=1" class="button button-secondary">Logout</a>
          </div>
        </div>

        <div class="feature-card">
          <h2>Contact submissions</h2>
          <?php if (count($contacts) === 0): ?>
            <p>No contact messages have been submitted yet.</p>
          <?php else: ?>
            <table class="data-table">
              <thead>
                <tr>
                  <th>Submitted</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Subject</th>
                  <th>Message</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($contacts as $row): ?>
                  <tr>
                    <td><?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($row['created_at']))); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td><?php echo htmlspecialchars($row['message']); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </div>

        <div class="feature-card">
          <?php if (count($admissions) === 0): ?>
            <h2>Admissions submissions</h2>
            <p>No admission submissions have been received yet.</p>
          <?php else: ?>
            <div class="hero-actions no-print">
              <button type="button" id="printAdmissions" class="button button-secondary">Print admissions</button>
            </div>
            <div class="printable-area">
              <h2>Admissions submissions</h2>
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Submitted</th>
                    <th>Full name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Current school</th>
                    <th>Message</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($admissions as $row): ?>
                    <tr>
                      <td><?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($row['created_at']))); ?></td>
                      <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                      <td><?php echo htmlspecialchars($row['email']); ?></td>
                      <td><?php echo htmlspecialchars($row['phone']); ?></td>
                      <td><?php echo htmlspecialchars($row['current_school']); ?></td>
                      <td><?php echo htmlspecialchars($row['message']); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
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
