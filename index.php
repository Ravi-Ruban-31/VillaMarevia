<?php 
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Villa Marevia</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- Header -->
  <header class="site-header">
    <div class="container nav-row">
      <!-- Brand now links to hero/top -->
      <a href="#hero" class="brand" aria-label="Villa Marevia home">
        <img src="logo.png" alt="Villa Marevia logo" class="logo-img" />
        <span class="brand-text">Villa Marevia</span>
      </a>

      <nav class="primary-nav" aria-label="Primary">
        <!-- Mobile toggle (CSS only) -->
        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-hidden="true">
        <label for="nav-toggle" class="nav-toggle-label" aria-label="Toggle menu" aria-controls="nav-panel"></label>

        <div id="nav-panel" class="nav-inner">
          <ul class="nav-menu">
            <li><a href="#villas">Villas</a></li>
            <li><a href="#vehicles">Vehicles</a></li>
            <li><a href="#guides">Guides</a></li>
            <li><a href="#experiences">Experiences</a></li>
            <li><a href="#about">About</a></li>
          </ul>

          <div class="nav-cta">
    <?php if (isLoggedIn()): ?>
      
        <div class="user-menu">
            <span class="user-greeting">Hello, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <?php if (isAdmin()): ?>
                <a class="btn btn-outline" href="admin_dashboard.php">Admin Dashboard</a>
            <?php elseif (isGuide()): ?>
                <a class="btn btn-outline" href="guide_dashboard.php">Guide Dashboard</a>
            <?php else: ?>
                <a class="btn btn-outline" href="user_dashboard.php">My Bookings</a>
            <?php endif; ?>
            <a class="btn btn-outline" href="logout.php">Logout</a>
        </div>
    <?php else: ?>
        <a class="btn btn-outline" href="login.php">Sign in</a>
        <a class="btn btn-primary" href="register.php">Sign up</a>
    <?php endif; ?>
    <a class="btn btn-primary" href="package.php">Book now</a>
</div>
          </div>
        </div>
      </nav>
    </div>
  </header>

  <!-- Hero -->
<section id="hero" class="hero">
    <div class="hero-inner container">
      <div class="hero-copy">
        <h1>Find your perfect stay</h1>
        <p>Search villas, vehicles, and guides in one place.</p>
      </div>
  </div>
</section>

<!-- Featured Villas -->
<section id="villas" class="featured-villas">
    <div class="container">
      <div class="section-head">
        <h2>Featured Villas</h2>
        <p>Handpicked stays for your next trip</p>
      </div>

    <div class="villa-grid">
      <!-- Card 1 -->
      <article class="villa-card">
        <div class="villa-media">
          <img src="./Photos/Featured Villas/Ocean View Villa 2.jpg" alt="Ocean View Villa with infinity pool" loading="lazy">
          <ul class="badges">
            <li>Beachfront</li>
            <li>Pool</li>
          </ul>
          <button class="wish" aria-label="Save Ocean View Villa"></button>
        </div>
        <div class="villa-body">
          <h3 class="villa-title">Ocean View Villa</h3>
          <div class="meta">
            <span class="rating" aria-label="Rating 4.8 out of 5">★ 4.8</span>
            <span class="dot" aria-hidden="true">•</span>
            <span class="capacity">Sleeps 6</span>
          </div>
          <div class="amenities">
            <span>Sea view</span><span>Free Wi-Fi</span><span>Kitchen</span>
          </div>
          <div class="card-actions">
            <div class="price"><span class="from">From</span> LKR 65,500 <span class="unit">/ night</span></div>
            <a href="villa-ocean-view.html" class="btn btn-primary">View details</a>
          </div>
        </div>
      </article>

      <!-- Card 2 -->
      <article class="villa-card">
        <div class="villa-media">
          <img src="./Photos/Featured Villas/Luxury Retreat.png" alt="Luxury Retreat with garden" loading="lazy">
          <ul class="badges">
            <li>Private Chef</li>
          </ul>
          <button class="wish" aria-label="Save Luxury Retreat"></button>
        </div>
        <div class="villa-body">
          <h3 class="villa-title">Luxury Retreat</h3>
          <div class="meta">
            <span class="rating">★ 4.9</span>
            <span class="dot">•</span>
            <span class="capacity">Sleeps 4</span>
          </div>
          <div class="amenities">
            <span>Garden</span><span>Aircon</span><span>Breakfast</span>
          </div>
          <div class="card-actions">
            <div class="price"><span class="from">From</span> LKR 96,704 <span class="unit">/ night</span></div>
            <a href="villa-luxury-retreat.html" class="btn btn-primary">View details</a>
          </div>
        </div>
      </article>

      <!-- Card 3 -->
      <article class="villa-card">
        <div class="villa-media">
          <img src="./Photos/Featured Villas/Family Paradise.png" alt="Family Paradise near beach" loading="lazy">
          <ul class="badges">
            <li>Family</li>
            <li>Near Beach</li>
          </ul>
          <button class="wish" aria-label="Save Family Paradise"></button>
        </div>
        <div class="villa-body">
          <h3 class="villa-title">Family Paradise</h3>
          <div class="meta">
            <span class="rating">★ 4.7</span>
            <span class="dot">•</span>
            <span class="capacity">Sleeps 8</span>
          </div>
          <div class="amenities">
            <span>Parking</span><span>Play area</span><span>Washer</span>
          </div>
          <div class="card-actions">
            <div class="price"><span class="from">From</span> LKR 54,396 <span class="unit">/ night</span></div>
            <a href="villa-family-paradise.html" class="btn btn-primary">View details</a>
          </div>
        </div>
      </article>
    </div>

    <div class="section-actions">
      <a href="villas.php" class="btn btn-outline" aria-label="Browse all villas">Browse all villas</a>
    </div>
  </div>
</section>

<!-- Experiences at Marevia -->
<section id="experiences" class="experiences">
    <div class="container">
      <div class="section-head">
        <h2>Experiences</h2>
        <p>Make your stay unforgettable</p>
      </div>

    <!-- Optional category chips -->
    <div class="chip-row" aria-label="Experience categories">
      <button class="chip is-active" type="button">All</button>
      <button class="chip" type="button">Relax</button>
      <button class="chip" type="button">Adventure</button>
      <button class="chip" type="button">Food</button>
      <button class="chip" type="button">Culture</button>
      <button class="chip" type="button">Family</button>
    </div>

    <div class="exp-grid">
      <!-- Card 1 -->
      <article class="exp-card">
        <div class="exp-media">
          <img src="./Photos/Experiences/Sunset Cruise2.jpg" alt="Sunset Cruise on the coast" loading="lazy">
          <span class="badge duration">2–3 hrs</span>
        </div>
        <div class="exp-body">
          <h3>Sunset Cruise</h3>
          <p class="desc">Sail the coastline with light snacks and soft drinks.</p>
          <div class="exp-meta">
            <span>Relax</span><span class="dot" aria-hidden="true">•</span><span>Offshore</span>
          </div>
          <div class="exp-actions">
            <div class="price"><span class="from">From</span> LKR 18,500 <span class="unit">/ person</span></div>
            <a href="exp-sunset-cruise.html" class="btn btn-primary">View details</a>
          </div>
        </div>
      </article>

      <!-- Card 2 -->
      <article class="exp-card">
        <div class="exp-media">
          <img src="./Photos/Experiences/Private Chef Dinner.png" alt="Private Chef experience" loading="lazy">
          <span class="badge duration">3–4 hrs</span>
        </div>
        <div class="exp-body">
          <h3>Private Chef Dinner</h3>
          <p class="desc">A seasonal tasting menu prepared in your villa.</p>
          <div class="exp-meta">
            <span>Food</span><span class="dot">•</span><span>In-villa</span>
          </div>
          <div class="exp-actions">
            <div class="price"><span class="from">From</span> LKR 24,500 <span class="unit">/ person</span></div>
            <a href="exp-private-chef.html" class="btn btn-primary">View details</a>
          </div>
        </div>
      </article>

      <!-- Card 3 -->
      <article class="exp-card">
        <div class="exp-media">
          <img src="./Photos/Experiences/Spa & Massage.png" alt="Spa and massage session" loading="lazy">
          <span class="badge duration">90 mins</span>
        </div>
        <div class="exp-body">
          <h3>Spa & Massage</h3>
          <p class="desc">A calming massage with local oils and gentle music.</p>
          <div class="exp-meta">
            <span>Relax</span><span class="dot">•</span><span>In-villa</span>
          </div>
          <div class="exp-actions">
            <div class="price"><span class="from">From</span> LKR 12,500 <span class="unit">/ person</span></div>
            <a href="exp-spa-massage.html" class="btn btn-primary">View details</a>
          </div>
        </div>
      </article>

      <!-- Card 4 -->
      <article class="exp-card">
        <div class="exp-media">
          <img src="./Photos/Experiences/Island Highlights Tour.png" alt="Island tour in a tuk-tuk" loading="lazy">
          <span class="badge duration">Half day</span>
        </div>
        <div class="exp-body">
          <h3>Island Highlights Tour</h3>
          <p class="desc">Local guide, hidden spots, and photo stops.</p>
          <div class="exp-meta">
            <span>Culture</span><span class="dot">•</span><span>Multiple stops</span>
          </div>
          <div class="exp-actions">
            <div class="price"><span class="from">From</span> LKR 21,500 <span class="unit">/ person</span></div>
            <a href="exp-island-highlights.html" class="btn btn-primary">View details</a>
          </div>
        </div>
      </article>

      <!-- Card 5 -->
      <article class="exp-card">
        <div class="exp-media">
          <img src="./Photos/Experiences/Surf Lessons2.png" alt="Surf lesson on a sandy beach" loading="lazy">
          <span class="badge duration">2 hrs</span>
        </div>
        <div class="exp-body">
          <h3>Surf Lessons</h3>
          <p class="desc">Beginner friendly class with board rental.</p>
          <div class="exp-meta">
            <span>Adventure</span><span class="dot">•</span><span>Beach</span>
          </div>
          <div class="exp-actions">
            <div class="price"><span class="from">From</span> LKR 9,500 <span class="unit">/ person</span></div>
            <a href="exp-surf-lessons.html" class="btn btn-primary">View details</a>
          </div>
        </div>
      </article>

      <!-- Card 6 -->
      <article class="exp-card">
        <div class="exp-media">
          <img src="./Photos/Experiences/Sunrise Yoga.png" alt="Sunrise yoga by the garden" loading="lazy">
          <span class="badge duration">60 mins</span>
        </div>
        <div class="exp-body">
          <h3>Sunrise Yoga</h3>
          <p class="desc">Gentle flow class in the garden at dawn.</p>
          <div class="exp-meta">
            <span>Relax</span><span class="dot">•</span><span>Garden</span>
          </div>
          <div class="exp-actions">
            <div class="price"><span class="from">From</span> LKR 6,500 <span class="unit">/ person</span></div>
            <a href="exp-sunrise-yoga.html" class="btn btn-primary">View details</a>
          </div>
        </div>
      </article>
    </div>

    <div class="section-actions">
      <a href="package.php" class="btn btn-primary" aria-label="Build your package">Build your package</a>
    </div>
  </div>
