<?php
$conn = new mysqli("localhost", "root", "", "healthybaryo");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>HealthyBaryo: Barangay Tabon Health Center</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    /* ===========================
       GOVERNMENT-PORTAL THEME - CLEAN BLUE
       Only styles changed — PHP & HTML structure preserved
    ============================ */

    :root{
      --bg:#f4f7fb;
      --panel:#ffffff;
      --primary:#0b58a6;      /* main deep blue */
      --primary-700:#07477a;  /* darker */
      --accent:#3da8ff;       /* soft accent */
      --muted:#6b7280;
      --card-radius:14px;
      --glass: rgba(255,255,255,0.7);
      --focus: 3px rgba(61,168,255,0.25);
      --max-width:1200px;
    }

    *{ box-sizing: border-box; margin:0; padding:0; font-family:"Poppins",system-ui,Segoe UI,Roboto,Helvetica,Arial; }
    html { scroll-behavior: smooth; }
    body {
      background: linear-gradient(180deg, var(--bg), #eef4fb 120%);
      color:#123;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      line-height:1.5;
      min-height:100vh;
      padding-top:84px; /* space for fixed header */
    }

    /* Skip link for accessibility */
    .skip-link{
      position: absolute;
      left: -9999px;
      top: auto;
      width: 1px;
      height: 1px;
      overflow: hidden;
    }
    .skip-link:focus {
      left: 20px;
      top: 20px;
      width: auto;
      height: auto;
      background: #fff;
      color: var(--primary-700);
      padding: 8px 12px;
      border-radius:6px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.12);
      z-index:2000;
    }

    /* Header / topbar */
    header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 72px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 28px;
      background: linear-gradient(90deg, rgba(11,88,166,0.98), rgba(7,71,122,0.95));
      color: #fff;
      box-shadow: 0 6px 20px rgba(3,33,66,0.12);
      z-index: 1100;
    }

    .brand {
      display:flex;
      gap:14px;
      align-items:center;
    }

    .brand .logo-shape{
      width:52px; height:52px;
      border-radius:10px;
      background: linear-gradient(180deg,var(--accent),var(--primary));
      display:flex; align-items:center; justify-content:center;
      box-shadow: 0 6px 16px rgba(11,88,166,0.18);
      font-weight:700; color:#fff; font-size:1.05rem;
    }

    .brand h1 {
      font-size:1.05rem;
      font-weight:700;
      letter-spacing:0.4px;
    }
    .brand p { font-size:0.82rem; color: rgba(255,255,255,0.9); margin-top:3px; }

    /* Nav (desktop) */
    nav#nav-links {
      display:flex;
      gap:18px;
      align-items:center;
    }
    nav#nav-links a {
      color: rgba(255,255,255,0.95);
      text-decoration:none;
      padding:8px 12px;
      border-radius:8px;
      font-weight:600;
      transition: background .18s ease, transform .12s ease;
      font-size:0.95rem;
    }
    nav#nav-links a:hover,
    nav#nav-links a:focus {
      background: rgba(255,255,255,0.08);
      outline: none;
      transform: translateY(-2px);
    }
    nav#nav-links a.active {
      background: rgba(255,255,255,0.12);
      box-shadow: inset 0 -3px 0 rgba(255,255,255,0.06);
    }

    /* Primary CTA */
    .primary-cta {
      display:inline-block;
      background: linear-gradient(90deg,var(--accent),var(--primary));
      color:#fff;
      padding:10px 18px;
      border-radius:10px;
      font-weight:700;
      box-shadow: 0 8px 24px rgba(11,88,166,0.12);
      transition: transform .14s ease, box-shadow .14s ease;
    }
    .primary-cta:focus{ box-shadow: var(--focus); outline: none; }
    .primary-cta:hover{ transform: translateY(-3px); }

    /* Hamburger for mobile */
    .hamburger {
      display:none;
      width:44px;height:44px;border-radius:8px;
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(255,255,255,0.06);
      align-items:center; justify-content:center;
      cursor:pointer;
    }
    .hamburger .bar { width:20px; height:2px; background:#fff; border-radius:2px; transform-origin:center; transition: all .22s; }
    .hamburger.active .bar { transform: rotate(90deg); opacity:.85; }

    /* Hero */
    .hero {
      position: relative;
      max-width: var(--max-width);
      margin: 18px auto 34px;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 10px 34px rgba(8,40,80,0.08);
      background: linear-gradient(180deg, rgba(11,88,166,0.06), rgba(61,168,255,0.02));
      display:flex;
      min-height: 56vh;
    }

    .hero-left {
      flex: 1 1 520px;
      padding: 40px;
      display:flex; flex-direction:column; justify-content:center;
      gap:12px;
    }
    .hero-left h2 {
      color: var(--primary-700);
      font-size: clamp(1.6rem, 3vw, 2.4rem);
      margin-bottom:6px;
    }
    .hero-left p {
      color: #234;
      font-size: 1rem;
      max-width: 70ch;
    }
    .hero-actions { margin-top:18px; display:flex; gap:12px; flex-wrap:wrap; }

    .cta-secondary {
      background: transparent;
      border: 1px solid rgba(11,88,166,0.12);
      color: var(--primary-700);
      padding:10px 14px;
      border-radius:10px;
      font-weight:600;
    }

    .hero-right {
      width: 360px;
      background: linear-gradient(180deg, rgba(255,255,255,0.85), rgba(255,255,255,0.95));
      padding: 22px;
      border-left: 1px solid rgba(11,88,166,0.04);
      display:flex; flex-direction:column; gap:14px; justify-content:center;
    }

    .card-quick {
      background: var(--panel);
      padding:14px;
      border-radius:10px;
      box-shadow: 0 6px 18px rgba(11,88,166,0.06);
    }
    .card-quick h4 { color: var(--primary-700); margin-bottom:8px; font-size:1rem; }
    .small-list { display:flex; gap:8px; flex-direction:column; }
    .small-list a { text-decoration:none; color:var(--primary-700); font-weight:600; display:flex; justify-content:space-between; padding:8px 10px; border-radius:8px; }
    .small-list a:hover { background: rgba(9,68,130,0.04); }

    /* Sections */
    .section {
      max-width: var(--max-width);
      margin: 36px auto;
      padding: 28px;
      background: transparent;
    }
    .section .panel {
      background: var(--panel);
      border-radius: var(--card-radius);
      padding: 22px;
      box-shadow: 0 8px 26px rgba(6,28,60,0.04);
      overflow: hidden;
      border: 1px solid rgba(6,28,60,0.03);
    }

    .section h2 {
      color: var(--primary-700);
      margin-bottom: 16px;
      font-size: 1.4rem;
    }

    /* Grid cards */
    .grid {
      display:grid;
      grid-template-columns: repeat(3, 1fr);
      gap:18px;
    }
    .card {
      background: linear-gradient(180deg, rgba(255,255,255,0.96), rgba(250,250,250,0.96));
      border-radius:12px;
      padding:14px;
      border:1px solid rgba(6,28,60,0.03);
      box-shadow: 0 6px 18px rgba(6,28,60,0.04);
      transition: transform .25s ease, box-shadow .25s ease;
    }
    .card:hover { transform: translateY(-8px); box-shadow: 0 18px 40px rgba(6,28,60,0.07); }
    .card img { width:100%; height:140px; object-fit:cover; border-radius:8px; margin-bottom:10px; }
    .card h3 { color: #0b4d88; margin-bottom:8px; font-size:1.05rem; }
    .card p { color:var(--muted); font-size:0.95rem; }

    /* Table styling (schedules/admin) */
    .table-wrap{
      overflow:auto;
      border-radius:10px;
      padding:6px;
      background: linear-gradient(180deg, rgba(255,255,255,0.6), rgba(243,248,255,0.6));
    }
    table {
      width:100%;
      border-collapse:collapse;
      min-width:720px;
      background:transparent;
    }
    th, td{
      padding:12px 14px;
      text-align:left;
      border-bottom:1px solid rgba(6,28,60,0.04);
    }
    th {
      background: linear-gradient(90deg, rgba(11,88,166,0.98), rgba(7,71,122,0.95));
      color:#fff;
      font-weight:700;
      text-transform:uppercase;
      font-size:0.78rem;
      letter-spacing:0.8px;
    }
    tr:hover td { background: rgba(9,68,130,0.03); }

    /* Footer */
    footer{
      margin-top: 28px;
      padding: 28px 18px;
      background: linear-gradient(180deg, rgba(7,71,122,0.98), rgba(11,88,166,0.95));
      color:#fff;
      text-align:center;
    }
    .footer-grid {
      max-width: var(--max-width);
      margin: 0 auto;
      display:flex; gap:18px; justify-content:space-between; align-items:center; flex-wrap:wrap;
    }
    .footer-grid p { margin:0; opacity:0.95; }
    .footer-grid .quick-links a { color: rgba(255,255,255,0.95); display:inline-block; margin-left:12px; text-decoration:none; font-weight:600; }

    /* Back to top */
    .back-top{
      position: fixed;
      right: 18px;
      bottom: 18px;
      width:48px; height:48px;
      border-radius:10px;
      background:var(--primary);
      color:#fff; display:flex; align-items:center; justify-content:center;
      box-shadow: 0 12px 30px rgba(11,88,166,0.18);
      cursor:pointer; z-index:1200; opacity:0; transform: translateY(10px); transition: all .26s;
    }
    .back-top.visible{ opacity:1; transform: translateY(0); }

    /* Focus & accessibility */
    a:focus, button:focus, input:focus { outline: none; box-shadow: var(--focus); border-radius:8px; }

    /* Responsive rules */
    @media (max-width: 1024px){
      .grid { grid-template-columns: repeat(2, 1fr); }
      .hero-right { display:none; } /* keep hero compact on tablets */
      body { padding-top: 80px; }
    }
    @media (max-width: 720px){
      header { padding: 10px 14px; }
      .hamburger { display:flex; }
      nav#nav-links { display:none; position: fixed; right:0; top:72px; width: 82%; height:100vh; background: linear-gradient(180deg, rgba(7,71,122,0.96), rgba(11,88,166,0.96)); flex-direction:column; gap:8px; padding:20px; z-index:1200; }
      nav#nav-links.active { display:flex; }
      nav#nav-links a { color: #fff; font-size:1.1rem; padding:12px; border-radius:8px; }
      .brand p { display:none; }
      .hero { margin:12px; min-height:48vh; border-radius:12px; }
      .grid { grid-template-columns: 1fr; }
      .hero-left { padding:18px; }
    }

    /* small utility spacing */
    .spacer { height:8px; }
    .muted { color:var(--muted); font-size:.95rem; }
    /* 🔵 BLURRED BACKGROUND IMAGE FOR HERO-LEFT */
.hero-left {
  position: relative;
  overflow: hidden;
  background: rgba(255, 255, 255, 0.25); /* slight overlay so text stays readable */
  border-radius: 14px;
}

/* Background Layer */
.hero-left::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: url("images/healthybaryo.jpg"); /* ← change this */
  background-size: cover;
  background-position: center;
filter: blur(5px) brightness(0.95);  /* 🌟 soft blur only */
  opacity: 0.5;                        /* 🌟 shows the image clearly */
  transform: scale(1.1);
  z-index: -1;
}

  </style>
</head>

<body>
  <a href="#main-content" class="skip-link">Skip to content</a>

  <header role="banner" aria-label="HealthyBaryo header">
    <div class="brand" aria-hidden="false">
      <div class="logo-shape" aria-hidden="true">HB</div>
      <div>
        <h1>HealthyBaryo</h1>
        <p class="muted">Barangay Tabon Health Center</p>
      </div>
    </div>

    <div style="display:flex;align-items:center;gap:12px">
      <nav id="nav-links" role="navigation" aria-label="Primary navigation">
        <a href="#about" class="nav-link">About</a>
        <a href="#services" class="nav-link">Services</a>
        <a href="#facilities" class="nav-link">Facilities</a>
        <a href="view_schedules.php" class="nav-link primary-cta">View Schedule</a>
      </nav>

      <button class="hamburger" id="menu-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="nav-links">
        <span class="bar"></span>
      </button>
    </div>
  </header>

  <!-- HERO -->
  <main id="main-content">
    <section class="hero" aria-labelledby="hero-title">
      <div class="hero-left">
        <h2 id="hero-title">Integrated Health Management System</h2>
        <p>HealthyBaryo helps Barangay Tabon manage clinic schedules, services, and community health programs — secure, simple, and responsive.</p>

        <div class="hero-actions" role="group" aria-label="Primary actions">
          <a href="view_schedules.php" class="primary-cta">View Clinic Schedules</a>
          <a href="#services" class="cta-secondary">Services</a>
        </div>

        <div class="spacer"></div>
        <div class="muted">Operational Hours: Mon–Fri • 8:00 AM – 5:00 PM</div>
      </div>

      <aside class="hero-right" aria-label="Quick links">
        <div class="card-quick">
          <h4>Quick Actions</h4>
          <div class="small-list">
            <a href="view_schedules.php">Clinic Schedule <span class="muted">→</span></a>
            <a href="#services">Health Services <span class="muted">→</span></a>
            <a href="#facilities">Facilities <span class="muted">→</span></a>
          </div>
        </div>

        <div class="card-quick">
          <h4>Message</h4>
          <p class="muted">For inquiries, contact the Barangay Health Office during office hours.</p>
        </div>
      </aside>
    </section>

    <!-- ABOUT -->
    <section id="about" class="section" aria-labelledby="about-title">
      <div class="panel">
        <h2 id="about-title">About</h2>
        <p>Barangay Tabon Health Center is dedicated to providing quality and affordable healthcare services for residents. We focus on prevention, early detection, and community outreach programs to ensure overall wellness.</p>
      </div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="section" aria-labelledby="services-title">
      <div class="panel">
        <h2 id="services-title">Services</h2>
        <div class="grid" id="services-grid">
          <article class="card" role="article" aria-label="Dental Care">
            <img src="images/dental.jpg" alt="Dental Service">
            <h3>Dental Care</h3>
            <p>Extractions, oral check-ups and dental health education for residents.</p>
          </article>

          <article class="card" role="article" aria-label="Prenatal">
            <img src="images/prenatal.jpg" alt="Prenatal Service">
            <h3>Prenatal Check-Up</h3>
            <p>Comprehensive prenatal services and counseling for expecting mothers.</p>
          </article>

          <article class="card" role="article" aria-label="Medical Check Ups">
            <img src="images/checkup.jpg" alt="Medical Check-Up">
            <h3>Medical Check-Ups</h3>
            <p>General consultation and basic diagnostic screenings to promote wellness.</p>
          </article>

         
          <!-- You can keep adding cards here -->
        </div>
      </div>
    </section>

    <!-- FACILITIES -->
    <section id="facilities" class="section" aria-labelledby="facilities-title">
      <div class="panel">
        <h2 id="facilities-title">Facilities</h2>
        <div class="grid" id="facilities-grid">
          <div class="card">
            <img src="images/facility1.jpg" alt="Clinic Room">
            <h3>Clinic Room</h3>
            <p>Comfortable and private spaces for consultation and minor procedures.</p>
          </div>
          <div class="card">
            <img src="images/facility2.jpg" alt="Waiting Area">
            <h3>Waiting Area</h3>
            <p>Well-ventilated waiting areas with seating and information materials.</p>
          </div>
          <div class="card">
            <img src="images/facility3.jpg" alt="Laboratory">
            <h3>Laboratory Room</h3>
            <p>Basic testing facilities for common health screenings.</p>
          </div>
        </div>

        <div style="text-align:center; margin-top:18px;">
          <a href="view_schedules.php" class="primary-cta" aria-label="View Clinic Schedule">View Clinic Schedule</a>
        </div>
      </div>
    </section>

  </main>

  <footer role="contentinfo">
    <div class="footer-grid">
      <p>© <?php echo date("Y"); ?> Barangay Tabon Health Center | HealthyBaryo System</p>
      <div class="quick-links">
        <span class="muted">Quick:</span>
        <a href="#about">About</a>
        <a href="#services">Services</a>
        <a href="#facilities">Facilities</a>
      </div>
    </div>
  </footer>

  <button class="back-top" id="backTop" aria-label="Back to top" title="Back to top">▲</button>

  <script>
    // Mobile menu toggle (keeps behavior & HTML intact)
    const menuToggle = document.getElementById("menu-toggle");
    const navLinks = document.getElementById("nav-links");
    const backTop = document.getElementById("backTop");
    const navAnchors = document.querySelectorAll('.nav-link');

    menuToggle.addEventListener('click', () => {
      const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
      menuToggle.setAttribute('aria-expanded', String(!expanded));
      menuToggle.classList.toggle('active');
      navLinks.classList.toggle('active');
      document.body.classList.toggle('menu-open');
    });

    // Back to top control
    window.addEventListener('scroll', () => {
      if (window.scrollY > 400) backTop.classList.add('visible'); else backTop.classList.remove('visible');

      // active nav on scroll
      const sections = document.querySelectorAll('main section[id]');
      let current = '';
      sections.forEach(sec => {
        const rect = sec.getBoundingClientRect();
        if (rect.top <= 120 && rect.bottom >= 120) current = sec.id;
      });
      navAnchors.forEach(a => {
        a.classList.toggle('active', a.getAttribute('href') === ('#' + current));
      });
    });

    backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    // Simple scroll reveal using IntersectionObserver (subtle)
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.transform = 'translateY(0)';
          entry.target.style.opacity = 1;
          entry.target.style.transition = 'opacity .6s ease, transform .6s ease';
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    document.querySelectorAll('.panel, .card').forEach(el => {
      el.style.transform = 'translateY(12px)';
      el.style.opacity = 0;
      observer.observe(el);
    });

    // Keyboard escape to close mobile nav
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && navLinks.classList.contains('active')) {
        menuToggle.click();
      }
    });

    // Ensure focusable top link works correctly for keyboard users
    document.querySelector('.skip-link').addEventListener('click', (e) => {
      const target = document.getElementById('main-content');
      if (target) { target.setAttribute('tabindex', '-1'); target.focus(); }
    });
  </script>

</body>
</html>

<?php $conn->close(); ?>
