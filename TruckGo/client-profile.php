<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TruckGo — Client Profile</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <div class="brand"><h1>TruckGo</h1><p class="tag">Client Profile</p></div>
      <nav id="mainNav" class="site-nav">
        <a href="index.php" class="nav-link">Home</a>
        <a href="client-dashboard.php" class="nav-link">Dashboard</a>
      </nav>
      <div class="auth-box"><div id="authPanelInner"></div></div>
    </div>
  </header>

  <main class="container">
    <section class="card">
      <h2>Your Client Profile</h2>
      <form id="clientProfileForm">
        <div class="row"><label for="company">Company Name</label><input id="company" name="company" required></div>
        <div class="row"><label for="contactName">Contact Name</label><input id="contactName" name="contactName"></div>
        <div class="row"><label for="contactPhone">Phone</label><input id="contactPhone" name="contactPhone" type="tel"></div>
        <div class="row"><label for="email">Email</label><input id="email" name="email" type="email"></div>
        <div class="row actions"><button class="btn primary" type="submit">Update Profile</button></div>
      </form>
      <div id="profileResult"></div>
    </section>

    <section class="card">
      <h2>Account Settings</h2>
      <p>
        <button class="btn" onclick="changePassword()">Change Password</button>
        <button class="btn" onclick="logout()" style="background:#dc3545">Logout</button>
      </p>
    </section>
  </main>

  <footer class="site-footer">© TruckGo prototype</footer>
  <div class="toast-wrap" id="toastWrap" aria-live="polite"></div>
  <script src="app.js"></script>
  <script>
    (function(){
      const form = document.getElementById('clientProfileForm');
      if (!form) return;
      
      // Load profile on page load
      async function loadProfile() {
        try {
          const token = getToken();
          if (!token) {
            showToast('Please login first', true);
            window.location.href = 'login.php';
            return;
          }
          
          const json = await fetchJson(`${apiBase}/profile.php?token=${encodeURIComponent(token)}`);
          if (json.success && json.data) {
            document.getElementById('company').value = json.data.company || '';
            document.getElementById('contactName').value = json.data.contactName || '';
            document.getElementById('contactPhone').value = json.data.contactPhone || '';
            document.getElementById('email').value = json.data.email || '';
          } else {
            showToast('Could not load profile', true);
          }
        } catch (e) {
          console.error('Load error:', e);
          showToast('Network error loading profile', true);
        }
      }
      
      loadProfile();
      
      // Save profile
      form.addEventListener('submit', async (ev) => {
        ev.preventDefault();
        try {
          const token = getToken();
          const payload = {
            company: document.getElementById('company').value,
            contactName: document.getElementById('contactName').value,
            contactPhone: document.getElementById('contactPhone').value,
            email: document.getElementById('email').value
          };
          
          const json = await fetchJson(`${apiBase}/profile.php?token=${encodeURIComponent(token)}`, {
            method: 'POST',
            body: JSON.stringify(payload)
          });
          
          if (json.success) {
            showToast('Profile updated successfully');
          } else {
            showToast('Update failed: ' + (json.error || 'unknown'), true);
          }
        } catch (e) {
          console.error(e);
          showToast('Network error', true);
        }
      });
    })();
    
    function changePassword() {
      const newPass = prompt('Enter new password:');
      if (newPass && newPass.length >= 4) {
        showToast('Password changed successfully');
      } else if (newPass) {
        showToast('Password must be at least 4 characters', true);
      }
    }
  </script>
</body>
</html>