</section>

<!-- Available Vehicles (Optional strip) -->
<section id="vehicles" class="vehicles-strip" aria-labelledby="vehicles-title">
    <div class="container">
      <div class="strip-head">
        <h2 id="vehicles-title">Available Vehicles</h2>
        <p>Airport transfers, day trips & multi-day hires</p>
      </div>

    <div class="strip-wrap">
      <div class="strip scroller" aria-label="Vehicle options (horizontal scroll)">
        <!-- Card 1 -->
        <article class="vehicle-card">
          <div class="vehicle-media">
            <img src="./Photos/Vehicles/Sedan.png" alt="Sedan — Toyota Axio or similar" loading="lazy">
            <span class="badge price">LKR 10,500 <span class="unit">/ day</span></span>
            <span class="badge tag">With driver</span>
          </div>
          <div class="vehicle-body">
            <h3 class="vehicle-title">Sedan</h3>
            <div class="v-meta">
              <span>4 seats</span><span class="dot" aria-hidden="true">•</span>
              <span>Automatic</span><span class="dot" aria-hidden="true">•</span>
              <span>2 bags</span>
            </div>
            <div class="v-actions">
              <a class="btn btn-primary"
                  href="package.php?vehicle=Sedan&vehicleRate=10500&apply=1">
                  Add to trip
              </a>
            </div>
          </div>
        </article>

        <!-- Card 2 -->
        <article class="vehicle-card">
          <div class="vehicle-media">
            <img src="./Photos/Vehicles/SUV.png" alt="SUV — Toyota RAV4 or similar" loading="lazy">
            <span class="badge price">LKR 15,500 <span class="unit">/ day</span></span>
          </div>
          <div class="vehicle-body">
            <h3 class="vehicle-title">SUV</h3>
            <div class="v-meta">
              <span>5 seats</span><span class="dot">•</span>
              <span>Automatic</span><span class="dot">•</span>
              <span>3 bags</span>
            </div>
            <div class="v-actions">
              <a class="btn btn-primary"
                href="package.php?vehicle=SUV&vehicleRate=15500&apply=1">
                Add to trip
              </a>
            </div>
          </div>
        </article>

        <!-- Card 3 -->
        <article class="vehicle-card">
          <div class="vehicle-media">
            <img src="./Photos/Vehicles/Passenger Van 2.jpg" alt="Passenger Van — Toyota HiAce or similar" loading="lazy">
            <span class="badge price">LKR 22,000 <span class="unit">/ day</span></span>
            <span class="badge tag">Great for groups</span>
          </div>
          <div class="vehicle-body">
            <h3 class="vehicle-title">Passenger Van</h3>
            <div class="v-meta">
              <span>9–12 seats</span><span class="dot">•</span>
              <span>Manual</span><span class="dot">•</span>
              <span>5+ bags</span>
            </div>
            <div class="v-actions">
              <a class="btn btn-primary"
                href="package.php?vehicle=Passenger%20Van&vehicleRate=22000&apply=1">
                Add to trip
              </a>
            </div>
          </div>
        </article>

        <!-- Card 4 -->
        <article class="vehicle-card">
          <div class="vehicle-media">
            <img src="./Photos/Vehicles/Scooter 125cc2.jpg" alt="Scooter — 125cc" loading="lazy">
            <span class="badge price">LKR 3,500 <span class="unit">/ day</span></span>
          </div>
          <div class="vehicle-body">
            <h3 class="vehicle-title">Scooter 125cc</h3>
            <div class="v-meta">
              <span>2 seats</span><span class="dot">•</span>
              <span>Auto</span><span class="dot">•</span>
              <span>1 bag</span>
            </div>
            <div class="v-actions">
              <a class="btn btn-primary"
                href="package.php?vehicle=Scooter%20125cc&vehicleRate=3500&apply=1">
                Add to trip
              </a>
            </div>
          </div>
        </article>

        <!-- Card 5 -->
        <article class="vehicle-card">
          <div class="vehicle-media">
            <img src="./Photos/Vehicles/safari-jeep 4x4.jpg" alt="4x4 Jeep — off-road ready" loading="lazy">
            <span class="badge price">LKR 24,500 <span class="unit">/ day</span></span>
            <span class="badge tag">Adventure</span>
          </div>
          <div class="vehicle-body">
            <h3 class="vehicle-title">4×4 Jeep</h3>
            <div class="v-meta">
              <span>4 seats</span><span class="dot">•</span>
              <span>Manual</span><span class="dot">•</span>
              <span>3 bags</span>
            </div>
            <div class="v-actions">
              <a class="btn btn-primary"
                href="package.php?vehicle=4x4%20Jeep&vehicleRate=24500&apply=1">
                Add to trip
              </a>
            </div>
          </div>
        </article>
      </div>
    </div>

    <div class="section-actions">
      <a href="vehicles.php" class="btn btn-outline" aria-label="See all vehicles">See all vehicles</a>
    </div>
  </div>
</section>

