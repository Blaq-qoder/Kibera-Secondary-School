<?php
require_once 'db_config.php';
$statusMessage = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'success') {
        $statusMessage = 'Thank you! Your message has been submitted successfully.';
    } elseif ($_GET['status'] === 'error') {
        $statusMessage = 'Please provide your name and email before submitting.';
    }
}

$messages = [];
$result = $mysqli->query('SELECT name, email, subject, message, created_at FROM contacts ORDER BY created_at DESC');
if ($result) {
    $messages = $result->fetch_all(MYSQLI_ASSOC);
    $result->free();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact — Kibera Secondary School</title>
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
        <a href="admissions.php">Admissions</a>
        <a href="library.php">Library</a>
        <a href="contact.php" class="active">Contact</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="page-hero">
      <div class="container">
        <span class="eyebrow">Get in touch</span>
        <h1>Contact our admissions and administrative team</h1>
        <p>We are happy to help with questions about enrollment, events, or student life.</p>
      </div>
    </section>

    <section class="container contact-grid">
      <div>
        <h2>Contact information</h2>
        <p><strong>Office hours:</strong> Monday–Friday, 8:00 AM – 4:00 PM</p>
        <p><strong>Address:</strong> Karanja Road, Kibera</p>
        <p><strong>Email:</strong> kiberasecondaryschool@gmail.com</p>
        <p><strong>Phone:</strong> +254 791657299</p>
      </div>
      <form action="submit_contact.php" method="post" class="contact-form">
        <?php if ($statusMessage): ?>
          <div class="form-alert"><?php echo htmlspecialchars($statusMessage); ?></div>
        <?php endif; ?>
        <label>Name<input type="text" name="name" placeholder="Your name" required></label>
        <label>Email<input type="email" name="email" placeholder="you@example.com" required></label>
        <label>Subject<input type="text" name="subject" placeholder="Reason for contacting"></label>
        <label>Message<textarea name="message" rows="5" placeholder="Write your message here"></textarea></label>
        <button type="submit" class="button button-primary">Send message</button>
      </form>
    </section>

    <section class="container" style="padding: 2rem 0;">
      <div style="border-radius: 20px; background-image: url('Images/Assembly4.jpg'); background-size: cover; background-position: center; min-height: 250px; box-shadow: 0 24px 60px rgba(29, 42, 65, 0.1);\"></div>
    </section>

    <section class="container">
      <div class="section-intro">
        <p class="eyebrow">Contact submissions</p>
        <h2>Messages received from the website</h2>
      </div>
      <?php if (count($messages) === 0): ?>
        <div class="feature-card">
          <h3>No messages yet</h3>
          <p>Messages submitted through the contact form will appear here once the database is populated.</p>
        </div>
      <?php else: ?>
        <div class="feature-grid">
          <?php foreach ($messages as $message): ?>
            <article class="feature-card">
              <h3><?php echo htmlspecialchars($message['subject'] ?: 'General inquiry'); ?></h3>
              <p><strong>Name:</strong> <?php echo htmlspecialchars($message['name']); ?></p>
              <p><strong>Email:</strong> <?php echo htmlspecialchars($message['email']); ?></p>
              <p><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
              <p><em>Submitted on <?php echo htmlspecialchars(date('F j, Y, g:i a', strtotime($message['created_at']))); ?></em></p>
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
      </div>
    </div>
  </footer>
</body>
</html>
