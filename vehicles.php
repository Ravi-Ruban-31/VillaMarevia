<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>All Vehicles — Villa Marevia</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    /* ---- Page-specific light styles (keeps bright, elegant theme) ---- */
    :root { --header-h: 72px; }
    [id] { scroll-margin-top: calc(var(--header-h) + 10px); }
    body.vehicles-page { background:#ffffff; }

    .vehicles-hero{
      background:
        radial-gradient(60% 60% at 30% 30%, rgba(14,165,233,.08), transparent 60%),
        linear-gradient(180deg, #fff, #f8fafc),
        url(' ') center/cover no-repeat; /* replace with your banner image */
      border-bottom: 1px solid #e5e7eb;
      padding: 44px 0 30px;
    }
    .vehicles-hero h1{ margin:0 0 6px; font-size:clamp(1.7rem,2.6vw,2.3rem); }
    .vehicles-hero p{ color:#4b5563; margin:0; }

    .vehicles-listing{ padding: 22px 0 40px; }
    .vehicle-grid{
      display:grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap:16px;
    }
    .vehicle-card{
      background:#fff; border:1px solid #e5e7eb; border-radius:16px; overflow:hidden;
      box-shadow:0 10px 28px rgba(0,0,0,.06);
      transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
      display:grid;
      grid-template-rows: auto 1fr;
    }
    .vehicle-card:hover{ transform: translateY(-3px); border-color:#d1d5db; box-shadow:0 16px 36px rgba(0,0,0,.1); }
    .vehicle-media{ aspect-ratio: 16/10; background:#e5e7eb; }
    .vehicle-media img{ width:100%; height:100%; object-fit:cover; display:block; }

    .vehicle-body{ padding:14px; display:grid; gap:10px; }
    .vehicle-title{ font-size:1.05rem; margin:0; }
    .vehicle-meta{ color:#6b7280; font-size:.95rem; display:flex; gap:10px; flex-wrap:wrap; }
    .feature-tags{ display:flex; flex-wrap:wrap; gap:8px; }
    .feature-tags span{
      background:#f3f4f6; color:#1f2937; border:1px solid #e5e7eb;
      border-radius:999px; padding:6px 10px; font-size:.85rem;
    }
    .vehicle-actions{ display:flex; justify-content:space-between; align-items:center; gap:12px; margin-top:2px; }
    .day-rate{ font-weight:800; color: var(--accent, #0ea5e9); }
    .day-rate .unit, .day-rate .from{ color:#6b7280; font-weight:600; }
  </style>
</head>
<body class="vehicles-page">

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
            <li><a href="vehicles.php">Vehicles</a></li>
            <li><a href="index.php#guides">Guides</a></li>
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
  <section class="vehicles-hero">
    <div class="container">
      <h1>All Vehicles</h1>
      <p>Reliable options for transfers and day trips.</p>
    </div>
  </section>

  <!-- Vehicles grid -->
  <main class="vehicles-listing">
    <div class="container">
      <div class="vehicle-grid">

        <!-- Sedan -->
        <article class="vehicle-card">
          <div class="vehicle-media">
            <img src="Photos/Vehicles/Comfort sedan in white.jpg" alt="Comfort sedan in white" loading="lazy">
          </div>
          <div class="vehicle-body">
            <h3 class="vehicle-title">Comfort Sedan</h3>
            <div class="vehicle-meta"><span>Seats 3–4</span><span>•</span><span>2 bags</span></div>
            <div class="feature-tags">
              <span>AC</span><span>English driver</span><span>Water</span>
            </div>
            <div class="vehicle-actions">
              <div class="day-rate"><span class="from">From</span> LKR 10,500 <span class="unit">/ day</span></div>
              <a class="btn btn-outline"
                href="package.php?vehicle=Comfort%20Sedan&vehicleRate=10500&vehicleUnit=day&apply=1">
                Add to package
              </a>
            </div>
          </div>
        </article>

        <!-- Van -->
        <article class="vehicle-card">
          <div class="vehicle-media">
            <img src="Photos/Vehicles/Spacious van for families.jpg" alt="Spacious van for families" loading="lazy">
          </div>
          <div class="vehicle-body">
            <h3 class="vehicle-title">Family Van</h3>
            <div class="vehicle-meta"><span>Seats 6–8</span><span>•</span><span>4–5 bags</span></div>
            <div class="feature-tags">
              <span>AC</span><span>Child seat (on request)</span><span>English driver</span>
            </div>
            <div class="vehicle-actions">
              <div class="day-rate"><span class="from">From</span> LKR 22,000 <span class="unit">/ day</span></div>
              <a class="btn btn-outline"
                href="package.php?vehicle=Family%20Van&vehicleRate=22000&vehicleUnit=day&apply=1">
                Add to package
              </a>
            </div>
          </div>
        </article>

        <!-- SUV -->
        <article class="vehicle-card">
          <div class="vehicle-media">
            <img src="Photos/Vehicles/SUV with higher clearance.webp" alt="SUV with higher clearance" loading="lazy">
          </div>
          <div class="vehicle-body">
            <h3 class="vehicle-title">Comfort SUV</h3>
            <div class="vehicle-meta"><span>Seats 4–5</span><span>•</span><span>3–4 bags</span></div>
            <div class="feature-tags">
              <span>AC</span><span>English driver</span><span>USB charging</span>
            </div>
            <div class="vehicle-actions">
              <div class="day-rate"><span class="from">From</span> LKR 15,500 <span class="unit">/ day</span></div>
              <a class="btn btn-outline"
                href="package.php?vehicle=Comfort%20SUV&vehicleRate=15500&vehicleUnit=day&apply=1">
                Add to package
              </a>
            </div>
          </div>
        </article>

        <!-- Tuk-tuk -->
        <article class="vehicle-card">
          <div class="vehicle-media">
            <img src="Photos/Vehicles/Colorful tuk-tuk for short rides.jpg" alt="Colorful tuk-tuk for short rides" loading="lazy">
          </div>
          <div class="vehicle-body">
            <h3 class="vehicle-title">Tuk-Tuk (Local)</h3>
            <div class="vehicle-meta"><span>Seats 3</span><span>•</span><span>1–2 bags</span></div>
            <div class="feature-tags">
              <span>Open-air</span><span>Pay per trip</span>
            </div>
            <div class="vehicle-actions">
              <div class="day-rate"><span class="from">From</span> LKR 2,800 <span class="unit">/ trip</span></div>
              <a class="btn btn-outline"
                href="package.php?vehicle=Tuk-Tuk%20(Local)&vehicleRate=2800&vehicleUnit=trip&apply=1">
                Add to package
              </a>
            </div>
          </div>
        </article>

        <!-- Premium Scooter -->
<article class="vehicle-card">
  <div class="vehicle-media">
    <img src="Photos/Vehicles/premium-scooter.jpg" alt="Premium scooter for comfortable rides" loading="lazy">
  </div>
  <div class="vehicle-body">
    <h3 class="vehicle-title">Premium Scooter</h3>
    <div class="vehicle-meta"><span>Seats 2</span><span>•</span><span>2 bags</span></div>
    <div class="feature-tags">
      <span>Comfortable</span><span>Storage space</span>
    </div>
    <div class="vehicle-actions">
      <div class="day-rate"><span class="from">From</span> LKR 2,200 <span class="unit">/ day</span></div>
      <a class="btn btn-outline"
        href="package.php?vehicle=Premium%20Scooter&vehicleRate=2200&vehicleUnit=day&apply=1">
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