<!-- Top Guides -->
<section id="guides" class="top-guides" aria-labelledby="guides-title">
    <div class="container">
      <div class="section-head">
        <h2 id="guides-title">Top Guides</h2>
        <p>Local experts to elevate your trip</p>
      </div>

    <div class="guides-grid">
      <!-- Guide 1 -->
      <article class="guide-card">
        <div class="guide-media">
          <img src="./Photos/Guides/Guides1.png" alt="Guide Anika Perera" loading="lazy">
          <span class="badge verify">Verified</span>
        </div>
        <div class="guide-body">
          <h3 class="guide-name">Anika Perera</h3>
          <div class="g-meta">
            <span class="rating" aria-label="Rating 4.9 out of 5">★ 4.9</span>
            <span class="dot" aria-hidden="true">•</span>
            <span class="langs">English · Sinhala</span>
          </div>
          <p class="guide-desc">History and food walks in Galle Fort.</p>
          <div class="skills">
            <span>Culture</span><span>Street food</span><span>Photography</span>
          </div>
          <div class="g-actions">
            <div class="price"><span class="from">From</span> LKR 8500 <span class="unit">/ hour</span></div>
            <a class="btn btn-primary"
              href="package.php?guide=Anika%20Perera&guideRate=8500&apply=1">
              Add to package
            </a>
          </div>
          <div class="g-availability">
            <span class="slot">Next slots: Tue 10:00, Wed 16:00</span>
          </div>
        </div>
      </article>

      <!-- Guide 2 -->
      <article class="guide-card">
        <div class="guide-media">
          <img src="./Photos/Guides/Guides2.png" alt="Guide Dilan Fernando" loading="lazy">
          <span class="badge verify">Verified</span>
        </div>
        <div class="guide-body">
          <h3 class="guide-name">Dilan Fernando</h3>
          <div class="g-meta">
            <span class="rating">★ 4.8</span>
            <span class="dot">•</span>
            <span class="langs">English · German</span>
          </div>
          <p class="guide-desc">Wildlife and tea country day trips.</p>
          <div class="skills">
            <span>Wildlife</span><span>Tea trails</span><span>Hiking</span>
          </div>
          <div class="g-actions">
            <div class="price"><span class="from">From</span> LKR 7500 <span class="unit">/ hour</span></div>
            <a class="btn btn-primary"
              href="package.php?guide=Dilan%20Fernando&guideRate=7500&apply=1">
              Add to package
            </a>
          </div>
          <div class="g-availability">
            <span class="slot">Next slots: Thu 09:00, Sat 15:00</span>
          </div>
        </div>
      </article>

      <!-- Guide 3 -->
      <article class="guide-card">
        <div class="guide-media">
          <img src="./Photos/Guides/Guides3.png" alt="Guide Tharushi Jayasuriya" loading="lazy">
          <span class="badge verify">Verified</span>
        </div>
        <div class="guide-body">
          <h3 class="guide-name">Tharushi Jayasuriya</h3>
          <div class="g-meta">
            <span class="rating">★ 4.7</span>
            <span class="dot">•</span>
            <span class="langs">English · Tamil</span>
          </div>
          <p class="guide-desc">Temple etiquette and local markets.</p>
          <div class="skills">
            <span>Culture</span><span>Markets</span><span>Family</span>
          </div>
          <div class="g-actions">
            <div class="price"><span class="from">From</span> LKR 8000 <span class="unit">/ hour</span></div>
            <a class="btn btn-primary"
              href="package.php?guide=Tharushi%20Jayasuriya&guideRate=8000&apply=1">
              Add to package
            </a>
          </div>
          <div class="g-availability">
            <span class="slot">Next slots: Fri 14:00, Sun 10:00</span>
          </div>
        </div>
      </article>

      <!-- Guide 4 -->
      <article class="guide-card">
        <div class="guide-media">
          <img src="./Photos/Guides/Guides4.png" alt="Guide Nuwan Pathirana" loading="lazy">
          <span class="badge verify">Verified</span>
        </div>
        <div class="guide-body">
          <h3 class="guide-name">Nuwan Pathirana</h3>
          <div class="g-meta">
            <span class="rating">★ 4.8</span>
            <span class="dot">•</span>
            <span class="langs">English · French</span>
          </div>
          <p class="guide-desc">Surf spots and coastal photo tours.</p>
          <div class="skills">
            <span>Surf</span><span>Photography</span><span>Coastline</span>
          </div>
          <div class="g-actions">
            <div class="price"><span class="from">From</span> LKR 7800 <span class="unit">/ hour</span></div>
            <a class="btn btn-primary"
              href="package.php?guide=Nuwan%20Pathirana&guideRate=7800&apply=1">
              Add to package
            </a>
          </div>
          <div class="g-availability">
            <span class="slot">Next slots: Mon 08:00, Wed 17:00</span>
          </div>
        </div>
      </article>
    </div>

    <div class="section-actions">
      <a href="guides.php" class="btn btn-outline" aria-label="See all guides">See all guides</a>
    </div>
  </div>
</section>

<!-- Why Choose Villa Marevia -->
<section id="about" class="why" aria-labelledby="why-title">
    <div class="container">
      <div class="section-head">
        <h2 id="why-title">Why Choose Villa Marevia</h2>
        <p>Four reasons guests love staying with us</p>
      </div>

    <div class="why-grid">
      <!-- Pillar 1 -->
      <article class="why-card">
        <div class="why-icon">
          <!-- Location pin -->
          <svg width="44" height="44" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.6"/>
            <circle cx="12" cy="10" r="2.8" fill="none" stroke="currentColor" stroke-width="1.6"/>
          </svg>
        </div>
        <h3 class="why-title">Prime Location</h3>
        <p class="why-desc">Beach access, cafes, and day trips within minutes. Easy transfers from the airport.</p>
      </article>

      <!-- Pillar 2 -->
      <article class="why-card">
        <div class="why-icon">
          <!-- Spark/star -->
          <svg width="44" height="44" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 3l2.1 4.9L19 10l-4.9 2.1L12 17l-2.1-4.9L5 10l4.9-2.1L12 3Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
            <path d="M4 19l1.5-1.5M20 5l-1.5 1.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
          </svg>
        </div>
        <h3 class="why-title">Curated Experiences</h3>
        <p class="why-desc">Private chef dinners, spa at your villa, surf lessons, and guided island tours.</p>
      </article>

      <!-- Pillar 3 -->
      <article class="why-card">
        <div class="why-icon">
          <!-- Shield -->
          <svg width="44" height="44" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 3l7 3v5.5c0 4.2-2.8 8-7 9.5-4.2-1.5-7-5.3-7-9.5V6l7-3Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
            <path d="M8.8 12.2l2.2 2.2 4.2-4.2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>
        <h3 class="why-title">Secure Payments</h3>
        <p class="why-desc">PCI-compliant checkout, instant confirmations, and clear pricing with no hidden fees.</p>
      </article>

      <!-- Pillar 4 -->
      <article class="why-card">
        <div class="why-icon">
          <!-- Headset / support -->
          <svg width="44" height="44" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M6 12a6 6 0 0 1 12 0v5a3 3 0 0 1-3 3h-3" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
            <path d="M6 12v6a2 2 0 0 0 2 2h2v-6H6Zm10 0h-4v6h3a1 1 0 0 0 1-1v-5Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
          </svg>
        </div>
        <h3 class="why-title">24/7 Support</h3>
        <p class="why-desc">Real people on chat and phone to help with changes, add-ons, and local tips.</p>
      </article>
    </div>

    <!-- Optional trust row -->
    <ul class="why-trust" aria-label="Trust highlights">
      <li>Instant confirmation</li>
      <li>Flexible cancellation</li>
      <li>No hidden fees</li>
    </ul>
  </div>
</section>

