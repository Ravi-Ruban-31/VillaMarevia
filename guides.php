<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>All Guides — Villa Marevia</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    /* ---- Page-specific light styles (bright, elegant) ---- */
    :root { --header-h: 72px; }
    [id] { scroll-margin-top: calc(var(--header-h) + 10px); }
    body.guides-page { background:#ffffff; }

    .guides-hero{
      background:
        radial-gradient(60% 60% at 30% 30%, rgba(14,165,233,.08), transparent 60%),
        linear-gradient(180deg, #fff, #f8fafc),
        url(' ') center/cover no-repeat; /* replace with your banner image */
      border-bottom: 1px solid #e5e7eb;
      padding: 44px 0 30px;
    }
    .guides-hero h1{ margin:0 0 6px; font-size:clamp(1.7rem,2.6vw,2.3rem); }
    .guides-hero p{ color:#4b5563; margin:0; }

    .guides-listing{ padding: 22px 0 40px; }
    .guide-grid{
      display:grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap:16px;
    }
    .guide-card{
      background:#fff; border:1px solid #e5e7eb; border-radius:16px; overflow:hidden;
      box-shadow:0 10px 28px rgba(0,0,0,.06);
      transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
      display:grid; grid-template-rows:auto 1fr;
    }
    .guide-card:hover{ transform: translateY(-3px); border-color:#d1d5db; box-shadow:0 16px 36px rgba(0,0,0,.1); }

    .guide-media{ aspect-ratio: 4/3; background:#e5e7eb; }
    .guide-media img{ width:100%; height:100%; object-fit:cover; display:block; }

    .guide-body{ padding:14px; display:grid; gap:10px; }
    .guide-name{ font-size:1.05rem; margin:0; }
    .guide-meta{ color:#6b7280; font-size:.95rem; display:flex; gap:10px; flex-wrap:wrap; }
    .guide-tags{ display:flex; flex-wrap:wrap; gap:8px; }
    .guide-tags span{
      background:#f3f4f6; color:#1f2937; border:1px solid #e5e7eb;
      border-radius:999px; padding:6px 10px; font-size:.85rem;
    }
    .guide-actions{ display:flex; justify-content:space-between; align-items:center; gap:12px; margin-top:2px; }
    .day-rate{ font-weight:800; color: var(--accent, #0ea5e9); }
    .day-rate .unit, .day-rate .from{ color:#6b7280; font-weight:600; }

    /* a11y helper */
    .sr-only{ position:absolute !important; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }
  </style>
</head>
<body class="guides-page">

  <!-- Header (reuse your responsive header) -->
  <header class="site-header">
    <div class="container nav-row">
      <a href="index.php#hero" class="brand">
        <img src="logo.png" alt="Villa Marevia" class="logo-img">
        <span class="brand-text">Villa Marevia</span>
      </a>

      <nav class="primary-nav" aria-label="Primary">
        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-hidden="true">
        <label for="nav-toggle" class="nav-toggle-label" aria-label="Toggle menu" aria-controls="nav-panel"></label>

        <div id="nav-panel" class="nav-inner">
          <ul class="nav-menu">
            <li><a href="index.php#villas">Villas</a></li>
            <li><a href="index.php#vehicles">Vehicles</a></li>
            <li><a href="guides.php">Guides</a></li>
            <li><a href="index.php#experiences">Experiences</a></li>
            <li><a href="index.php#about">About</a></li>
          </ul>
          <div class="nav-cta">
            <a class="btn btn-outline" href="login.php">Sign in</a>
            <a class="btn btn-primary" href="package.php">Book now</a>
          </div>
        </div>
      </nav>
    </div>
  </header>

  <!-- Page hero -->
  <section class="guides-hero">
    <div class="container">
      <h1>All Guides</h1>
      <p>Trusted local experts for tours, activities, and insider tips.</p>
    </div>
  </section>

  <!-- Guides grid -->
  <main class="guides-listing">
    <div class="container">
      <div class="guide-grid">

        <!-- Guide 1 -->
        <article class="guide-card">
          <div class="guide-media">
            <img src="Photos/Guides/Emma Perera.png " alt="Guide Emma at Galle Fort" loading="lazy">
          </div>
          <div class="guide-body">
            <h3 class="guide-name">Emma Perera</h3>
            <div class="guide-meta"><span>English</span><span>•</span><span>7 yrs exp</span><span>•</span><span>★ 4.9</span></div>
            <div class="guide-tags">
              <span>Galle &amp; Fort</span><span>Food tours</span><span>Family friendly</span>
            </div>
            <div class="guide-actions">
              <div class="day-rate"><span class="from">From</span> LKR 8,200 <span class="unit">/ day</span></div>
              <a class="btn btn-primary"
                href="package.php?guide=Emma%20Perera&guideRate=8200&apply=1">
                Add to package
              </a>
            </div>
          </div>
        </article>

        <!-- Guide 2 -->
        <article class="guide-card">
          <div class="guide-media">
            <img src="Photos/Guides/Malik Fernando.webp" alt="Guide Malik on coastal trail" loading="lazy">
          </div>
          <div class="guide-body">
            <h3 class="guide-name">Malik Fernando</h3>
            <div class="guide-meta"><span>English · German</span><span>•</span><span>10 yrs exp</span><span>•</span><span>★ 4.8</span></div>
            <div class="guide-tags">
              <span>Heritage</span><span>Hiking</span><span>Photography</span>
            </div>
            <div class="guide-actions">
              <div class="day-rate"><span class="from">From</span> LKR 7,600 <span class="unit">/ day</span></div>
              <a class="btn btn-primary"
                href="package.php?guide=Malik%20Fernando&guideRate=7600&apply=1">
                Add to package
              </a>
            </div>
          </div>
        </article>

        <!-- Guide 3 -->
        <article class="guide-card">
          <div class="guide-media">
            <img src="Photos/Guides/Sofia Jayasuriya.jpg" alt="Guide Sofia leading a market tour" loading="lazy">
          </div>
          <div class="guide-body">
            <h3 class="guide-name">Sofia Jayasuriya</h3>
            <div class="guide-meta"><span>English · French</span><span>•</span><span>6 yrs exp</span><span>•</span><span>★ 4.7</span></div>
            <div class="guide-tags">
              <span>Markets</span><span>Cooking</span><span>Culture</span>
            </div>
            <div class="guide-actions">
              <div class="day-rate"><span class="from">From</span> LKR 7,900 <span class="unit">/ day</span></div>
              <a class="btn btn-primary"
                href="package.php?guide=Sofia%20Jayasuriya&guideRate=7900&apply=1">
                Add to package
              </a>
            </div>
          </div>
        </article>

        <!-- Guide 4 -->
        <article class="guide-card">
          <div class="guide-media">
            <img src="Photos/Guides/Nilan Weerasekera.jpg" alt="Guide Nilan with surfboard" loading="lazy">
          </div>
          <div class="guide-body">
            <h3 class="guide-name">Nilan Weerasekera</h3>
            <div class="guide-meta"><span>English</span><span>•</span><span>9 yrs exp</span><span>•</span><span>★ 4.8</span></div>
            <div class="guide-tags">
              <span>Surf coach</span><span>Beaches</span><span>Wildlife</span>
            </div>
            <div class="guide-actions">
              <div class="day-rate"><span class="from">From</span> LKR 7,300 <span class="unit">/ day</span></div>
              <a class="btn btn-primary"
                 href="package.php?guide=Nilan%20Weerasekera&guideRate=7300&apply=1">
                Add to package
              </a>
            </div>
          </div>
        </article>

        <!-- Guide 5 -->
        <article class="guide-card">
          <div class="guide-media">
            <img src="Photos/Guides/Tharushi Senanayake.jpg" alt="Guide Tharushi at tea plantation" loading="lazy">
          </div>
          <div class="guide-body">
            <h3 class="guide-name">Tharushi Senanayake</h3>
            <div class="guide-meta"><span>English · Sinhala</span><span>•</span><span>5 yrs exp</span><span>•</span><span>★ 4.6</span></div>
            <div class="guide-tags">
              <span>Tea country</span><span>Train rides</span><span>Scenic hikes</span>
            </div>
            <div class="guide-actions">
              <div class="day-rate"><span class="from">From</span> LKR 7,800 <span class="unit">/ day</span></div>
              <a class="btn btn-primary"
                  href="package.php?guide=Tharushi%20Senanayake&guideRate=7800&apply=1">
                  Add to package
              </a>
            </div>
          </div>
        </article>

        <!-- Guide 6 -->
        <article class="guide-card">
          <div class="guide-media">
            <img src="Photos/Guides/Aadhil Rahman.jpg " alt="Guide Aadhil in old city streets" loading="lazy">
          </div>
          <div class="guide-body">
            <h3 class="guide-name">Aadhil Rahman</h3>
            <div class="guide-meta"><span>English · Tamil</span><span>•</span><span>8 yrs exp</span><span>•</span><span>★ 4.7</span></div>
            <div class="guide-tags">
              <span>History</span><span>Street food</span><span>Hidden gems</span>
            </div>
            <div class="guide-actions">
              <div class="day-rate"><span class="from">From</span> LKR 7,200 <span class="unit">/ day</span></div>
              <a class="btn btn-primary"
                  href="package.php?guide=Aadhil%20Rahman&guideRate=7200&apply=1">
                  Add to package
              </a>
            </div>
          </div>
        </article>

      </div>
    </div>
  </main>

  <!-- Footer (reuse yours) -->
  <footer class="site-footer" role="contentinfo">
    <div class="container">
      <div class="ft-bottom">
        <ul class="legal-links">
          <li><a href="/privacy">Privacy</a></li>
          <li><a href="/terms">Terms</a></li>
          <li><a href="/cookies">Cookies</a></li>
          <li><a href="/sitemap">Sitemap</a></li>
        </ul>
        <div class="copyright">© <span id="year">2025</span> Villa Marevia. All rights reserved.</div>
      </div>
    </div>
  </footer>
</body>
</html>
