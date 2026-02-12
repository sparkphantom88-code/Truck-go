<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TruckGo — Dispatch Portal (Prototype)</title>
  <meta name="theme-color" content="#0b6efd">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header header-welcome">
    <div class="header-inner">
      <div class="brand brand-welcome">
        <h1 class="title-animate">TruckGo</h1>
        <p class="tag tag-animate">Find, book and track trucks — prototype UI</p>
      </div>
      <button id="navToggle" class="nav-toggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="mainNav">☰</button>
      <nav id="mainNav" class="site-nav" aria-label="Main navigation">
        <div class="truckgo-banner" role="img" aria-label="TruckGo banner">
          <div class="banner-logo">TruckGo</div>
          <div class="banner-sub">Find, book and track trucks</div>
        </div>
      </nav>
      <div class="auth-box">
        <div id="authArea"></div>
        <div class="muted small"><span id="currentUser"></span></div>
      </div>
    </div>
  </header>

  <main class="container">
    <section class="card hero entrance welcome-hero" aria-hidden="false" data-aos="fade-up" data-aos-duration="700">
      <div class="hero-decor hero-decor-animate" aria-hidden="true"></div>
      <div class="hero-left hero-left-welcome">
        <h1 class="welcome-title">Welcome to TruckGo</h1>
        <p class="lead welcome-lead">Choose an action to get started — sign in or create an account for your role.</p>
        <div class="hero-ctas welcome-ctas" style="display:flex;flex-wrap:wrap;gap:8px;margin-top:12px">
          <button type="button" class="btn primary btn-welcome" onclick="window.location.href='login.php'">Login</button>
          <button type="button" class="btn btn-welcome" onclick="window.location.href='client-register.php'">Register (Client)</button>
          <button type="button" class="btn btn-welcome" onclick="window.location.href='driver-register.php'">Register (Driver)</button>
          <button type="button" class="btn btn-welcome" onclick="window.location.href='coordinator-register.php'">Register (Coordinator)</button>
          <button type="button" class="btn ghost btn-welcome" onclick="window.location.href='admin-register.php'">Register (Admin)</button>
        </div>
      </div>
      <div class="illustration illustration-welcome">
        <svg viewBox="0 0 640 420" xmlns="http://www.w3.org/2000/svg" style="width:100%">
          <defs>
            <linearGradient id="g1" x1="0" x2="1"><stop offset="0" stop-color="#f0fbff"/><stop offset="1" stop-color="#fff"/></linearGradient>
          </defs>
          <rect width="100%" height="100%" rx="12" fill="url(#g1)"/>
        </svg>
      </div>
    </section>
    <section class="card welcome-card-1" data-aos="fade-up" data-aos-delay="120">
      <h2 class="section-title">Quick Actions</h2>
      <p class="section-subtitle">Lightweight prototype — split into pages for easier navigation.</p>
      <div style="display:flex;gap:8px;margin-top:12px">
        <button type="button" class="btn primary btn-animate" onclick="window.location.href='client-register.php'">Post a Shipment</button>
        <button type="button" class="btn btn-animate" onclick="window.location.href='login.php'">Track Shipment</button>
      </div>
    </section>

    <section class="card welcome-card-2" id="homeTruckList" data-aos="fade-up" data-aos-delay="200">
      <h2 class="section-title">Active Fleet</h2>
      <ul class="truck-list truck-list-welcome" id="homeTruckListItems">
        <li class="truck-loading">
          <span class="pulse-dot"></span> Loading…
        </li>
      </ul>
    </section>

    <section class="card welcome-card-3" data-aos="fade-up" data-aos-delay="260">
      <h2>Quick Quote</h2>
      <form id="quickQuoteForm" class="mini-form" aria-label="Quick quote calculator" novalidate>
        <div class="row small">
          <label for="qqDistance">Distance (mi)</label>
          <input type="number" id="qqDistance" name="distance" min="0" step="0.1" value="10" aria-label="Distance in miles" aria-describedby="qqDistanceErr qqHint" required>
          <div id="qqDistanceErr" class="field-error" aria-live="polite"></div>
        </div>
        <div class="row small">
          <label for="qqWeight">Weight (lbs)</label>
          <input type="number" id="qqWeight" name="weight" min="0" step="1" value="1000" aria-label="Weight in pounds" aria-describedby="qqWeightErr" required>
          <div id="qqWeightErr" class="field-error" aria-live="polite"></div>
        </div>
        <div class="row small">
          <label for="qqTruck">Truck type</label>
          <select id="qqTruck" name="truck" aria-describedby="qqTruckErr">
            <option value="small">Small van</option>
            <option value="medium" selected>Box truck</option>
            <option value="large">Semi</option>
          </select>
          <div id="qqTruckErr" class="field-error" aria-live="polite"></div>
        </div>
        <div class="actions" style="margin-top:8px">
          <button type="submit" id="qqSubmit" class="btn primary">Get Quote</button>
          <button type="button" id="qqReset" class="btn" style="margin-left:8px">Reset</button>
        </div>
        <div id="qqResult" class="quote-result" aria-live="polite"></div>
        <div id="qqError" class="quote-error" aria-live="assertive" style="display:none"></div>
      </form>
    </section>

    <!-- Sidebar: Auth panel (login/register moved here) -->
    <aside id="authPanel" class="card sidebar-card" data-aos="fade-up" data-aos-delay="320" aria-label="Account actions">
      <h3>Account</h3>
      <div id="authPanelInner">
        <!-- Auth links will be rendered here by app.js -->
      </div>
    </aside>
  </main>

  <footer class="site-footer footer-welcome">© TruckGo Dispatch Portal</footer>
  <div class="toast-wrap" id="toastWrap" aria-live="polite"></div>
  <script src="app.js"></script>
  <!-- No automatic redirect: welcome page shows login/register CTAs -->
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    // Initialize AOS animations on index page
    AOS.init({
      duration: 800,
      easing: 'ease-out-cubic',
      once: true,
      offset: 60
    });
  </script>
  <div class="toast-wrap" id="toastWrap" aria-live="polite"></div>
</body>
</html>