<!-- Live Availability Snapshot -->
<section class="availability" id="availability" aria-labelledby="availability-title">
    <div class="container">
      <div class="section-head">
        <h2 id="availability-title">Live Availability Snapshot</h2>
        <p>Plan with confidence</p>
      </div>

    <!-- Legend -->
    <ul class="avail-legend" aria-label="Availability legend">
      <li><span class="swatch available"></span>Available</li>
      <li><span class="swatch limited"></span>Limited</li>
      <li><span class="swatch booked"></span>Booked</li>
      <li><span class="swatch outside"></span>Not in month</li>
    </ul>

    <div class="cal-group" role="group" aria-label="Monthly calendars">
      <!-- Calendar: September 2025 -->
      <section class="calendar" aria-labelledby="cal-sep-2025">
        <header class="cal-head">
          <h3 id="cal-sep-2025" class="cal-title">September 2025</h3>
          <span class="cal-note">Local timezone</span>
        </header>

        <!-- Weekday header -->
        <div class="dow-grid" role="row">
          <div class="dow" role="columnheader" aria-label="Sunday">Sun</div>
          <div class="dow" role="columnheader" aria-label="Monday">Mon</div>
          <div class="dow" role="columnheader" aria-label="Tuesday">Tue</div>
          <div class="dow" role="columnheader" aria-label="Wednesday">Wed</div>
          <div class="dow" role="columnheader" aria-label="Thursday">Thu</div>
          <div class="dow" role="columnheader" aria-label="Friday">Fri</div>
          <div class="dow" role="columnheader" aria-label="Saturday">Sat</div>
        </div>

        <!-- 6x7 grid (Sun–Sat), fill statuses as needed -->
        <div class="cal-grid" role="rowgroup">
          <!-- Row 1 -->
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-08-31" aria-label="Sunday August 31, 2025 – Not in month"><span class="num">31</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-01" aria-label="Monday September 1, 2025 – Available"><span class="num">1</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-02" aria-label="Tuesday September 2, 2025 – Available"><span class="num">2</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-03" aria-label="Wednesday September 3, 2025 – Available"><span class="num">3</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-04" aria-label="Thursday September 4, 2025 – Available"><span class="num">4</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-05" aria-label="Friday September 5, 2025 – Available"><span class="num">5</span></div>
          <div class="day limited" role="gridcell" tabindex="-1" data-date="2025-09-06" aria-label="Saturday September 6, 2025 – Limited"><span class="num">6</span></div>

          <!-- Row 2 -->
          <div class="day limited" role="gridcell" tabindex="-1" data-date="2025-09-07" aria-label="Sunday September 7, 2025 – Limited"><span class="num">7</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-08" aria-label="Monday September 8, 2025 – Available"><span class="num">8</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-09" aria-label="Tuesday September 9, 2025 – Available"><span class="num">9</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-10" aria-label="Wednesday September 10, 2025 – Available"><span class="num">10</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-11" aria-label="Thursday September 11, 2025 – Available"><span class="num">11</span></div>
          <div class="day booked" role="gridcell" tabindex="-1" data-date="2025-09-12" aria-label="Friday September 12, 2025 – Booked"><span class="num">12</span></div>
          <div class="day booked" role="gridcell" tabindex="-1" data-date="2025-09-13" aria-label="Saturday September 13, 2025 – Booked"><span class="num">13</span></div>

          <!-- Row 3 -->
          <div class="day booked" role="gridcell" tabindex="-1" data-date="2025-09-14" aria-label="Sunday September 14, 2025 – Booked"><span class="num">14</span></div>
          <div class="day available today" role="gridcell" tabindex="-1" data-date="2025-09-15" aria-label="Monday September 15, 2025 – Today · Available"><span class="num">15</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-16" aria-label="Tuesday September 16, 2025 – Available"><span class="num">16</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-17" aria-label="Wednesday September 17, 2025 – Available"><span class="num">17</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-18" aria-label="Thursday September 18, 2025 – Available"><span class="num">18</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-19" aria-label="Friday September 19, 2025 – Available"><span class="num">19</span></div>
          <div class="day limited" role="gridcell" tabindex="-1" data-date="2025-09-20" aria-label="Saturday September 20, 2025 – Limited"><span class="num">20</span></div>

          <!-- Row 4 -->
          <div class="day limited" role="gridcell" tabindex="-1" data-date="2025-09-21" aria-label="Sunday September 21, 2025 – Limited"><span class="num">21</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-22" aria-label="Monday September 22, 2025 – Available"><span class="num">22</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-23" aria-label="Tuesday September 23, 2025 – Available"><span class="num">23</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-24" aria-label="Wednesday September 24, 2025 – Available"><span class="num">24</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-25" aria-label="Thursday September 25, 2025 – Available"><span class="num">25</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-26" aria-label="Friday September 26, 2025 – Available"><span class="num">26</span></div>
          <div class="day booked" role="gridcell" tabindex="-1" data-date="2025-09-27" aria-label="Saturday September 27, 2025 – Booked"><span class="num">27</span></div>

          <!-- Row 5 -->
          <div class="day booked" role="gridcell" tabindex="-1" data-date="2025-09-28" aria-label="Sunday September 28, 2025 – Booked"><span class="num">28</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-29" aria-label="Monday September 29, 2025 – Available"><span class="num">29</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-09-30" aria-label="Tuesday September 30, 2025 – Available"><span class="num">30</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-10-01" aria-label="Wednesday October 1, 2025 – Not in month"><span class="num">1</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-10-02" aria-label="Thursday October 2, 2025 – Not in month"><span class="num">2</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-10-03" aria-label="Friday October 3, 2025 – Not in month"><span class="num">3</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-10-04" aria-label="Saturday October 4, 2025 – Not in month"><span class="num">4</span></div>

          <!-- Row 6 -->
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-10-05" aria-label="Sunday October 5, 2025 – Not in month"><span class="num">5</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-10-06" aria-label="Monday October 6, 2025 – Not in month"><span class="num">6</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-10-07" aria-label="Tuesday October 7, 2025 – Not in month"><span class="num">7</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-10-08" aria-label="Wednesday October 8, 2025 – Not in month"><span class="num">8</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-10-09" aria-label="Thursday October 9, 2025 – Not in month"><span class="num">9</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-10-10" aria-label="Friday October 10, 2025 – Not in month"><span class="num">10</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-10-11" aria-label="Saturday October 11, 2025 – Not in month"><span class="num">11</span></div>
        </div>
      </section>

      <!-- Calendar: October 2025 -->
      <section class="calendar" aria-labelledby="cal-oct-2025">
        <header class="cal-head">
          <h3 id="cal-oct-2025" class="cal-title">October 2025</h3>
          <span class="cal-note">Local timezone</span>
        </header>

        <div class="dow-grid" role="row">
          <div class="dow" role="columnheader" aria-label="Sunday">Sun</div>
          <div class="dow" role="columnheader" aria-label="Monday">Mon</div>
          <div class="dow" role="columnheader" aria-label="Tuesday">Tue</div>
          <div class="dow" role="columnheader" aria-label="Wednesday">Wed</div>
          <div class="dow" role="columnheader" aria-label="Thursday">Thu</div>
          <div class="dow" role="columnheader" aria-label="Friday">Fri</div>
          <div class="dow" role="columnheader" aria-label="Saturday">Sat</div>
        </div>

        <div class="cal-grid" role="rowgroup">
          <!-- Row 1 -->
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-09-28" aria-label="Sunday September 28, 2025 – Not in month"><span class="num">28</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-09-29" aria-label="Monday September 29, 2025 – Not in month"><span class="num">29</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-09-30" aria-label="Tuesday September 30, 2025 – Not in month"><span class="num">30</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-01" aria-label="Wednesday October 1, 2025 – Available"><span class="num">1</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-02" aria-label="Thursday October 2, 2025 – Available"><span class="num">2</span></div>
          <div class="day booked" role="gridcell" tabindex="-1" data-date="2025-10-03" aria-label="Friday October 3, 2025 – Booked"><span class="num">3</span></div>
          <div class="day booked" role="gridcell" tabindex="-1" data-date="2025-10-04" aria-label="Saturday October 4, 2025 – Booked"><span class="num">4</span></div>

          <!-- Row 2 -->
          <div class="day booked" role="gridcell" tabindex="-1" data-date="2025-10-05" aria-label="Sunday October 5, 2025 – Booked"><span class="num">5</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-06" aria-label="Monday October 6, 2025 – Available"><span class="num">6</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-07" aria-label="Tuesday October 7, 2025 – Available"><span class="num">7</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-08" aria-label="Wednesday October 8, 2025 – Available"><span class="num">8</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-09" aria-label="Thursday October 9, 2025 – Available"><span class="num">9</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-10" aria-label="Friday October 10, 2025 – Available"><span class="num">10</span></div>
          <div class="day limited" role="gridcell" tabindex="-1" data-date="2025-10-11" aria-label="Saturday October 11, 2025 – Limited"><span class="num">11</span></div>

          <!-- Row 3 -->
          <div class="day limited" role="gridcell" tabindex="-1" data-date="2025-10-12" aria-label="Sunday October 12, 2025 – Limited"><span class="num">12</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-13" aria-label="Monday October 13, 2025 – Available"><span class="num">13</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-14" aria-label="Tuesday October 14, 2025 – Available"><span class="num">14</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-15" aria-label="Wednesday October 15, 2025 – Available"><span class="num">15</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-16" aria-label="Thursday October 16, 2025 – Available"><span class="num">16</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-17" aria-label="Friday October 17, 2025 – Available"><span class="num">17</span></div>
          <div class="day booked" role="gridcell" tabindex="-1" data-date="2025-10-18" aria-label="Saturday October 18, 2025 – Booked"><span class="num">18</span></div>

          <!-- Row 4 -->
          <div class="day booked" role="gridcell" tabindex="-1" data-date="2025-10-19" aria-label="Sunday October 19, 2025 – Booked"><span class="num">19</span></div>
          <div class="day booked" role="gridcell" tabindex="-1" data-date="2025-10-20" aria-label="Monday October 20, 2025 – Booked"><span class="num">20</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-21" aria-label="Tuesday October 21, 2025 – Available"><span class="num">21</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-22" aria-label="Wednesday October 22, 2025 – Available"><span class="num">22</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-23" aria-label="Thursday October 23, 2025 – Available"><span class="num">23</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-24" aria-label="Friday October 24, 2025 – Available"><span class="num">24</span></div>
          <div class="day limited" role="gridcell" tabindex="-1" data-date="2025-10-25" aria-label="Saturday October 25, 2025 – Limited"><span class="num">25</span></div>

          <!-- Row 5 -->
          <div class="day limited" role="gridcell" tabindex="-1" data-date="2025-10-26" aria-label="Sunday October 26, 2025 – Limited"><span class="num">26</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-27" aria-label="Monday October 27, 2025 – Available"><span class="num">27</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-28" aria-label="Tuesday October 28, 2025 – Available"><span class="num">28</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-29" aria-label="Wednesday October 29, 2025 – Available"><span class="num">29</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-30" aria-label="Thursday October 30, 2025 – Available"><span class="num">30</span></div>
          <div class="day available" role="gridcell" tabindex="-1" data-date="2025-10-31" aria-label="Friday October 31, 2025 – Available"><span class="num">31</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-11-01" aria-label="Saturday November 1, 2025 – Not in month"><span class="num">1</span></div>

          <!-- Row 6 -->
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-11-02" aria-label="Sunday November 2, 2025 – Not in month"><span class="num">2</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-11-03" aria-label="Monday November 3, 2025 – Not in month"><span class="num">3</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-11-04" aria-label="Tuesday November 4, 2025 – Not in month"><span class="num">4</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-11-05" aria-label="Wednesday November 5, 2025 – Not in month"><span class="num">5</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-11-06" aria-label="Thursday November 6, 2025 – Not in month"><span class="num">6</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-11-07" aria-label="Friday November 7, 2025 – Not in month"><span class="num">7</span></div>
          <div class="day disabled is-outside" role="gridcell" tabindex="-1" data-date="2025-11-08" aria-label="Saturday November 8, 2025 – Not in month"><span class="num">8</span></div>
        </div>
      </section>
    </div>

    <div class="section-actions">
      <a href="availability.html?villa=Ocean%20View%20Villa" class="btn btn-outline">Check all dates</a>
    </div>
  </div>
