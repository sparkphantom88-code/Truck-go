<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TruckGo — Admin Register</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <div class="brand">
        <h1>TruckGo</h1>
        <p class="tag">Find, book and track trucks — prototype UI</p>
      </div>
      <button id="navToggle" class="nav-toggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="mainNav">☰</button>
      <nav id="mainNav" class="site-nav" aria-label="Main navigation">
        <a href="index.php" class="nav-link">Home</a>
        <a href="shipments.php" class="nav-link">Shipments</a>
        <a href="tracker.php" class="nav-link">Tracker</a>
        <a href="drivers.php" class="nav-link">Drivers</a>
        <a href="dashboard.php" class="nav-link">Dashboard</a>
        <a href="profile.php" class="nav-link">Profile</a>
      </nav>
      <div class="auth-box">
        <div id="authArea"></div>

      </div>
    </div>
  </header>

  <main class="container">
    <section class="card">
      <h2>Administrator Registration</h2>
      <p class="muted">Admin registration requires a secret code (set on the server).</p>
      <form id="adminRegisterForm">
        <div class="row"><label for="adminUser">Username</label><input id="adminUser" name="username" required></div>
        <div class="row"><label for="adminPass">Password</label><input id="adminPass" name="password" type="password" required></div>
        <div class="row"><label for="adminCode">Admin Code</label><input id="adminCode" name="adminCode" required></div>
        <div class="row actions"><button class="btn primary" type="submit">Register Admin</button></div>
      </form>
    </section>
  </main>

  <footer class="site-footer">© TruckGo prototype</footer>
  <div class="toast-wrap" id="toastWrap" aria-live="polite"></div>
  <script src="app.js"></script>
  <script>
    (function(){
      const form = document.getElementById('adminRegisterForm');
      if (!form) return;
      
      form.addEventListener('submit', async (ev) => {
        ev.preventDefault();
        const username = document.getElementById('adminUser').value;
        const password = document.getElementById('adminPass').value;
        const adminCode = document.getElementById('adminCode').value;
        
        const payload = { 
          username, 
          password, 
          role: 'admin',
          adminCode
        };
        
        try {
          const json = await fetchJson(`${apiBase}/register.php`, {
            method: 'POST',
            body: JSON.stringify(payload)
          });
          
          if (json.success) {
            showToast('Admin registered successfully — please login');
            document.getElementById('adminUser').value = '';
            document.getElementById('adminPass').value = '';
            document.getElementById('adminCode').value = '';
            setTimeout(() => {
              window.location.href = 'login.php';
            }, 2000);
          } else {
            showToast('Registration failed: ' + (json.error || 'unknown'), true);
          }
        } catch (e) {
          showToast('Network error', true);
          console.error(e);
        }
      });
    })();
  </script>
</body>
</html>
