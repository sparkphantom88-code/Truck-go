<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TruckGo — Client Registration</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <div class="brand"><h1>TruckGo</h1><p class="tag">Client registration</p></div>
      <nav id="mainNav" class="site-nav">
        <a href="index.php" class="nav-link">Home</a>
      </nav>
      <div class="auth-box"><div id="authArea"></div></div>
    </div>
  </header>

  <main class="container">
    <section class="card">
      <h2>Client — Create an Account</h2>
      <form id="clientRegisterForm">
        <div class="row"><label for="regUser">Username</label><input id="regUser" name="username" required></div>
        <div class="row"><label for="regPass">Password</label><input id="regPass" name="password" type="password" required></div>
        <div class="row small"><label for="company">Company</label><input id="company" name="company"></div>
        <div class="row small"><label for="contactName">Contact Name</label><input id="contactName" name="contactName"></div>
        <div class="row small"><label for="contactPhone">Phone</label><input id="contactPhone" name="contactPhone"></div>
        <div class="row small"><label for="email">Email</label><input id="email" name="email" type="email"></div>
        <div class="row actions"><button class="btn primary" type="submit">Register as Client</button></div>
      </form>
      <p class="muted small">Already have an account? <a href="login.php">Login</a></p>
    </section>
  </main>

  <footer class="site-footer">© TruckGo prototype</footer>
  <div class="toast-wrap" id="toastWrap" aria-live="polite"></div>
  <script src="app.js"></script>
  <script>
    (function(){
      const form = document.getElementById('clientRegisterForm'); if (!form) return;
      form.addEventListener('submit', async (ev)=>{
        ev.preventDefault();
        const username = document.getElementById('regUser').value;
        const password = document.getElementById('regPass').value;
        const company = document.getElementById('company').value;
        const contactName = document.getElementById('contactName').value;
        const contactPhone = document.getElementById('contactPhone').value;
        const email = document.getElementById('email').value;
        const payload = { username, password, role: 'client', profile: { company, contactName, contactPhone, email } };
        try{ const json = await fetchJson(`${apiBase}/register.php`, { method:'POST', body: JSON.stringify(payload) }); if (json.success){ showToast('Registered successfully — redirecting to create shipment'); window.location.href='request-shipment.php'; } else showToast('Register failed: '+(json.error||'unknown'), true); }catch(e){ showToast('Network error', true); }
      });
    })();
  </script>
</body>
</html>