</section>

<!-- Reviews & Stories -->
<section class="reviews" id="reviews" aria-labelledby="reviews-title">
    <div class="container">
      <div class="section-head">
        <h2 id="reviews-title">Reviews & Stories</h2>
        <p>Real stays. Real memories.</p>
      </div>

    <!-- Stories strip (photo highlights) -->
    <div class="stories-wrap">
      <div class="stories scroller" aria-label="Guest photo stories (horizontal scroll)">
        <figure class="story">
          <img src="./Photos/Reviews & Stories/Sunset swim.jpg" alt="Sunset by the pool" loading="lazy">
          <figcaption>Sunset swim</figcaption>
        </figure>

        <figure class="story">
          <img src="./Photos/Reviews & Stories/Chef’s table.webp" alt="Private chef plating dishes" loading="lazy">
          <figcaption>Chef’s table</figcaption>
        </figure>

        <figure class="story">
          <img src="./Photos/Reviews & Stories/Family brunch.jpg" alt="Family breakfast on the terrace" loading="lazy">
          <figcaption>Family brunch</figcaption>
        </figure>

        <figure class="story">
          <img src="./Photos/Reviews & Stories/Garden yoga.jpg" alt="Yoga session in the garden" loading="lazy">
          <figcaption>Garden yoga</figcaption>
        </figure>

        <figure class="story">
          <img src="./Photos/Reviews & Stories/Bay cruise.jpg" alt="Boat leaving the bay at dusk" loading="lazy">
          <figcaption>Bay cruise</figcaption>
        </figure>
      </div>
    </div>

    <!-- Reviews grid -->
    <div class="reviews-grid">
      <!-- Review 1 -->
      <article class="review-card" itemprop="review" itemscope itemtype="https://schema.org/Review">
        <header class="review-top">
          <img class="avatar" src="./Photos/Reviews & Stories Peoples/girl1.jpg" alt="Photo of Emma" loading="lazy">
          <div class="who">
            <strong itemprop="author">Emma</strong>
            <span class="meta">Stayed Aug 2025 · Ocean View Villa</span>
          </div>
          <div class="rating" aria-label="Rated 4.9 out of 5">
            <span class="star">★</span><span class="star">★</span><span class="star">★</span><span class="star">★</span><span class="star half">★</span>
          </div>
        </header>

        <p class="review-text" itemprop="reviewBody">
          The place is immaculate and the team helped us plan a chef dinner and a surf class. Smooth check-in and fast replies.
        </p>

        <ul class="proof">
          <li><img src="./Photos/Reviews & Stories Reviews/Dinner setup on the deck.jpg" alt="Dinner setup on the deck" loading="lazy"></li>
          <li><img src="./Photos/Reviews & Stories Reviews/Surf boards by the shore.jpg" alt="Surf boards by the shore" loading="lazy"></li>
        </ul>
      </article>

      <!-- Review 2 -->
      <article class="review-card" itemprop="review" itemscope itemtype="https://schema.org/Review">
        <header class="review-top">
          <img class="avatar" src="./Photos/Reviews & Stories Peoples/malik2.png  " alt="Photo of Malik" loading="lazy">
          <div class="who">
            <strong itemprop="author">Malik</strong>
            <span class="meta">Stayed Jul 2025 · Luxury Retreat</span>
          </div>
          <div class="rating" aria-label="Rated 5.0 out of 5">
            <span class="star">★</span><span class="star">★</span><span class="star">★</span><span class="star">★</span><span class="star">★</span>
          </div>
        </header>

        <p class="review-text" itemprop="reviewBody">
          Favorite part was the spa treatment in-villa. We also loved the breakfast basket. Kids had space to play.
        </p>

        <ul class="proof">
          <li><img src="./Photos/Reviews & Stories Reviews/Spa table with oils.webp" alt="Spa table with oils" loading="lazy"></li>
          <li><img src="./Photos/Reviews & Stories Reviews/Breakfast basket with fruit and pastries.jpg" alt="Breakfast basket with fruit and pastries" loading="lazy"></li>
        </ul>
      </article>

      <!-- Review 3 -->
      <article class="review-card" itemprop="review" itemscope itemtype="https://schema.org/Review">
        <header class="review-top">
          <img class="avatar" src="./Photos/Reviews & Stories Peoples/girl2.jpg" alt="Photo of Sofia" loading="lazy">
          <div class="who">
            <strong itemprop="author">Sofia</strong>
            <span class="meta">Stayed Jun 2025 · Family Paradise</span>
          </div>
          <div class="rating" aria-label="Rated 4.7 out of 5">
            <span class="star">★</span><span class="star">★</span><span class="star">★</span><span class="star">★</span><span class="star off">★</span>
          </div>
        </header>

        <p class="review-text" itemprop="reviewBody">
          Great location near the beach. We booked the island tour with a guide and it was a highlight for the kids.
        </p>

        <ul class="proof">
          <li><img src="./Photos/Reviews & Stories Reviews/Family on tuk-tuk during island tour.jpeg" alt="Family on tuk-tuk during island tour" loading="lazy"></li>
          <li><img src="./Photos/Reviews & Stories Reviews/Kids playing on the beach at sunset.jpg" alt="Kids playing on the beach at sunset" loading="lazy"></li>
        </ul>
      </article>
    </div>

    <div class="section-actions">
      <a href="reviews.html" class="btn btn-outline" aria-label="Read more reviews">Read more reviews</a>
      <a href="write-review.php" class="btn btn-outline">Write a review</a>
  </div>
</section>

