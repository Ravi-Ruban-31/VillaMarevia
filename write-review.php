<?php
require_once 'config.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_logged_in = isLoggedIn();
$user_name = $_SESSION['user_name'] ?? '';
$user_email = $_SESSION['user_email'] ?? '';

// Get success/error messages from session
$success_message = $_SESSION['success_message'] ?? null;
$error_message = $_SESSION['error_message'] ?? null;

// Clear messages after retrieving
unset($_SESSION['success_message'], $_SESSION['error_message']);

// Check URL parameters
$show_success = isset($_GET['success']) && $_GET['success'] == 1;
$show_error = isset($_GET['error']) && $_GET['error'] == 1;

// Security headers
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Write a Review — Villa Marevia</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    :root { --header-h: 72px; }
    [id] { scroll-margin-top: calc(var(--header-h) + 10px); }
    body.review-write-page { background:#ffffff; }

    .wr-hero{
      background:
        radial-gradient(60% 60% at 30% 30%, rgba(14,165,233,.08), transparent 60%),
        linear-gradient(180deg, #fff, #f8fafc),
        url(' ') center/cover no-repeat;
      border-bottom: 1px solid #e5e7eb;
      padding: 44px 0 30px;
    }
    .wr-hero h1{ margin:0 0 6px; font-size:clamp(1.7rem,2.6vw,2.3rem); }
    .wr-hero p{ color:#4b5563; margin:0; }

    .wr-wrap{ padding: 22px 0 40px; }
    .card{
      background:#fff; border:1px solid #e5e7eb; border-radius:16px;
      box-shadow:0 10px 28px rgba(0,0,0,.06);
    }
    .card-h{ padding:14px; border-bottom:1px solid #e5e7eb; background:linear-gradient(180deg,#fff,#f8fafc); }
    .card-b{ padding:14px; display:grid; gap:12px; }

    .two{ display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    @media (max-width:720px){ .two{ grid-template-columns:1fr; } }

    .field{ display:grid; gap:6px; }
    .field label{ font-weight:600; color:#374151; }
    .field input[type="text"],
    .field input[type="email"],
    .field input[type="month"],
    .field select,
    .field textarea{
      border:1px solid #d1d5db; border-radius:10px; background:#fff; color:#111827;
      transition:border-color .15s ease, box-shadow .15s ease;
    }
    .field input[type="text"], .field input[type="email"], .field input[type="month"], .field select {
      height:44px; padding:0 12px;
    }
    .field textarea{ min-height:120px; padding:12px; resize:vertical; }
    .field :is(input,select,textarea):focus{
      outline:none; border-color: var(--accent,#0ea5e9); box-shadow:0 0 0 4px rgba(14,165,233,.15);
    }

    .rating{
      display:flex; flex-direction:row-reverse; gap:6px; justify-content:flex-start;
    }
    .rating input{ position:absolute; opacity:0; }
    .rating label{
      width:36px; height:36px; display:grid; place-items:center; cursor:pointer;
      border:1px solid #e5e7eb; border-radius:10px; background:#fff; color:#9ca3af;
      transition: border-color .15s ease, box-shadow .15s ease, color .15s ease, transform .15s ease;
    }
    .rating label:hover{ transform:translateY(-1px); }
    .rating input:checked ~ label,
    .rating label:hover,
    .rating label:hover ~ label{
      color:#f59e0b; border-color:#fcd34d; box-shadow:0 8px 24px rgba(245,158,11,.15);
    }

    .muted{ color:#6b7280; font-size:.92rem; }
    .actions{ display:flex; gap:10px; flex-wrap:wrap; }
    .actions .btn{ height:44px; padding:0 14px; }

    .success{
      display:none;
      background:#f0fdf4; border:1px solid #bbf7d0; color:#065f46;
      border-radius:12px; padding:12px; margin-bottom:14px; font-weight:600;
    }
    .success.show{ display:block; }
    .error{ 
      display:none; 
      background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; 
      border-radius:12px; padding:12px; margin-bottom:14px; font-weight:600;
    }
    .error.show{ display:block; }

    .sr-only{ position:absolute !important; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }
  </style>
</head>
<body class="review-write-page">

  <!-- Header -->
  <header class="site-header">
    <div class="container nav-row">
      <a href="index.php" class="brand">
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
            <li><a href="index.php#guides">Guides</a></li>
            <li><a href="index.php#experiences">Experiences</a></li>
            <li><a href="index.php#about">About</a></li>
          </ul>
          <div class="nav-cta">
            <?php if ($is_logged_in): ?>
              <a class="btn btn-outline" href="user_dashboard.php">Dashboard</a>
              <a class="btn btn-primary" href="logout.php">Logout</a>
            <?php else: ?>
              <a class="btn btn-outline" href="login.php">Sign in</a>
              <a class="btn btn-primary" href="index.php#hero">Book now</a>
            <?php endif; ?>
          </div>
        </div>
      </nav>
    </div>
  </header>

  <!-- Page hero -->
  <section class="wr-hero">
    <div class="container">
      <h1>Write a Review</h1>
      <p>Tell future guests about your stay at Marevia. We really appreciate it.</p>
    </div>
  </section>

  <!-- Review form -->
  <main class="wr-wrap">
    <div class="container">
      
      <!-- Success/Error Messages -->
      <?php if ($success_message || $show_success): ?>
        <div id="success" class="success show" role="status" aria-live="polite">
          <?php echo htmlspecialchars($success_message ?? "Thanks for your review! We'll publish it after a quick check."); ?>
        </div>
      <?php endif; ?>
      
      <?php if ($error_message || $show_error): ?>
        <div id="error" class="error show" role="alert">
          <?php echo htmlspecialchars($error_message ?? "Please fill the required fields correctly."); ?>
        </div>
      <?php endif; ?>

      <form id="reviewForm" class="card" action="submit-review.php" method="post" enctype="multipart/form-data">
        <div class="card-h"><h2>Share your experience</h2></div>
        <div class="card-b">

          <!-- Rating -->
          <div class="field">
            <span id="rateLabel" class="sr-only">Overall rating</span>
            <div class="rating" role="radiogroup" aria-labelledby="rateLabel">
              <input type="radio" id="star5" name="rating" value="5" required>
              <label for="star5" title="5 stars" aria-label="5 stars">★</label>
              <input type="radio" id="star4" name="rating" value="4">
              <label for="star4" title="4 stars" aria-label="4 stars">★</label>
              <input type="radio" id="star3" name="rating" value="3">
              <label for="star3" title="3 stars" aria-label="3 stars">★</label>
              <input type="radio" id="star2" name="rating" value="2">
              <label for="star2" title="2 stars" aria-label="2 stars">★</label>
              <input type="radio" id="star1" name="rating" value="1">
              <label for="star1" title="1 star" aria-label="1 star">★</label>
            </div>
            <span class="muted">Tap a star to rate your stay.</span>
          </div>

          <!-- Trip details -->
          <div class="two">
            <div class="field">
              <label for="villa">Which villa did you stay in?</label>
              <select id="villa" name="villa" required>
                <option value="" selected disabled>Select a villa</option>
                <option>Ocean View Villa</option>
                <option>Garden Retreat</option>
                <option>Cliffside Residence</option>
                <option>Cozy Cottage</option>
                <option>Lagoon House</option>
                <option>Palm Grove Villa</option>
                <option>Tea Hills Bungalow</option>
                <option>Coral Bay House</option>
                <option>Luxury Retreat</option>
                <option>Family Paradise</option>
                <option>Mountain Escape</option>
              </select>
            </div>
            <div class="field">
              <label for="stay-month">When did you stay?</label>
              <input id="stay-month" name="stay_month" type="month" max="<?php echo date('Y-m'); ?>" required>
            </div>
          </div>

          <div class="two">
            <div class="field">
              <label for="name">Your name</label>
              <input id="name" name="name" type="text" placeholder="Full name" 
                     value="<?php echo htmlspecialchars($user_name); ?>" required>
            </div>
            <div class="field">
              <label for="email">Email (won't be published)</label>
              <input id="email" name="email" type="email" placeholder="you@example.com" 
                     value="<?php echo htmlspecialchars($user_email); ?>" required>
            </div>
          </div>

          <div class="two">
            <div class="field">
              <label for="trip-type">Trip type <span class="muted">(optional)</span></label>
              <select id="trip-type" name="trip_type">
                <option value="">Select</option>
                <option>Couple</option>
                <option>Family</option>
                <option>Friends</option>
                <option>Solo</option>
                <option>Workation</option>
              </select>
            </div>
            <div class="field">
              <label for="title">Review title</label>
              <input id="title" name="title" type="text" placeholder="e.g., Best sunrise views!" required>
            </div>
          </div>

          <div class="field">
            <label for="body">Your review</label>
            <textarea id="body" name="body" placeholder="What did you love? Anything to improve? (minimum 10 characters)" required></textarea>
          </div>

          <div class="field">
            <label for="photos">Photos <span class="muted">(optional)</span></label>
            <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/jpg" multiple>
            <span class="muted">Up to 5 images. JPG or PNG recommended. Max 5MB per file.</span>
          </div>

          <div class="field">
            <label>
              <input type="checkbox" name="consent" required>
              I consent to have my review published on the website.
            </label>
            <span class="muted">We'll only show your first name and trip details you provide.</span>
          </div>

          <div class="actions">
            <button type="submit" class="btn btn-primary">Submit review</button>
            <?php if ($is_logged_in): ?>
              <a href="user_dashboard.php#reviews" class="btn btn-outline">Back to Dashboard</a>
            <?php else: ?>
              <a href="index.php" class="btn btn-outline">Back to Home</a>
            <?php endif; ?>
          </div>

        </div>
      </form>
    </div>
  </main>

  <!-- Footer -->
  <footer class="site-footer" role="contentinfo">
    <div class="container">
      <div class="ft-bottom">
        <ul class="legal-links">
          <li><a href="/privacy">Privacy</a></li>
          <li><a href="/terms">Terms</a></li>
          <li><a href="/cookies">Cookies</a></li>
          <li><a href="/sitemap">Sitemap</a></li>
        </ul>
        <div class="copyright">© <span id="year"><?php echo date('Y'); ?></span> Villa Marevia. All rights reserved.</div>
      </div>
    </div>
  </footer>

  <script>
    (function () {
      // Close mobile menu after clicking any nav link
      const toggle = document.getElementById('nav-toggle');
      document.querySelectorAll('.nav-menu a').forEach(a => {
        a.addEventListener('click', () => { if (toggle) toggle.checked = false; });
      });

      // Auto-hide success/error messages after 5 seconds
      const success = document.getElementById('success');
      const error = document.getElementById('error');
      
      if (success && success.classList.contains('show')) {
        setTimeout(() => {
          success.style.transition = 'opacity 0.3s ease';
          success.style.opacity = '0';
          setTimeout(() => success.remove(), 300);
        }, 5000);
      }
      
      if (error && error.classList.contains('show')) {
        setTimeout(() => {
          error.style.transition = 'opacity 0.3s ease';
          error.style.opacity = '0';
          setTimeout(() => error.remove(), 300);
        }, 7000);
      }

      // Form validation
      const form = document.getElementById('reviewForm');
      form.addEventListener('submit', function(e) {
        const body = document.getElementById('body');
        if (body.value.trim().length < 10) {
          e.preventDefault();
          alert('Please write a review with at least 10 characters.');
          body.focus();
          return false;
        }

        // File validation
        const photos = document.getElementById('photos');
        if (photos.files.length > 5) {
          e.preventDefault();
          alert('Please select no more than 5 photos.');
          return false;
        }

        // Check file sizes
        for (let file of photos.files) {
          if (file.size > 5 * 1024 * 1024) { // 5MB
            e.preventDefault();
            alert(`File "${file.name}" is too large. Maximum size is 5MB.`);
            return false;
          }
        }
      });
    })();
  </script>
</body>
</html>