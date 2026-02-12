<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TruckGo — Driver Registration</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <div class="brand"><h1>TruckGo</h1><p class="tag">Driver registration</p></div>
      <nav id="mainNav" class="site-nav">
        <a href="index.php" class="nav-link">Home</a>
      </nav>
      <div class="auth-box"><div id="authArea"></div></div>
    </div>
  </header>

  <main class="container">
    <section class="card">
      <h2>Driver — Create an Account</h2>
      <form id="driverRegisterForm">
        <div class="row"><label for="regUser">Username</label><input id="regUser" name="username" required></div>
        <div class="row"><label for="regPass">Password</label><input id="regPass" name="password" type="password" required></div>
        <div class="row small"><label for="fullName">Full Name</label><input id="fullName" name="fullName" required></div>
        <div class="row small"><label for="phone">Phone</label><input id="phone" name="phone" placeholder="+123456789"></div>
        <div class="row small"><label for="licenseNo">Driver License #</label><input id="licenseNo" name="licenseNo" required></div>
        <div class="row small"><label for="vehicleType">Vehicle Type</label>
          <select id="vehicleType" name="vehicleType"><option>Small Van</option><option>Box Truck</option><option>Flatbed</option><option>Semi</option></select>
        </div>
        <div class="row small"><label for="plate">Plate No.</label><input id="plate" name="plate"></div>
        <div class="row actions"><button class="btn primary" type="submit">Register as Driver</button></div>
      </form>
      <p class="muted small">Already have an account? <a href="login.php">Login</a></p>
    </section>
  </main>

  <footer class="site-footer">© TruckGo prototype</footer>
  <div class="toast-wrap" id="toastWrap" aria-live="polite"></div>
  <script src="app.js"></script>
  <script>
    (function(){
      const form = document.getElementById('driverRegisterForm');
      if (!form) return;
      form.addEventListener('submit', async (ev)=>{
        ev.preventDefault();
        const username = document.getElementById('regUser').value;
        const password = document.getElementById('regPass').value;
        const fullName = document.getElementById('fullName').value;
        const phone = document.getElementById('phone').value;
        const licenseNo = document.getElementById('licenseNo').value;
        const vehicleType = document.getElementById('vehicleType').value;
        const plate = document.getElementById('plate').value;
        const payload = { username, password, role: 'driver', profile: { fullName, phone, driver: { licenseNo, vehicleType, plate } } };
        try{
          const json = await fetchJson(`${apiBase}/register.php`, { method:'POST', body: JSON.stringify(payload) });
          if (json.success){ showToast('Registered — please login'); window.location.href = 'login.php'; }
          else { showToast('Register failed: ' + (json.error||'unknown'), true); }
        }catch(e){ showToast('Network error', true); }
      });
    })();
  </script>
</body>
</html>