<!-- How Booking Works -->
<section class="how" id="how" aria-labelledby="how-title">
    <div class="container">
      <div class="section-head">
        <h2 id="how-title">How Booking Works</h2>
        <p>Transparent, simple steps from search to check-in</p>
      </div>

    <ol class="how-steps" role="list">
      <!-- Step 1 -->
      <li class="step">
        <div class="step-content">
          <div class="step-icon" aria-hidden="true">
            <!-- Search icon -->
            <svg viewBox="0 0 24 24">
              <circle cx="11" cy="11" r="6.5" fill="none" stroke="currentColor" stroke-width="1.8"/>
              <path d="M16 16l4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
          </div>
          <h3>Search</h3>
          <p>Enter dates and guests. Browse villas, guides, and vehicles in one place.</p>
        </div>
      </li>

      <!-- Step 2 -->
      <li class="step">
        <div class="step-content">
          <div class="step-icon" aria-hidden="true">
            <!-- Villa/bed icon -->
            <svg viewBox="0 0 24 24">
              <path d="M3 12h18M3 12V9a2 2 0 0 1 2-2h7a3 3 0 0 1 3 3v2M21 12v3M3 12v3M3 15h18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h3>Select</h3>
          <p>Compare photos, amenities, and reviews. Add vehicles or experiences to your trip.</p>
        </div>
      </li>

      <!-- Step 3 -->
      <li class="step">
        <div class="step-content">
          <div class="step-icon" aria-hidden="true">
            <!-- Card icon -->
            <svg viewBox="0 0 24 24">
              <rect x="3" y="6" width="18" height="12" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/>
              <path d="M3 10h18" fill="none" stroke="currentColor" stroke-width="1.8"/>
              <rect x="6.5" y="13" width="5" height="2.5" rx="0.6" fill="currentColor" opacity=".25"/>
            </svg>
          </div>
          <h3>Pay Securely</h3>
          <p>PCI-compliant checkout with instant confirmation and clear pricing.</p>
        </div>
      </li>

      <!-- Step 4 -->
      <li class="step">
        <div class="step-content">
          <div class="step-icon" aria-hidden="true">
            <!-- Check circle -->
            <svg viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.8"/>
              <path d="M8.5 12.5l2.5 2.5 4.5-5.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h3>Check-in & Enjoy</h3>
          <p>Receive access details and host contact. We’re here 24/7 if you need help.</p>
        </div>
      </li>
    </ol>

    <div class="section-actions">
      <a href="#hero" class="btn btn-primary">Start your search</a>
    </div>
  </div>
</section>

<!-- Map & Getting Here -->
<section class="map-section" id="map" aria-labelledby="map-title">
    <div class="container">
      <div class="section-head">
        <h2 id="map-title">Map & Getting Here</h2>
        <p>We’re easy to reach</p>
      </div>

    <div class="map-grid">
      <!-- Map pane -->
      <div class="map-embed" aria-label="Villa location on map">
       
        <iframe
          title="Map of Villa Marevia"
          loading="lazy"
          allowfullscreen
          referrerpolicy="no-referrer-when-downgrade"
          src="https://www.google.com/maps?q=YOUR_LAT,YOUR_LNG&hl=en&z=14&output=embed">
        </iframe>

        <!-- Overlay actions -->
        <div class="map-actions">
         
          <a class="btn btn-primary" target="_blank" rel="noopener"
             href="https://www.google.com/maps/place/?q=loc:YOUR_LAT,YOUR_LNG">Open in Google Maps</a>
          <a class="btn btn-outline" target="_blank" rel="noopener"
             href="https://www.google.com/maps/dir/?api=1&destination=YOUR_LAT,YOUR_LNG">Get Directions</a>
        </div>
      </div>

      

      <!-- Info pane -->
      <div class="map-info">
        <!-- Address -->
        <div class="info-card">
          <div class="info-icon" aria-hidden="true">
            <!-- pin -->
            <svg viewBox="0 0 24 24"><path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="10" r="2.8" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
          </div>
          <div class="info-body">
            <h3>Address</h3>
            <p>Villa Marevia, 123 Beach Road, Mirissa, Sri Lanka</p>
            <p class="subtle">Coordinates: <code>YOUR_LAT, YOUR_LNG</code></p>
          </div>
        </div>

        <!-- Travel options -->
        <div class="travel-cards">
          <article class="info-card">
            <div class="info-icon" aria-hidden="true">
              <!-- car -->
              <svg viewBox="0 0 24 24"><path d="M3 13h18M5 13l2.5-6h9L19 13M6 17h2M16 17h2M4 17a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="info-body">
              <h3>Airport Transfer</h3>
              <p>Private pickup available. Add it during checkout or contact us to arrange.</p>
            </div>
          </article>

          <article class="info-card">
            <div class="info-icon" aria-hidden="true">
              <!-- route -->
              <svg viewBox="0 0 24 24"><path d="M6 6h2a4 4 0 0 1 4 4v4a4 4 0 0 0 4 4h2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="6" cy="6" r="2" fill="currentColor"/><circle cx="18" cy="18" r="2" fill="currentColor"/></svg>
            </div>
            <div class="info-body">
              <h3>Driving Directions</h3>
              <p>Best route via Southern Expressway (E01). Exit at Matara, then follow the coast road.</p>
            </div>
          </article>

          <article class="info-card">
            <div class="info-icon" aria-hidden="true">
              <!-- train/bus -->
              <svg viewBox="0 0 24 24"><rect x="6" y="3" width="12" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M6 12h12M9 20l-2 1M17 20l2 1" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
            </div>
            <div class="info-body">
              <h3>Public Transport</h3>
              <p>Nearest train: Weligama (12&nbsp;min). Local buses run along the A2 coastal road.</p>
            </div>
          </article>

          <article class="info-card">
            <div class="info-icon" aria-hidden="true">
              <!-- parking -->
              <svg viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M9 16V8h3.5a2.5 2.5 0 0 1 0 5H9" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
            </div>
            <div class="info-body">
              <h3>Parking &amp; Access</h3>
              <p>Free on-site parking for 2 cars. Step-free access available on request.</p>
            </div>
          </article>
        </div>

        <!-- Quick distances -->
        <ul class="distance-list" aria-label="Approximate travel times">
          <li><strong>Beach:</strong> 3–5 min walk</li>
          <li><strong>Galle Fort:</strong> ~45 min drive</li>
          <li><strong>Airport (CMB):</strong> ~2 hr drive</li>
        </ul>

        <div class="section-actions">
          <a class="btn btn-outline" target="_blank" rel="noopener"
             href="https://www.google.com/maps/dir/?api=1&destination=YOUR_LAT,YOUR_LNG">
            Plan your route
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="faq" id="faq" aria-labelledby="faq-title">
    <div class="container">
      <div class="section-head">
        <h2 id="faq-title">FAQ</h2>
        <p>Your questions, answered</p>
      </div>

    <div class="faq-grid">
      <!-- Q1 -->
      <details class="faq-item">
        <summary>
          <h3>What are the check-in and check-out times?</h3>
        </summary>
        <div class="faq-a">
          <p>Check-in is after 2:00 PM and check-out is before 11:00 AM. Early check-in or late check-out may be available on request.</p>
        </div>
      </details>

      <!-- Q2 -->
      <details class="faq-item">
        <summary>
          <h3>What is the cancellation policy?</h3>
        </summary>
        <div class="faq-a">
          <p>Free cancellation up to 7 days before arrival. Inside 7 days, one night is charged. Non-refundable rates are excluded.</p>
        </div>
      </details>

      <!-- Q3 -->
      <details class="faq-item">
        <summary>
          <h3>Do you require a security deposit?</h3>
        </summary>
        <div class="faq-a">
          <p>Yes, a refundable deposit is taken at check-in. It is released within 48 hours after check-out if there are no damages.</p>
        </div>
      </details>

      <!-- Q4 -->
      <details class="faq-item">
        <summary>
          <h3>Are airport transfers available?</h3>
        </summary>
        <div class="faq-a">
          <p>Yes. You can add a private pickup during checkout or contact us with your flight details to arrange it.</p>
        </div>
      </details>

      <!-- Q5 -->
      <details class="faq-item">
        <summary>
          <h3>What payment methods do you accept?</h3>
        </summary>
        <div class="faq-a">
          <p>We accept major cards and secure online payments. Cash on arrival is available for add-ons, subject to confirmation.</p>
        </div>
      </details>

      <!-- Q6 -->
      <details class="faq-item">
        <summary>
          <h3>Is housekeeping included?</h3>
        </summary>
        <div class="faq-a">
          <p>Light daily housekeeping is included. Full cleaning and linen change are provided every three nights or on request.</p>
        </div>
      </details>

      <!-- Q7 -->
      <details class="faq-item">
        <summary>
          <h3>Can I bring pets?</h3>
        </summary>
        <div class="faq-a">
          <p>Small, well-trained pets are welcome in specific villas. A pet fee may apply. Please confirm before booking.</p>
        </div>
      </details>

      <!-- Q8 -->
      <details class="faq-item">
        <summary>
          <h3>Do you have extra beds or cribs?</h3>
        </summary>
        <div class="faq-a">
          <p>Cribs are complimentary on request. Extra beds are subject to availability and may incur an additional fee.</p>
        </div>
      </details>

      <!-- Q9 -->
      <details class="faq-item">
        <summary>
          <h3>How fast is the Wi-Fi?</h3>
        </summary>
        <div class="faq-a">
          <p>Typical speeds are 40–80 Mbps down. If you need wired internet or a backup hotspot, let us know.</p>
        </div>
      </details>

      <!-- Q10 -->
      <details class="faq-item">
        <summary>
          <h3>Can you host small events or photoshoots?</h3>
        </summary>
        <div class="faq-a">
          <p>Yes, by prior approval. Event fees and house rules apply to protect neighbors and the property.</p>
        </div>
      </details>
    </div>

    <div class="section-actions">
      <a href="contact.html" class="btn btn-primary" aria-label="Contact us">Still need help? Contact us</a>
    </div>
  </div>
