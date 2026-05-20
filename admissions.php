<?php
require_once 'db_config.php';
$statusMessage = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'success') {
        $statusMessage = 'Thank you! Your application details have been received.';
    } elseif ($_GET['status'] === 'error') {
        $statusMessage = 'Please provide your full name and email before submitting.';
    }
}

$applications = [];
$result = $mysqli->query('SELECT full_name, email, phone, current_school, message, created_at FROM admissions ORDER BY created_at DESC');
if ($result) {
    $applications = $result->fetch_all(MYSQLI_ASSOC);
    $result->free();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admissions — Kibera Secondary School</title>
  <link rel="icon" href="Images/logo.jpg" type="image/jpeg" />
  <link rel="stylesheet" href="styles.css" />
  <script defer src="script.js"></script>
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a href="index.html" class="brand">Kibera Secondary School</a>
      <button class="nav-toggle" aria-label="Toggle navigation">
        <span></span><span></span><span></span>
      </button>
      <nav class="site-nav">
        <a href="index.html">Home</a>
        <a href="about.html">About</a>
        <a href="academics.html">Academics</a>
        <a href="admissions.php" class="active">Admissions</a>
        <a href="library.php">Library</a>
        <a href="contact.php">Contact</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="page-hero">
      <div class="container">
        <span class="eyebrow">Join our school</span>
        <h1>Admission process and requirements</h1>
        <p>We welcome new students with clear guidance, fair review, and caring support every step of the way.</p>
      </div>
    </section>

    <section class="container admission-grid">
      <div>
        <h2>How to apply</h2>
        <ol>
          <li>Review admission criteria.</li>
          <li>Complete the online form.</li>
          <li>Submit academic records and identity documents.</li>
          <li>Attend interview or placement session if invited.</li>
        </ol>
      </div>
      <div class="admission-card">
        <h3>Admission requirements</h3>
        <ul>
          <li>KCPE certificate or equivalent</li>
          <li>Birth certificate or national ID</li>
          <li>Parent/guardian contact details</li>
          <li>Medical information form</li>
        </ul>
      </div>
    </section>

    <section class="container" style="padding: 3rem 0; display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
      <div style="border-radius: 20px; background-image: url('Images/Form 1 2022 001.jpg'); background-size: cover; background-position: center; min-height: 300px; box-shadow: 0 24px 60px rgba(29, 42, 65, 0.1);\"></div>
      <div style="border-radius: 20px; background-image: url('Images/Assembly4.jpg'); background-size: cover; background-position: center; min-height: 300px; box-shadow: 0 24px 60px rgba(29, 42, 65, 0.1);\"></div>
    </section>

    <section class="container form-section">
      <div>
        <h2>Ready to apply?</h2>
        <p>Fill in the form below and our admissions office will contact you with the next steps.</p>
      </div>
      <form action="submit_admission.php" method="post" class="admission-form">
        <?php if ($statusMessage): ?>
          <div class="form-alert"><?php echo htmlspecialchars($statusMessage); ?></div>
        <?php endif; ?>
        <label>Full name<input type="text" name="full_name" placeholder="Student name" required></label>
        <label>Email address<input type="email" name="email" placeholder="you@example.com" required></label>
        <label>Phone number<input type="tel" name="phone" placeholder="+254 700 000 000"></label>
        <label>Current school<input type="text" name="current_school" placeholder="Name of current school"></label>
        <label>Message<textarea name="message" rows="4" placeholder="Any questions or details"></textarea></label>
        <button type="submit" class="button button-primary">Submit application</button>
      </form>
    </section>

    <section class="container">
      <div class="section-intro">
        <p class="eyebrow">Applications received</p>
        <h2>Submitted admissions details</h2>
      </div>
      <?php if (count($applications) === 0): ?>
        <div class="feature-card">
          <h3>No applications yet</h3>
          <p>Applications submitted through this page will appear here once the database receives entries.</p>
        </div>
      <?php else: ?>
        <div class="feature-grid">
          <?php foreach ($applications as $application): ?>
            <article class="feature-card">
              <h3><?php echo htmlspecialchars($application['full_name']); ?></h3>
              <p><strong>Email:</strong> <?php echo htmlspecialchars($application['email']); ?></p>
              <p><strong>Phone:</strong> <?php echo htmlspecialchars($application['phone'] ?: 'Not provided'); ?></p>
              <p><strong>Current school:</strong> <?php echo htmlspecialchars($application['current_school'] ?: 'Not provided'); ?></p>
              <p><?php echo nl2br(htmlspecialchars($application['message'])); ?></p>
              <p><em>Submitted on <?php echo htmlspecialchars(date('F j, Y, g:i a', strtotime($application['created_at']))); ?></em></p>
            </article>
          <?php endforeach; ?>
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
        <p class="footer-admin"><a href="admin.php">Admin portal</a></p>
      </div>
    </div>
  </footer>
</body>
</html>
