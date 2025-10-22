<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>All Villas — Villa Marevia</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    /* ---- Page-specific light styles ---- */
    :root { --header-h: 72px; }
    [id] { scroll-margin-top: calc(var(--header-h) + 10px); }

    .villas-page { background:#ffffff; }

    .villas-hero {
      background:
        radial-gradient(60% 60% at 30% 30%, rgba(14,165,233,.08), transparent 60%),
        linear-gradient(180deg, #fff, #f8fafc),
        url(' ') center/cover no-repeat;
      border-bottom: 1px solid #e5e7eb;
      padding: 44px 0 30px;
    }
    .villas-hero h1{ margin:0 0 6px; font-size: clamp(1.7rem, 2.6vw, 2.3rem); }
    .villas-hero p{ color:#4b5563; margin:0; }

    .listing { padding: 22px 0 40px; }
    .villa-grid{
      display:grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap:16px;
    }
    .villa-card{
      background:#fff; border:1px solid #e5e7eb; border-radius:16px; overflow:hidden;
      box-shadow:0 10px 28px rgba(0,0,0,.06);
      transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }
    .villa-card:hover{ transform: translateY(-3px); border-color:#d1d5db; box-shadow:0 16px 36px rgba(0,0,0,.1); }
    .villa-media{ aspect-ratio: 16/10; background:#e5e7eb; position:relative; }
    .villa-media img{ width:100%; height:100%; object-fit:cover; display:block; }
    .badge.rating{
      position:absolute; left:10px; top:10px;
      background: rgba(255,255,255,.95); border:1px solid #e5e7eb;
      border-radius:999px; padding:6px 10px; font-weight:700;
      backdrop-filter: blur(4px);
    }
    .villa-body{ padding:14px; display:grid; gap:8px; }
    .villa-title{ font-size:1.05rem; margin:0; }
    .meta{ color:#6b7280; display:flex; gap:8px; align-items:center; flex-wrap:wrap; }
    .amenities{ display:flex; flex-wrap:wrap; gap:8px; }
    .amenities span{
      background:#f3f4f6; color:#1f2937; border:1px solid #e5e7eb; border-radius:999px; padding:6px 10px; font-size:.85rem;
    }
    .card-actions{ display:flex; justify-content:space-between; align-items:center; gap:12px; }
    .price{ font-weight:700; color: var(--accent, #0ea5e9); }
    .price .unit, .price .from{ color:#6b7280; font-weight:600; }
  </style>
</head>
<body class="villas-page">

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
            <li><a href="villas.php">Villas</a></li>
            <li><a href="vehicles.php">Vehicles</a></li>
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

  <section class="villas-hero">
    <div class="container">
      <h1>All Villas</h1>
      <p>Browse our full collection of handpicked stays.</p>
    </div>
  </section>

  <main class="listing">
    <div class="container">
      <div class="villa-grid">

        <article class="villa-card">
          <div class="villa-media">
            <img src="Photos/Featured Villas/Garden Retreat with private deck.jpg" alt="Garden Retreat with private deck" loading="lazy">
            <span class="badge rating">★ 4.6</span>
          </div>
          <div class="villa-body">
            <h3 class="villa-title">Garden Retreat</h3>
            <div class="meta"><span>Weligama</span><span>•</span><span>Sleeps 4</span></div>
            <div class="amenities"><span>Garden</span><span>Kitchen</span><span>Wi-Fi</span></div>
            <div class="card-actions">
              <div class="price"><span class="from">From</span> LKR 67,500 <span class="unit">/ night</span></div>
              <a href="villa-garden-retreat.html" class="btn btn-outline">View details</a>
              
            </div>
          </div>
        </article>

        <article class="villa-card">
          <div class="villa-media">
            <img src="Photos/Featured Villas/Cliffside Residence with infinity pool.jpg" alt="Cliffside Residence with infinity pool" loading="lazy">
            <span class="badge rating">★ 4.9</span>
          </div>
          <div class="villa-body">
            <h3 class="villa-title">Cliffside Residence</h3>
            <div class="meta"><span>Unawatuna</span><span>•</span><span>Sleeps 8</span></div>
            <div class="amenities"><span>Infinity pool</span><span>Chef</span><span>Sea view</span></div>
            <div class="card-actions">
              <div class="price"><span class="from">From</span> LKR 61,500 <span class="unit">/ night</span></div>
              <a href="villa-cliffside.html" class="btn btn-outline">View details</a>
            </div>
          </div>
        </article>

        <article class="villa-card">
          <div class="villa-media">
            <img src="Photos/Featured Villas/Cozy Cottage 2.jpg" alt="Cozy Cottage near palm-lined beach" loading="lazy">
            <span class="badge rating">★ 4.4</span>
          </div>
          <div class="villa-body">
            <h3 class="villa-title">Cozy Cottage</h3>
            <div class="meta"><span>Hikkaduwa</span><span>•</span><span>Sleeps 3</span></div>
            <div class="amenities"><span>Beach walk</span><span>AC</span><span>Wi-Fi</span></div>
            <div class="card-actions">
              <div class="price"><span class="from">From</span> LKR 45,000 <span class="unit">/ night</span></div>
              <a href="villa-cozy-cottage.html" class="btn btn-outline">View details</a>
            </div>
          </div>
        </article>

        <article class="villa-card">
          <div class="villa-media">
            <img src="Photos/Featured Villas/Lagoon House/Lagoon House.jpg" alt="Lagoon House with kayak access" loading="lazy">
            <span class="badge rating">★ 4.7</span>
          </div>
          <div class="villa-body">
            <h3 class="villa-title">Lagoon House</h3>
            <div class="meta"><span>Galle</span><span>•</span><span>Sleeps 5</span></div>
            <div class="amenities"><span>Kayaks</span><span>Deck</span><span>Wi-Fi</span></div>
            <div class="card-actions">
              <div class="price"><span class="from">From</span> LKR 44,500 <span class="unit">/ night</span></div>
              <a href="villa-lagoon-house.html" class="btn btn-outline">View details</a>
            </div>
          </div>
        </article>

        <article class="villa-card">
          <div class="villa-media">
            <img src="Photos/Featured Villas/Palm Grove Villa with long pool.jpg" alt="Palm Grove Villa with long pool" loading="lazy">
            <span class="badge rating">★ 4.8</span>
          </div>
          <div class="villa-body">
            <h3 class="villa-title">Palm Grove Villa</h3>
            <div class="meta"><span>Matara</span><span>•</span><span>Sleeps 7</span></div>
            <div class="amenities"><span>Pool</span><span>Garden</span><span>Chef</span></div>
            <div class="card-actions">
              <div class="price"><span class="from">From</span> LKR 48,500 <span class="unit">/ night</span></div>
              <a href="villa-palm-grove.html" class="btn btn-outline">View details</a>
            </div>
          </div>
        </article>

        <article class="villa-card">
          <div class="villa-media">
            <img src="Photos/Featured Villas/Tea Hills Bungalow morning mist.jpg" alt="Tea Hills Bungalow morning mist" loading="lazy">
            <span class="badge rating">★ 4.5</span>
          </div>
          <div class="villa-body">
            <h3 class="villa-title">Tea Hills Bungalow</h3>
            <div class="meta"><span>Ella</span><span>•</span><span>Sleeps 4</span></div>
            <div class="amenities"><span>Mountain view</span><span>Fireplace</span><span>Wi-Fi</span></div>
            <div class="card-actions">
              <div class="price"><span class="from">From</span> LKR 58,500 <span class="unit">/ night</span></div>
              <a href="villa-tea-hills.html" class="btn btn-outline">View details</a>
            </div>
          </div>
        </article>

        <article class="villa-card">
          <div class="villa-media">
            <img src="Photos/Featured Villas/Coral Bay House steps from the shore.jpg" alt="Coral Bay House steps from the shore" loading="lazy">
            <span class="badge rating">★ 4.7</span>
          </div>
          <div class="villa-body">
            <h3 class="villa-title">Coral Bay House</h3>
            <div class="meta"><span>Talpe</span><span>•</span><span>Sleeps 6</span></div>
            <div class="amenities"><span>Beachfront</span><span>BBQ</span><span>Wi-Fi</span></div>
            <div class="card-actions">
              <div class="price"><span class="from">From</span> LKR 42,000 <span class="unit">/ night</span></div>
              <a href="villa-coral-bay.html" class="btn btn-outline">View details</a>
            </div>
          </div>
        </article>
      </div>
    </div>
  </main>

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

  <script>
    (function () {
      const toggle = document.getElementById('nav-toggle');
      document.querySelectorAll('.nav-menu a').forEach(a => {
        a.addEventListener('click', () => { if (toggle) toggle.checked = false; });
      });

      // Handle Book Now buttons
      document.querySelectorAll('.book-btn').forEach(btn => {
        btn.addEventListener('click', function() {
          const villaName = this.dataset.villa;
          const villaRate = this.dataset.rate;
          
          // Build URL with villa data
          const url = new URL('package.html', window.location.origin);
          url.searchParams.set('apply', '1');
          url.searchParams.set('villa', villaName);
          url.searchParams.set('villaRate', villaRate);
          
          // Redirect to package page
          window.location.href = url.toString();
        });
      });
    })();
  </script>
</body>
</html>