</section>

<!-- Newsletter / Offers -->
<section class="newsletter" id="newsletter" aria-labelledby="newsletter-title">
    <div class="container">
    <div class="newsletter-card">
      <div class="nl-copy">
        <h2 id="newsletter-title">Get Offers &amp; Updates</h2>
        <p class="nl-sub">Member-only rates, last-minute deals, and seasonal experiences—straight to your inbox.</p>

        <ul class="nl-perks" aria-label="Subscription benefits">
          <li><span class="dot" aria-hidden="true">•</span> Welcome voucher: <strong>10% off</strong> your first stay</li>
          <li><span class="dot" aria-hidden="true">•</span> Early access to new villas</li>
          <li><span class="dot" aria-hidden="true">•</span> Local guides & tips</li>
        </ul>
      </div>

      <form class="nl-form" action="/subscribe" method="post" novalidate>
        <div class="field">
          <label for="nl-email">Email</label>
          <input id="nl-email" name="email" type="email" placeholder="you@example.com" required>
        </div>

        <div class="field two-col">
          <div>
            <label for="nl-name">Full name <span class="muted">(optional)</span></label>
            <input id="nl-name" name="name" type="text" placeholder="Your name">
          </div>
          <div>
            <label for="nl-country">Country <span class="muted">(optional)</span></label>
            <input id="nl-country" name="country" type="text" placeholder="e.g., Sri Lanka">
          </div>
        </div>

        <div class="field">
          <span class="label">I’m interested in</span>
          <div class="chips" role="group" aria-label="Topics">
            <label class="chip">
              <input type="checkbox" name="topics" value="villas" checked>
              <span>Villas</span>
            </label>
            <label class="chip">
              <input type="checkbox" name="topics" value="vehicles">
              <span>Vehicles</span>
            </label>
            <label class="chip">
              <input type="checkbox" name="topics" value="guides">
              <span>Guides</span>
            </label>
            <label class="chip">
              <input type="checkbox" name="topics" value="deals" checked>
              <span>Deals</span>
            </label>
          </div>
        </div>

        <label class="consent">
          <input type="checkbox" name="consent" required>
          <span>I agree to receive emails and understand I can unsubscribe anytime.</span>
        </label>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Subscribe</button>
          <span class="promise">No spam. Unsubscribe in one click.</span>
        </div>

        <p class="policy">By subscribing, you agree to our <a href="/privacy">Privacy Policy</a>.</p>
      </form>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="site-footer" role="contentinfo">
    <div class="container">
    <!-- Top brand row -->
    <div class="ft-top">
      <a href="/" class="brand" aria-label="Villa Marevia home">
        <img src="logo.png" alt="Villa Marevia logo" class="ft-logo">
        <span class="brand-text">Villa Marevia</span>
      </a>
      <p class="tagline">Seaside stays, curated experiences, and effortless planning.</p>
      <ul class="socials" aria-label="Social links">
        <li><a href="#" aria-label="Instagram" class="social-btn">
          <!-- IG -->
          <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="17.4" cy="6.6" r="1.2" fill="currentColor"/></svg>
        </a></li>
        <li><a href="#" aria-label="Facebook" class="social-btn">
          <!-- FB -->
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 8h-2a2 2 0 0 0-2 2v2H9v3h2v6h3v-6h2.1L17 12h-3v-1.2A1.8 1.8 0 0 1 15.8 9H17V8h-2Z" fill="currentColor"/></svg>
        </a></li>
        <li><a href="#" aria-label="YouTube" class="social-btn">
          <!-- YT -->
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12s0-3.4-.4-4.9c-.2-.8-.8-1.4-1.6-1.6C18.4 5 12 5 12 5s-6.4 0-8 .5c-.8.2-1.4.8-1.6 1.6C2 8.6 2 12 2 12s0 3.4.4 4.9c.2.8.8 1.4 1.6 1.6 1.6.5 8 .5 8 .5s6.4 0 8-.5c.8-.2 1.4-.8 1.6-1.6.4-1.5.4-4.9.4-4.9Zm-12 3.2V8.8l4.8 3.2L10 15.2Z" fill="currentColor"/></svg>
        </a></li>
      </ul>
    </div>

    <!-- Link grid -->
    <div class="ft-grid" aria-label="Footer navigation">
      <nav class="ft-col" aria-label="Explore">
        <h3 class="ft-title">Explore</h3>
        <ul class="ft-links">
          <li><a href="villas.html">Villas</a></li>
          <li><a href="index.html#experiences">Experiences</a></li>
          <li><a href="guides.html">Guides</a></li>
          <li><a href="vehicles.html">Vehicles</a></li>
          <li><a href="offers.html">Offers</a></li>
        </ul>
      </nav>

      <nav class="ft-col" aria-label="About">
        <h3 class="ft-title">About</h3>
        <ul class="ft-links">
          <li><a href="/about">Our story</a></li>
          <li><a href="index.html#reviews">Reviews</a></li>
          <li><a href="/gallery">Gallery</a></li>
          <li><a href="/careers">Careers</a></li>
          <li><a href="/blog">Blog</a></li>
        </ul>
      </nav>

      <nav class="ft-col" aria-label="Help">
        <h3 class="ft-title">Help</h3>
        <ul class="ft-links">
          <li><a href="#faq">FAQ</a></li>
          <li><a href="cancellation.html">Cancellation</a></li>
          <li><a href="contact.html">Contact us</a></li>
          <li><a href="/support">24/7 support</a></li>
          <li><a href="/policies/house-rules">House rules</a></li>
        </ul>
      </nav>

      <div class="ft-col" aria-label="Contact">
        <h3 class="ft-title">Contact</h3>
        <address class="ft-address">
          Villa Marevia<br>
          123 Beach Road, Mirissa<br>
          Sri Lanka
        </address>
        <div class="ft-contact">
          <a href="tel:+94112223344">+94 77 917 4880</a> ·
          <a href="mailto:hello@marevia.example">adminmarevia@gmail.com</a>
        </div>

        <!-- Compact sign-up  -->
        <form class="ft-form" action="/subscribe" method="post" novalidate>
          <label for="ft-email" class="sr-only">Email</label>
          <input id="ft-email" type="email" name="email" placeholder="Email for offers" required>
          <button class="btn btn-primary" type="submit">Join</button>
        </form>

        <!-- Payment badges (placeholders) -->
        <div class="ft-payments" aria-label="Accepted payments">
          <span class="pm visa" title="Visa">VISA</span>
          <span class="pm mc" title="Mastercard">MC</span>
          <span class="pm amex" title="American Express">AMEX</span>
        </div>
      </div>
    </div>

    <!-- Bottom bar -->
    <div class="ft-bottom">
      <ul class="legal-links">
        <li><a href="privacy.html">Privacy</a></li>
        <li><a href="terms.html">Terms</a></li>
        <li><a href="cookies.html">Cookies</a></li>
        <li><a href="/sitemap">Sitemap</a></li>
      </ul>

      <div class="copyright">
        © <span id="year">2025</span> Villa Marevia. All rights reserved.
      </div>

      <div class="locale">
        <label for="site-locale" class="sr-only">Language</label>
        <select id="site-locale" name="locale">
          <option selected>English</option>
          <option>Sinhala</option>
          <option>Tamil</option>
          <option>Deutsch</option>
          <option>Français</option>
        </select>
      </div>
    </div>
  </div>
</footer>

<script>
    (function () {
      const toggle = document.getElementById('nav-toggle');
      const links = document.querySelectorAll('.nav-menu a, .nav-cta a');
      links.forEach(a => a.addEventListener('click', () => { if (toggle) toggle.checked = false; }));
    })();
  </script>

<!-- Back to Top  -->
<button id="toTop" class="to-top" aria-label="Back to top" title="Back to top">
  <!-- Up arrow -->
  <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
    <path d="M12 5l-7 7m7-7l7 7M12 5v14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>
</button>

