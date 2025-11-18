
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Healthfort — Welcome</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="home">
  <div class="app-layout container">
    <aside class="sidebar" aria-label="Primary">
      <div class="brand">
        <div class="mark">HF</div>
        <div>
          <div style="font-weight:700">Healthfort</div>
          <div style="font-size:12px;color:var(--muted)">Lying-In Clinic</div>
        </div>
      </div>

      <?php include __DIR__ . '/../includes/nav.php'; ?>

      <div style="margin-top:auto;font-size:13px;color:var(--muted)">
        App version <strong>Local • Client</strong><br>
        <a href="#" style="color:var(--accent)">About Healthfort</a>
      </div>
    </aside>

    <main class="main">
      <div class="topbar" role="region" aria-label="Top bar">
        <div class="left">
          <img src="../assets/logo.png" alt="logo" style="height:36px;margin-right:8px">
          <div>
            <div style="font-weight:700">Healthfort Lying-In Clinic</div>
            <div style="font-size:12px;color:var(--muted)">Caring for mothers and newborns</div>
          </div>
        </div>
        <div class="icons">
          <button class="btn-ghost-soft">Theme</button>
          <a class="btn btn-primary" href="login.php">Login</a>
        </div>
      </div>

      <section class="hero" role="banner">
        <div class="left">
          <div class="kicker">Welcome</div>
          <h1>We provide quality prenatal, delivery, and postnatal services</h1>
          <p class="lead">Supporting mothers and newborns with compassion and expertise.</p>
          <div class="cta">
            <a href="login.php" class="btn btn-primary">Go to System</a>
            <a href="signup.php" class="btn-ghost-soft">Learn More</a>
          </div>
        </div>
        <div class="visual">Dashboard preview</div>
      </section>

      <section>
        <h2 style="margin:12px 0">Our Services</h2>
        <div class="features">
          <article class="feature-card"><h3>Prenatal Care</h3><p>Regular checkups, monitoring, and counselling for a healthy pregnancy.</p></article>
          <article class="feature-card"><h3>Postnatal Care</h3><p>Comprehensive mother & newborn follow-up after delivery.</p></article>
          <article class="feature-card"><h3>Consultations</h3><p>Medical consultations with experienced obstetricians and nurses.</p></article>
          <article class="feature-card"><h3>Safe Delivery</h3><p>Supervised and safe assisted deliveries.</p></article>
          <article class="feature-card"><h3>Family Planning</h3><p>Support and counselling for family planning options.</p></article>
          <article class="feature-card"><h3>Health Education</h3><p>Workshops and resources for maternal and newborn health.</p></article>
        </div>
      </section>

      <div class="cta-band">
        <div class="left">Compassionate care for every stage</div>
        <div class="actions"><a class="btn btn-primary" href="login.php">Get Started</a></div>
      </div>

      <footer class="site-footer">© Healthfort — Designed for care</footer>
    </main>
  </div>
</body>
</html>