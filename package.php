<?php
require_once 'config.php';

// Simple server-side save endpoint for package data.
// POST to this file with ?action=save and JSON body to store package into PHP session.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_GET['action']) && $_GET['action'] === 'save')) {
    header('Content-Type: application/json; charset=utf-8');
    // Log for debugging
    error_log("=== package.php?action=save called ===");
    error_log("Request URI: " . $_SERVER['REQUEST_URI']);
    try {
        $json = file_get_contents('php://input');
        $packageData = json_decode($json, true);
        if (!$packageData || !is_array($packageData)) {
            echo json_encode(['success' => false, 'error' => 'Invalid package data']);
            exit;
        }

        // Map and sanitize package data into session
        $_SESSION['booking_package'] = [
            'check_in'   => $packageData['checkin'] ?? '',
            'check_out'  => $packageData['checkout'] ?? '',
            'guests'     => (int)($packageData['guests'] ?? 2),
            'offer'      => $packageData['offer'] ?? '',
            'villa_name' => $packageData['villa']['name'] ?? ($packageData['villaName'] ?? ''),
            'villa_price'=> (float)($packageData['villa']['nightly'] ?? 0),
            'meal_plan'  => $packageData['mealPlan'] ?? 'none',
            'experiences'=> $packageData['experiences'] ?? [],
            'vehicles'   => $packageData['vehicles'] ?? [],
            'guides'     => $packageData['guides'] ?? []
        ];

        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        error_log("Error saving package: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Build Your Package - Villa Marevia</title>
  <style>
    :root { --header-h: 72px; --ring:#0ea5e9; }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background:#ffffff; }
    .container { max-width:1200px; margin:0 auto; padding:0 20px; }
    [id]{scroll-margin-top: calc(var(--header-h) + 10px);}

    /* Header */
    .site-header { background:#fff; border-bottom:1px solid #e5e7eb; padding:12px 0; position:sticky; top:0; z-index:40; }
    .nav-row { display:flex; justify-content:space-between; align-items:center; }
    .brand { display:flex; align-items:center; gap:10px; text-decoration:none; color:#111; font-weight:800; font-size:1.3rem; }
    .logo-img { height:42px; }
    .primary-nav ul { display:flex; gap:24px; list-style:none; }
    .primary-nav a { text-decoration:none; color:#374151; font-weight:600; }
    .primary-nav a:hover { color:#0ea5e9; }

    /* Page scaffold */
    .pkg-hero{
      background:
        radial-gradient(60% 60% at 30% 30%, rgba(14,165,233,.08), transparent 60%),
        linear-gradient(180deg, #fff, #f8fafc);
      border-bottom:1px solid #e5e7eb; padding:38px 0 22px;
    }
    .pkg-title{margin:0; font-size:clamp(1.6rem,3.2vw,2.2rem);}
    .crumbs{font-size:.95rem;color:#6b7280;margin-bottom:6px;}
    .crumbs a{color:#0ea5e9;text-decoration:none;}

    .pkg-wrap{padding:18px 0 40px;}
    .pkg-grid{display:grid; grid-template-columns:1.4fr .86fr; gap:18px;}
    @media (max-width:1100px){ .pkg-grid{grid-template-columns:1fr;} }

    /* Cards */
    .card{
      background:#fff; border:1px solid #e5e7eb; border-radius:16px; padding:14px;
      box-shadow:0 10px 28px rgba(0,0,0,.06);
    }
    .card h2{margin:6px 0 10px; font-size:1.2rem;}
    .muted{color:#6b7280; font-size:.93rem;}
    .pill{display:inline-block;background:#f3f4f6;border:1px solid #e5e7eb;border-radius:999px;padding:4px 10px;font-size:.85rem;font-weight:700;}
    .divider{border-top:1px solid #e5e7eb;margin:10px 0;}

    /* Forms & inputs */
    .grid-2{display:grid; grid-template-columns:1fr 1fr; gap:10px;}
    @media (max-width:640px){ .grid-2{grid-template-columns:1fr;} }
    .field{display:grid; gap:6px;}
    .field label{font-weight:600; color:#374151;}
    .field input,.field select,.field textarea{
      min-height:44px; padding:10px 12px; border:1px solid #d1d5db; border-radius:10px; background:#fff; color:#111827;
      transition:border-color .15s ease, box-shadow .15s ease;
    }
    .field textarea{min-height:92px; resize:vertical;}
    .field input:focus,.field select:focus,.field textarea:focus{outline:none; border-color:var(--ring); box-shadow:0 0 0 4px rgba(14,165,233,.15);}
    
    /* Date validation styles */
    .field input:invalid {
      border-color: #ef4444;
      background-color: #fef2f2;
    }
    .date-error {
      color: #ef4444;
      font-size: 0.875rem;
      margin-top: 4px;
      display: none;
    }
    .date-error.show {
      display: block;
    }

    /* Selected list */
    .sel-list{display:grid; gap:10px;}
    .sel-item{
      display:grid; grid-template-columns:1fr auto; gap:8px; align-items:center;
      border:1px dashed #e5e7eb; border-radius:12px; padding:10px;
    }
    .sel-h{font-weight:800;}
    .tagline{font-size:.9rem; color:#6b7280;}
    .rm{
      border:1px solid #fecaca; background:#fff7f7; color:#b91c1c;
      border-radius:10px; padding:6px 10px; font-weight:700; cursor:pointer;
    }

    /* Summary */
    .summary-totals{display:grid; gap:8px;}
    .row{display:flex; justify-content:space-between; align-items:center;}
    .row strong{font-size:1.05rem;}
    .grand{font-size:1.18rem;}
    .btn { padding:10px 16px; border-radius:10px; font-weight:700; cursor:pointer; border:none; text-decoration:none; display:inline-block; text-align:center; }
    .btn-primary { background:#0ea5e9; color:#fff; }
    .btn-primary:disabled {
      background: #9ca3af;
      cursor: not-allowed;
      opacity: 0.6;
    }
    .btn-secondary{background:#f3f4f6; border:1px solid #e5e7eb; color:#111827;}

    /* Add more */
    .addmore{display:flex; flex-wrap:wrap; gap:8px;}
    .addmore a{border:1px solid #e5e7eb; background:#f8fafc; padding:8px 12px; border-radius:10px; font-weight:700; text-decoration:none;}

    /* Radio group */
    .radio-group { display:grid; gap:8px; }
    .radio-option { display:flex; align-items:center; gap:8px; padding:10px; border:1px solid #e5e7eb; border-radius:10px; cursor:pointer; transition:.15s; }
    .radio-option:hover { border-color:#0ea5e9; background:#f0f9ff; }
    .radio-option input[type="radio"] { cursor:pointer; }
    .radio-option.selected { border-color:#0ea5e9; background:#ecfeff; }

    /* Toast */
    .toast{
      position:fixed; inset:auto 16px 16px auto; z-index:50;
      background:#ecfeff; border:1px solid #bae6fd; color:#0c4a6e;
      padding:10px 12px; border-radius:12px; box-shadow:0 10px 24px rgba(0,0,0,.08); font-weight:800;
      opacity:0; transform:translateY(6px); transition:.25s ease;
    }
    .toast.show{opacity:1; transform:translateY(0);}

    /* Footer */
    .site-footer { background:#1f2937; color:#d1d5db; padding:20px 0; margin-top:40px; }
    .ft-bottom { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; }
    .legal-links { display:flex; gap:16px; list-style:none; flex-wrap:wrap; }
    .legal-links a { color:#9ca3af; text-decoration:none; }
    .legal-links a:hover { color:#fff; }

    .alert { padding: 12px; border-radius: 10px; margin: 10px 0; }
    .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
  </style>
</head>
<body>

<header class="site-header">
    <div class="container nav-row">
        <a href="index.php" class="brand">
            <span class="brand-text">🏖️ Villa Marevia</span>
        </a>
        <nav class="primary-nav">
            <ul>
                <li><a href="index.php#villas">Villas</a></li>
                <li><a href="index.php#experiences">Experiences</a></li>
                <li><a href="index.php#about">About</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?>)</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

  <!-- Hero -->
  <section class="pkg-hero">
    <div class="container">
      <div class="crumbs"><a href="index.php">Home</a> - <span>Build Your Package</span></div>
      <h1 class="pkg-title">Build Your Package</h1>
      <p class="muted" style="margin:6px 0 0">Pick a villa, select your meal plan, and add experiences. All prices update automatically.</p>
      
      <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-error">
            <strong>Error:</strong> <?= htmlspecialchars($_SESSION['error_message']) ?>
        </div>
        <?php unset($_SESSION['error_message']); ?>
      <?php endif; ?>
    </div>
  </section>

  <!-- Content -->
  <main class="pkg-wrap">
    <div class="container pkg-grid">
      <!-- Left: Selections & Inputs -->
      <div class="left">
        <!-- Trip basics -->
        <section class="card" id="trip">
          <h2>Your trip</h2>
          <div class="grid-2">
            <div class="field">
              <label for="checkin">Check-in</label>
              <input id="checkin" type="date" min="<?= date('Y-m-d') ?>" required>
              <div id="checkinError" class="date-error">Please select a valid check-in date</div>
            </div>
            <div class="field">
              <label for="checkout">Check-out</label>
              <input id="checkout" type="date" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
              <div id="checkoutError" class="date-error">Please select a valid check-out date</div>
            </div>
          </div>
          <div class="grid-2" style="margin-top:10px;">
            <div class="field">
              <label for="guests">Guests</label>
              <select id="guests">
                <option>1</option><option selected>2</option><option>3</option><option>4</option>
                <option>5</option><option>6</option><option>7</option><option>8</option>
              </select>
            </div>
            <div class="field">
              <label for="offer">Offer / Promo (optional)</label>
              <input id="offer" type="text" placeholder="e.g., EARLY15">
            </div>
          </div>
          <p class="muted" style="margin-top:6px;">Nights are calculated automatically when you pick both dates. Past dates cannot be selected.</p>
        </section>

        <!-- Villa -->
        <section class="card" id="villa">
          <h2>Villa Selection</h2>
          <div id="villaBox" class="sel-list"></div>
          <div class="divider"></div>
          <div class="field">
            <label for="villaName">Select a villa</label>
            <select id="villaName">
              <option value="">— Choose a villa —</option>
              <option>Ocean View Villa</option>
              <option>Luxury Retreat</option>
              <option>Family Paradise</option>
              <option>Garden Retreat</option>
              <option>Cliffside Residence</option>
              <option>Cozy Cottage</option>
              <option>Lagoon House</option>
              <option>Palm Grove Villa</option>
              <option>Coral Bay House</option>
              <option>Tea Hills Bungalow</option>
            </select>
          </div>
          <div id="villaRate" style="margin-top:10px;padding:10px;background:#f0f9ff;border-radius:10px;display:none;">
            <strong style="color:#0369a1;">Nightly Rate: <span id="villaRateDisplay">LKR 0</span></strong>
          </div>
          <div style="margin-top:10px;">
            <a class="btn btn-secondary" href="villas.php" style="width:100%;display:block;text-align:center;">Browse all villas</a>
          </div>
          <p class="muted" style="margin-top:6px;">Rate updates automatically when you select a villa. If you arrived from a villa page, its name is already listed.</p>
        </section>

        <!-- Meal Plan -->
        <section class="card" id="mealplan">
          <h2>Meal Plan</h2>
          <p class="muted" style="margin-bottom:10px;">Select your preferred meal option</p>
          <div class="radio-group" id="mealOptions">
            <label class="radio-option">
              <input type="radio" name="meal" value="none" checked>
              <div>
                <strong>Room Only</strong>
                <div class="muted" style="font-size:.85rem;">No meals included</div>
              </div>
            </label>
            <label class="radio-option">
              <input type="radio" name="meal" value="breakfast">
              <div>
                <strong>Breakfast</strong>
                <div class="muted" style="font-size:.85rem;">+LKR 2,500 per person per night</div>
              </div>
            </label>
            <label class="radio-option">
              <input type="radio" name="meal" value="halfboard">
              <div>
                <strong>Half Board</strong>
                <div class="muted" style="font-size:.85rem;">Breakfast & Dinner - +LKR 5,000 per person per night</div>
              </div>
            </label>
            <label class="radio-option">
              <input type="radio" name="meal" value="fullboard">
              <div>
                <strong>Full Board</strong>
                <div class="muted" style="font-size:.85rem;">All meals included - +LKR 7,500 per person per night</div>
              </div>
            </label>
          </div>
        </section>

        <!-- Experiences -->
        <section class="card" id="experiences">
          <h2>Experiences</h2>
          <div id="xpBox" class="sel-list"></div>
          <div class="divider"></div>
          <div class="addmore">
            <a href="index.php#experiences">Find experiences</a>
            <a href="exp-sunset-cruise.html">Sunset Cruise</a>
            <a href="exp-private-chef.html">Private Chef Dinner</a>
            <a href="exp-spa-massage.html">Spa & Massage</a>
          </div>
        </section>

        <!-- Vehicles -->
        <section class="card" id="vehicles">
          <h2>Vehicles</h2>
          <div id="vehBox" class="sel-list"></div>
          <div class="divider"></div>
          <div class="addmore">
            <a href="vehicles.php">Available Vehicles</a>
          </div>
        </section>

        <!-- Guides -->
        <section class="card" id="guides">
          <h2>Guides</h2>
          <div id="guideBox" class="sel-list"></div>
          <div class="divider"></div>
          <div class="addmore">
            <a href="guides.php">Top Guides</a>
          </div>
        </section>
      </div>

      <!-- Right: Summary -->
      <aside class="right">
        <section class="card" id="summary">
          <h2>Summary</h2>
          <div class="summary-totals">
            <div class="row"><span class="muted">Nights</span> <strong id="nights">0</strong></div>
            <div class="divider"></div>
            <div class="row"><span class="muted">Villa subtotal</span> <strong id="villaSum">LKR 0</strong></div>
            <div class="row"><span class="muted">Meal plan</span> <strong id="mealSum">LKR 0</strong></div>
            <div class="row"><span class="muted">Experiences</span> <strong id="xpSum">LKR 0</strong></div>
            <div class="row"><span class="muted">Vehicles</span> <strong id="vehSum">LKR 0</strong></div>
            <div class="row"><span class="muted">Guides</span> <strong id="guideSum">LKR 0</strong></div>
            <div class="divider"></div>
            <div class="row"><span class="muted">Subtotal</span> <strong id="subtotal">LKR 0</strong></div>
            <div class="row"><span class="muted">Tax (12%)</span> <strong id="taxAmount">LKR 0</strong></div>
            <div class="divider"></div>
            <div class="row grand"><span><strong>Total</strong></span> <strong id="grand">LKR 0</strong></div>
          </div>
          <div class="divider"></div>
          <div class="grid-2">
            <a class="btn btn-secondary" href="contact.html">Contact us</a>
            <button class="btn btn-primary" id="checkoutBtn" disabled>
              <?= isLoggedIn() ? 'Checkout' : 'Login to Book' ?>
            </button>
          </div>
          <p class="muted" style="margin-top:6px;">All taxes included in the total amount.</p>
        </section>
      </aside>
    </div>
  </main>

  <!-- Footer -->
  <footer class="site-footer" role="contentinfo">
    <div class="container">
      <div class="ft-bottom">
        <ul class="legal-links">
          <li><a href="privacy.html">Privacy</a></li>
          <li><a href="terms.html">Terms</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
        <div class="copyright">© 2025 Villa Marevia. All rights reserved.</div>
      </div>
    </div>
  </footer>

  <!-- Toast -->
  <div id="toast" class="toast" role="status" aria-live="polite"></div>

  <script>
  (function(){
    const IS_LOGGED_IN = <?= isLoggedIn() ? 'true' : 'false' ?>;

    // ---------- Data ----------
    const villaRates = {
      'Ocean View Villa': 48500, 'Luxury Retreat': 75000, 'Family Paradise': 62000,
      'Garden Retreat': 45000, 'Cliffside Residence': 85000, 'Cozy Cottage': 32000,
      'Lagoon House': 55000, 'Palm Grove Villa': 58000, 'Coral Bay House': 68000,
      'Tea Hills Bungalow': 42000
    };
    const mealRates = { none: 0, breakfast: 2500, halfboard: 5000, fullboard: 7500 };

    // ---------- Helpers ----------
    const $ = sel => document.querySelector(sel);
    const $$ = sel => Array.from(document.querySelectorAll(sel));
    const fmt = n => 'LKR ' + (Number(n||0)).toLocaleString('en-LK');
    const todayStr = () => new Date().toISOString().slice(0,10);

    // Date validation functions
    function isValidDate(dateStr) {
      const date = new Date(dateStr);
      const today = new Date();
      today.setHours(0, 0, 0, 0);
      return date >= today;
    }

    function isValidDateRange(checkin, checkout) {
      if (!checkin || !checkout) return false;
      const ci = new Date(checkin);
      const co = new Date(checkout);
      return co > ci;
    }

    function updateDateValidation() {
      const checkin = $('#checkin').value;
      const checkout = $('#checkout').value;
      const checkinError = $('#checkinError');
      const checkoutError = $('#checkoutError');
      
      // Reset errors
      checkinError.classList.remove('show');
      checkoutError.classList.remove('show');
      
      let isValid = true;
      
      // Validate check-in date
      if (checkin && !isValidDate(checkin)) {
        checkinError.textContent = 'Check-in date cannot be in the past';
        checkinError.classList.add('show');
        isValid = false;
      }
      
      // Validate check-out date
      if (checkout && !isValidDate(checkout)) {
        checkoutError.textContent = 'Check-out date cannot be in the past';
        checkoutError.classList.add('show');
        isValid = false;
      }
      
      // Validate date range
      if (checkin && checkout && !isValidDateRange(checkin, checkout)) {
        checkoutError.textContent = 'Check-out date must be after check-in date';
        checkoutError.classList.add('show');
        isValid = false;
      }
      
      // Update checkout button state
      $('#checkoutBtn').disabled = !isValid;
      
      return isValid;
    }

    function diffNights(ci, co){
      if(!ci || !co) return 0;
      const a = new Date(ci), b = new Date(co);
      const ms = b - a;
      return ms > 0 ? Math.ceil(ms/86400000) : 0;
    }

    function showToast(msg){
      const el = $('#toast'); if(!el) return;
      el.textContent = msg; el.classList.add('show');
      setTimeout(()=> el.classList.remove('show'), 2200);
    }

    // ---------- State ----------
    const state = {
      checkin: '', checkout: '', guests: '2', offer: '',
      villa: null, mealPlan: 'none',
      experiences: [], vehicles: [], guides: []
    };

    // Load from localStorage if present
    try {
      const prev = JSON.parse(localStorage.getItem('vm_package') || '{}');
      Object.assign(state, prev);
    } catch {}

    // ---------- Ingest URL params (apply=1) ----------
    const q = new URLSearchParams(location.search);
    if (q.get('apply') === '1') {
      state.checkin  = q.get('checkin')  || state.checkin;
      state.checkout = q.get('checkout') || state.checkout;
      state.guests   = q.get('guests')   || state.guests;
      state.offer    = q.get('offer')    || state.offer;

      const villaName = q.get('villa');
      if (villaName && villaRates[villaName]) {
        state.villa = { name: villaName, nightly: villaRates[villaName] };
        showToast(`${villaName} added to your package`);
      }

      const xpName = q.get('experience');
      if (xpName) {
        const price = Number(q.get('expPrice') || 0);
        const meta = Object.fromEntries([...q.entries()].filter(([k]) => k.startsWith('exp') && k !== 'expPrice'));
        state.experiences.push({ name: xpName, price, meta });
        showToast(`${xpName} added`);
      }

      const vName = q.get('vehicle');
      if (vName) {
        const rate = Number(q.get('vehicleRate') || 0);
        const unit = q.get('vehicleUnit') || 'day';
        state.vehicles.push({ name: vName, rate, unit });
        showToast(`${vName} added`);
      }

      const gName = q.get('guide');
      if (gName) {
        const rate = Number(q.get('guideRate') || 0);
        state.guides.push({ name: gName, rate });
        showToast(`${gName} added`);
      }

      // remove params from URL after applying
      history.replaceState({}, '', location.pathname);
    }

    // ---------- Wire UI fields ----------
    $('#checkin').value = state.checkin || '';
    $('#checkout').value = state.checkout || '';
    $('#guests').value = state.guests || '2';
    $('#offer').value = state.offer || '';

    // Date validation event listeners
    $('#checkin').addEventListener('change', function() {
      state.checkin = this.value;
      
      // Update checkout min date
      if (this.value) {
        const nextDay = new Date(this.value);
        nextDay.setDate(nextDay.getDate() + 1);
        $('#checkout').min = nextDay.toISOString().slice(0, 10);
        
        // If checkout is before new min date, clear it
        if ($('#checkout').value && $('#checkout').value <= this.value) {
          $('#checkout').value = '';
          state.checkout = '';
        }
      }
      
      updateDateValidation();
      persist(); 
      render();
    });

    $('#checkout').addEventListener('change', function() {
      state.checkout = this.value;
      updateDateValidation();
      persist(); 
      render();
    });

    $('#guests').addEventListener('change', ()=> {
      state.guests = $('#guests').value;
      persist(); 
      render();
    });

    $('#offer').addEventListener('change', ()=> {
      state.offer = $('#offer').value;
      persist(); 
      render();
    });

    // Villa selection
    $('#villaName').addEventListener('change', (e)=>{
      const name = e.target.value;
      if (name && villaRates[name]) {
        state.villa = { name, nightly: villaRates[name] };
        $('#villaRate').style.display = 'block';
        $('#villaRateDisplay').textContent = fmt(villaRates[name]);
        persist(); render(); showToast('Villa updated');
      } else {
        state.villa = null;
        $('#villaRate').style.display = 'none';
        persist(); render();
      }
    });

    function renderVilla(){
      const box = $('#villaBox'); box.innerHTML = '';
      if (state.villa?.name) {
        const nights = diffNights(state.checkin, state.checkout);
        const nightly = Number(state.villa.nightly || 0);
        const item = document.createElement('div');
        item.className = 'sel-item';
        item.innerHTML = `
          <div>
            <div class="sel-h">${state.villa.name}</div>
            <div class="tagline">${nights} night(s) × ${fmt(nightly)}</div>
          </div>
          <div>
            <button class="rm" id="removeVillaBtn">Remove</button>
          </div>
        `;
        box.appendChild(item);
        $('#villaName').value = state.villa.name;
        $('#villaRate').style.display = 'block';
        $('#villaRateDisplay').textContent = fmt(nightly);

        $('#removeVillaBtn').addEventListener('click', ()=>{
          state.villa = null;
          $('#villaName').value = '';
          $('#villaRate').style.display = 'none';
          persist(); render();
        });
      } else {
        const p = document.createElement('p'); p.className='muted'; p.textContent = 'No villa selected yet.';
        box.appendChild(p);
      }
    }

    // Meal plan radios
    $$('input[name="meal"]').forEach(radio=>{
      radio.addEventListener('change', (e)=> {
        state.mealPlan = e.target.value;
        persist(); render(); updateMealRadios();
      });
    });

    function updateMealRadios(){
      $$('.radio-option').forEach(opt=>{
        const radio = opt.querySelector('input[type="radio"]');
        if (radio && radio.checked) opt.classList.add('selected');
        else opt.classList.remove('selected');
      });
    }

    const mealRadio = $(`input[name="meal"][value="${state.mealPlan}"]`);
    if (mealRadio) mealRadio.checked = true;
    updateMealRadios();

    // Experiences rendering
    function renderExperiences(){
      const box = $('#xpBox'); box.innerHTML = '';
      if (!state.experiences.length) {
        box.innerHTML = '<p class="muted">No experiences added yet.</p>'; return;
      }
      state.experiences.forEach((xp, idx)=>{
        const it = document.createElement('div'); it.className='sel-item';
        const metaBits = [];
        for (const [k,v] of Object.entries(xp.meta || {})) {
          const label = k.replace(/^exp/,'').replace(/[A-Z]/g, m=>' '+m.toLowerCase()).trim();
          if (v) metaBits.push(`${label}: ${v}`);
        }
        it.innerHTML = `
          <div>
            <div class="sel-h">${xp.name}</div>
            <div class="tagline">${metaBits.join(' • ') || '—'}</div>
          </div>
          <div style="display:flex;gap:8px;align-items:center;">
            <strong>${fmt(xp.price||0)}</strong>
            <button class="rm" data-i="${idx}">Remove</button>
          </div>
        `;
        box.appendChild(it);
      });
      box.querySelectorAll('.rm').forEach(b=>{
        b.addEventListener('click', ()=> {
          const i = Number(b.dataset.i); state.experiences.splice(i,1);
          persist(); render();
        });
      });
    }

    // Vehicles rendering
    function renderVehicles(){
      const box = $('#vehBox'); box.innerHTML = '';
      if (!state.vehicles.length) { box.innerHTML = '<p class="muted">No vehicles added yet.</p>'; return; }
      state.vehicles.forEach((v, idx)=>{
        const it = document.createElement('div'); it.className='sel-item';
        it.innerHTML = `
          <div>
            <div class="sel-h">${v.name}</div>
            <div class="tagline">${fmt(v.rate||0)} / ${v.unit||'day'}</div>
          </div>
          <div style="display:flex;gap:8px;align-items:center;">
            <strong>${fmt(v.rate||0)}</strong>
            <button class="rm" data-i="${idx}">Remove</button>
          </div>
        `;
        box.appendChild(it);
      });
      box.querySelectorAll('.rm').forEach(b=>{
        b.addEventListener('click', ()=> {
          const i = Number(b.dataset.i); state.vehicles.splice(i,1);
          persist(); render();
        });
      });
    }

    // Guides rendering
    function renderGuides(){
      const box = $('#guideBox'); box.innerHTML = '';
      if (!state.guides.length) { box.innerHTML = '<p class="muted">No guides added yet.</p>'; return; }
      state.guides.forEach((g, idx)=>{
        const it = document.createElement('div'); it.className='sel-item';
        it.innerHTML = `
          <div>
            <div class="sel-h">${g.name}</div>
            <div class="tagline">Day rate: ${fmt(g.rate||0)}</div>
          </div>
          <div style="display:flex;gap:8px;align-items:center;">
            <strong>${fmt(g.rate||0)}</strong>
            <button class="rm" data-i="${idx}">Remove</button>
          </div>
        `;
        box.appendChild(it);
      });
      box.querySelectorAll('.rm').forEach(b=>{
        b.addEventListener('click', ()=> {
          const i = Number(b.dataset.i); state.guides.splice(i,1);
          persist(); render();
        });
      });
    }

    // ---------- Summary calc ----------
    function calc(){
      const nights = diffNights(state.checkin, state.checkout);
      const guests = Number(state.guests || 2);

      const villaSum  = (state.villa?.nightly || 0) * nights;
      const mealSum   = (mealRates[state.mealPlan] || 0) * guests * nights;
      const xpSum     = state.experiences.reduce((s,x)=> s + Number(x.price||0), 0);
      const vehSum    = state.vehicles.reduce((s,v)=> s + Number(v.rate||0), 0);
      const guideSum  = state.guides.reduce((s,g)=> s + Number(g.rate||0), 0);

      const subtotal = villaSum + mealSum + xpSum + vehSum + guideSum;
      const taxAmount = subtotal * 0.12;
      const grand = subtotal + taxAmount;

      return { nights, villaSum, mealSum, xpSum, vehSum, guideSum, subtotal, taxAmount, grand };
    }

    function renderSummary(){
      const c = calc();
      $('#nights').textContent = c.nights;
      $('#villaSum').textContent = fmt(c.villaSum);
      $('#mealSum').textContent = fmt(c.mealSum);
      $('#xpSum').textContent = fmt(c.xpSum);
      $('#vehSum').textContent = fmt(c.vehSum);
      $('#guideSum').textContent = fmt(c.guideSum);
      $('#subtotal').textContent = fmt(c.subtotal);
      $('#taxAmount').textContent = fmt(c.taxAmount);
      $('#grand').textContent = fmt(c.grand);
    }

    // Persist state locally
    function persist(){ try { localStorage.setItem('vm_package', JSON.stringify(state)); } catch (e) {} }

    function render(){ 
      renderVilla(); 
      renderExperiences(); 
      renderVehicles(); 
      renderGuides(); 
      renderSummary(); 
      updateDateValidation();
    }

    // ---------- Checkout flow ----------
    // Save package to session (server) via AJAX, then redirect appropriately
    async function savePackageToServer() {
      try {
        const resp = await fetch(location.pathname + '?action=save', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(state)
        });
        const data = await resp.json();
        return data && data.success;
      } catch (e) {
        console.error('Save package failed', e);
        return false;
      }
    }

    async function proceedToCheckout() {
      // Validation
      if (!state.checkin || !state.checkout) { 
        showToast('Please select check-in and check-out dates'); 
        return; 
      }
      if (!state.villa) { 
        showToast('Please select a villa'); 
        return; 
      }
      if (!updateDateValidation()) {
        showToast('Please fix date errors before proceeding');
        return;
      }

      // Save locally before server save
      persist();

      // Save to server session
      const ok = await savePackageToServer();
      if (!ok) {
        showToast('Failed to save package. Please try again.');
        return;
      }

      // Redirect depending on login status
      if (IS_LOGGED_IN) {
        window.location.href = 'checkout.php';
      } else {
        // store pending package in sessionStorage in case you want to restore after login
        try { sessionStorage.setItem('pending_package', JSON.stringify(state)); } catch (e) {}
        window.location.href = 'login.php?redirect=checkout';
      }
    }

    // Setup checkout button
    const checkoutBtn = $('#checkoutBtn');
    if (checkoutBtn) {
      checkoutBtn.addEventListener('click', (e)=>{
        e.preventDefault();
        proceedToCheckout();
      });
    }

    // Also allow anchor-based checkout (if you later use an <a>) by intercepting clicks
    document.addEventListener('click', function(e){
      const a = e.target.closest && e.target.closest('a[href]');
      if (!a) return;
      const href = a.getAttribute('href');
      if (href && (href === 'checkout.php' || href.indexOf('login.php?redirect=checkout') === 0)) {
        e.preventDefault();
        proceedToCheckout();
      }
    });

    // ---------- Init defaults ----------
    if (!state.checkin) { 
      $('#checkin').value = todayStr(); 
      state.checkin = $('#checkin').value; 
    }
    if (!state.checkout && state.checkin) {
      const d = new Date(state.checkin); 
      d.setDate(d.getDate()+2);
      $('#checkout').value = d.toISOString().slice(0,10); 
      state.checkout = $('#checkout').value;
      // Set checkout min date based on checkin
      $('#checkout').min = $('#checkin').value;
    }

    // Set initial min dates
    $('#checkin').min = todayStr();
    if (!$('#checkout').min) {
      $('#checkout').min = todayStr();
    }

    render();
    persist();
    updateDateValidation();
  })();
  </script>
</body>
</html>