<script>
  (function () {
    const btn = document.getElementById('toTop');
    if (!btn) return;

    const showAt = 300; // px scrolled before showing

    function onScroll() {
      if (window.scrollY > showAt) {
        btn.classList.add('show');
      } else {
        btn.classList.remove('show');
      }
    }

    // show/hide on scroll
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // instant jump to top 
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'auto' }); // instant
    });
  })();
</script>

<!--  Sign-in Modal  -->
<div class="modal-overlay" id="signinModal" aria-hidden="true">
  <div class="modal" role="dialog" aria-modal="true" aria-labelledby="signinTitle" aria-describedby="signinDesc">
    <button class="modal-close" id="closeSignIn" aria-label="Close sign in">×</button>

    <header class="modal-head">
      <h2 id="signinTitle">Sign in</h2>
      <p id="signinDesc">Welcome back! Enter your email and password to continue.</p>
    </header>

    <form id="signinForm" class="modal-body" novalidate>
      <div class="field">
        <label for="authEmail">Email</label>
        <input id="authEmail" name="email" type="email" placeholder="Enter your email" required />
      </div>

      <div class="field">
        <label for="authPassword">Password</label>
        <input id="authPassword" name="password" type="password" placeholder="••••••••" minlength="6" required />
      </div>

      <div class="row-spread">
        <label class="check">
          <input type="checkbox" id="remember" name="remember" />
          <span>Remember me</span>
        </label>
        <a href="#" class="muted small">Forgot password?</a>
      </div>

      <button class="btn btn-primary btn-full" type="submit">Sign in</button>

      <div id="authSuccess" class="alert success" role="status" aria-live="polite">Signed in (demo). Close this to continue.</div>
      <div id="authError" class="alert error" role="alert">Please enter a valid email and password (min 6 chars).</div>
    </form>
  </div>
</div>
<!--  /Sign-in Modal -->

<!-- Modal script -->
<script>
(function(){
  const openBtn   = document.getElementById('openSignIn');
  const modal     = document.getElementById('signinModal');
  const closeBtn  = document.getElementById('closeSignIn');
  const form      = document.getElementById('signinForm');
  const email     = document.getElementById('authEmail');
  const pass      = document.getElementById('authPassword');
  const ok        = document.getElementById('authSuccess');
  const err       = document.getElementById('authError');

  const focusables = () => modal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');

  function open() {
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden','false');
    document.body.classList.add('modal-open'); // lock scroll
    // If using checkbox nav, close menu
    const toggle = document.getElementById('nav-toggle');
    if (toggle) toggle.checked = false;
    // Focus first input
    setTimeout(()=> email.focus(), 10);
    // Trap focus
    document.addEventListener('keydown', onKeyDown);
  }

  function close() {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden','true');
    document.body.classList.remove('modal-open');
    document.removeEventListener('keydown', onKeyDown);
    openBtn?.focus();
  }

  function onKeyDown(e){
    if (e.key === 'Escape') { e.preventDefault(); close(); return; }
    if (e.key === 'Tab') {
      const els = Array.from(focusables()).filter(el => !el.hasAttribute('disabled') && el.offsetParent !== null);
      const first = els[0], last = els[els.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  }

  // Wire events
  openBtn?.addEventListener('click', open);
  closeBtn?.addEventListener('click', close);
  modal.addEventListener('click', (e)=>{ if (e.target === modal) close(); });

  
  form.addEventListener('submit', (e)=>{
    e.preventDefault();
    ok.classList.remove('show'); err.classList.remove('show');
    const valid = email.checkValidity() && pass.value.trim().length >= 6;
    if (!valid) { err.classList.add('show'); return; }
    ok.classList.add('show');
    
  });
})();
</script>

<!--  Sign-up Modal  -->
<div class="modal-overlay" id="signupModal" aria-hidden="true">
  <div class="modal" role="dialog" aria-modal="true" aria-labelledby="signupTitle" aria-describedby="signupDesc">
    <button class="modal-close" id="closeSignUp" aria-label="Close sign up">×</button>

    <header class="modal-head">
      <h2 id="signupTitle">Create your account</h2>
      <p id="signupDesc">Join Marevia to save favorites and book faster.</p>
    </header>

    <form id="signupForm" class="modal-body" novalidate>
      <div class="field">
        <label for="suName">Full name</label>
        <input id="suName" name="name" type="text" placeholder="Your name" required />
      </div>

      <div class="field">
        <label for="suEmail">Email</label>
        <input id="suEmail" name="email" type="email" placeholder="you@example.com" required />
      </div>

      <div class="field">
        <label for="suPassword">Password</label>
        <input id="suPassword" name="password" type="password" placeholder="At least 8 characters" minlength="8" required />
      </div>

      <div class="field">
        <label for="suConfirm">Confirm password</label>
        <input id="suConfirm" name="confirm" type="password" placeholder="Re-enter password" minlength="8" required />
      </div>

      <label class="check" style="margin-top:2px;">
        <input type="checkbox" id="suTerms" required />
        <span>I agree to the <a href="/terms">Terms</a> and <a href="/privacy">Privacy Policy</a>.</span>
      </label>

      <label class="check">
        <input type="checkbox" id="suNews" />
        <span>Send me occasional offers and updates</span>
      </label>

      <button class="btn btn-primary btn-full" type="submit">Create account</button>

      <p class="small muted" style="text-align:center;margin:6px 0 0;">
        Already have an account? <a href="#" id="goToSignIn">Sign in</a>
      </p>

      <div id="suOk" class="alert success" role="status" aria-live="polite">
        Account created (demo). You can close this and continue.
      </div>
      <div id="suErr" class="alert error" role="alert">
        Please fill all fields, use a valid email, set an 8+ char password, and make sure passwords match.
      </div>
    </form>
  </div>
</div>
<!--  /Sign-up Modal  -->

<!-- Sign-up modal script -->
<script>
(function(){
  // Elements
  const openBtn   = document.getElementById('openSignUp');
  const modal     = document.getElementById('signupModal');
  const closeBtn  = document.getElementById('closeSignUp');

  const form      = document.getElementById('signupForm');
  const nameEl    = document.getElementById('suName');
  const emailEl   = document.getElementById('suEmail');
  const passEl    = document.getElementById('suPassword');
  const confEl    = document.getElementById('suConfirm');
  const termsEl   = document.getElementById('suTerms');
  const ok        = document.getElementById('suOk');
  const err       = document.getElementById('suErr');

  const goToSignInLink = document.getElementById('goToSignIn');
  const goToSignUpLink = document.getElementById('goToSignUp'); // from sign-in modal if you added it
  const signInModal = document.getElementById('signinModal');   // existing modal from previous step

  const focusables = () => modal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');

  function open() {
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden','false');
    document.body.classList.add('modal-open');
    const toggle = document.getElementById('nav-toggle'); if (toggle) toggle.checked = false;
    setTimeout(()=> nameEl.focus(), 10);
    document.addEventListener('keydown', onKeyDown);
  }
  function close() {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden','true');
    document.body.classList.remove('modal-open');
    document.removeEventListener('keydown', onKeyDown);
    openBtn?.focus();
  }
  function onKeyDown(e){
    if (e.key === 'Escape') { e.preventDefault(); close(); return; }
    if (e.key === 'Tab') {
      const els = Array.from(focusables()).filter(el => !el.hasAttribute('disabled') && el.offsetParent !== null);
      const first = els[0], last = els[els.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  }

  openBtn?.addEventListener('click', open);
  closeBtn?.addEventListener('click', close);
  modal.addEventListener('click', (e)=>{ if (e.target === modal) close(); });

  // Switchers between Sign in <-> Sign up
  goToSignInLink?.addEventListener('click', (e)=>{ e.preventDefault(); close(); 
    if (signInModal) { signInModal.classList.add('is-open'); signInModal.setAttribute('aria-hidden','false'); document.body.classList.add('modal-open'); }
  });
  goToSignUpLink?.addEventListener('click', (e)=>{ e.preventDefault();
    if (signInModal) { signInModal.classList.remove('is-open'); signInModal.setAttribute('aria-hidden','true'); }
    open();
  });

  
  form.addEventListener('submit', (e)=>{
    e.preventDefault();
    ok.classList.remove('show'); err.classList.remove('show');

    const validName = nameEl.value.trim().length > 1;
    const validEmail = emailEl.checkValidity();
    const validPass = passEl.value.trim().length >= 8;
    const matches = passEl.value === confEl.value;
    const accepted = termsEl.checked;

    if (!(validName && validEmail && validPass && matches && accepted)) {
      err.classList.add('show');
      return;
    }

    
    ok.classList.add('show');
    form.reset();
  });
})();
</script>



</body>
</html>
