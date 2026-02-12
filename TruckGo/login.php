<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TruckGo — Login</title>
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
      </nav>
      <div class="auth-box">
        <div id="authArea"></div>

      </div>
    </div>
  </header>

  <main class="container">
    <section class="card">
      <h2>Login</h2>
      <form id="loginForm">
        <div class="row"><label for="loginUser">Username</label><input id="loginUser" name="username" required></div>
        <div class="row"><label for="loginPass">Password</label><input id="loginPass" name="password" type="password" required></div>
        <div class="row"><label for="loginRole">Login as</label>
          <select id="loginRole" name="role" required>
            <option value="">Select your role...</option>
            <option value="driver">Driver</option>
            <option value="client">Client</option>
            <option value="coordinator">Coordinator</option>
            <option value="admin">Administrator</option>
          </select>
        </div>
        <div class="row actions"><button class="btn primary" type="submit">Sign in</button></div>
      </form>
    </section>

    <section class="card">
      <h2>Need an account?</h2>
      <p>
        <a href="client-register.php" class="btn">Register as Client</a>
        <a href="driver-register.php" class="btn">Register as Driver</a>
        <a href="coordinator-register.php" class="btn">Register as Coordinator</a>
        <a href="admin-register.php" class="btn">Register as Admin</a>
      </p>
    </section>
  </main>

  <footer class="site-footer">© TruckGo prototype</footer>
  <div class="toast-wrap" id="toastWrap" aria-live="polite"></div>
  <script src="app.js"></script>
  <script>
    (function(){
      const form = document.getElementById('loginForm');
      if (!form) return;
      form.addEventListener('submit', async (ev) => {
        ev.preventDefault();
        const username = document.getElementById('loginUser').value;
        const password = document.getElementById('loginPass').value;
        const selectedRole = document.getElementById('loginRole').value;
        
        if (!selectedRole) {
          showToast('Please select your role', true);
          return;
        }
        
        try {
          const json = await fetchJson(`${apiBase}/login.php`, {
            method: 'POST',
            body: JSON.stringify({ username, password })
          });
          
          if (json.success) {
            // Verify the selected role matches the user's actual role
            if (json.data.user.role !== selectedRole) {
              showToast(`This account is registered as ${json.data.user.role}, not ${selectedRole}`, true);
              return;
            }
            
            setToken(json.data.token);
            localStorage.setItem('currentUser', json.data.user.username);
            localStorage.setItem('userRole', json.data.user.role);
            localStorage.setItem('userId', json.data.user.id);
            
            showToast('Login successful — redirecting...');
            
            // Redirect based on role
            setTimeout(() => {
              const role = json.data.user.role;
              if (role === 'driver') {
                window.location.href = 'driver-dashboard.php';
              } else if (role === 'client') {
                window.location.href = 'request-shipment.php';
              } else if (role === 'coordinator') {
                window.location.href = 'coordinator-dashboard.php';
              } else if (role === 'admin') {
                window.location.href = 'admin-dashboard.php';
              } else {
                window.location.href = 'index.php';
              }
            }, 500);
          } else {
            showToast('Login failed: ' + (json.error || 'unknown error'), true);
          }
        } catch (e) {
          showToast('Network error', true);
          console.error(e);
        }
      });
    })();
  </script>
  <div class="toast-wrap" id="toastWrap" aria-live="polite"></div>
</body>
</html>
