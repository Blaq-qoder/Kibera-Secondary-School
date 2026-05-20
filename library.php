<?php
require_once 'db_config.php';
$resources = [];
$result = $mysqli->query('SELECT title, author, category, description, url, available FROM library_resources ORDER BY title');
if ($result) {
    $resources = $result->fetch_all(MYSQLI_ASSOC);
    $result->free();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Library — Kibera Secondary School</title>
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
        <a href="library.php" class="active">Library</a>
        <a href="contact.php">Contact</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="page-hero">
      <div class="container">
        <span class="eyebrow">School library</span>
        <h1>Access library resources and learning support</h1>
        <p>Connect to the school library for books, study guides, research help, and digital resources.</p>
      </div>
    </section>

    <section class="container library-overview">
      <div>
        <h2>Library services</h2>
        <p>Our library supports students with a wide range of materials, quiet study areas, and helpful staff who can guide research and reading.</p>
        <ul>
          <li>Book catalog and borrowing information</li>
          <li>Digital learning resources</li>
          <li>Research and study support</li>
          <li>Reading clubs and enrichment programs</li>
        </ul>
      </div>
      <div class="library-card">
        <h3>Visit the library portal</h3>
        <p>Open the library site for additional resources.</p>
        <a href="../school-library-website/src/index.html" target="_blank" rel="noopener noreferrer" class="button button-primary">Open library website</a>
      </div>
    </section>

    <section class="container" style="padding: 2rem 0;">
      <div style="border-radius: 20px; background-image: url('Images/Mission2.jpg'); background-size: cover; background-position: center; min-height: 250px; box-shadow: 0 24px 60px rgba(29, 42, 65, 0.1);\"></div>
    </section>

    <section class="container">
      <div class="section-intro">
        <p class="eyebrow">Available resources</p>
        <h2>Library catalog from the connected database</h2>
      </div>
      <div class="feature-grid">
        <?php if (count($resources) === 0): ?>
          <article class="feature-card">
            <h3>No library resources found</h3>
            <p>Please import the sample library data from <code>db_init.sql</code> or add entries via SQL.</p>
          </article>
        <?php else: ?>
          <?php foreach ($resources as $resource): ?>
            <article class="feature-card">
              <h3><?php echo htmlspecialchars($resource['title']); ?></h3>
              <p><strong>Author:</strong> <?php echo htmlspecialchars($resource['author']); ?></p>
              <p><strong>Category:</strong> <?php echo htmlspecialchars($resource['category']); ?></p>
              <p><?php echo htmlspecialchars($resource['description']); ?></p>
              <?php if ($resource['url']): ?>
                <p><a href="<?php echo htmlspecialchars($resource['url']); ?>">View resource</a></p>
              <?php endif; ?>
              <p><strong>Status:</strong> <?php echo $resource['available'] ? 'Available' : 'Checked out'; ?></p>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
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
        <p class="footer-admin"><a href="admin.php">Admin portal</a></p>
      </div>
    </div>
  </footer>
</body>
</html>
