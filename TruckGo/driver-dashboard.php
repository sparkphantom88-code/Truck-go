<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TruckGo — Driver Dashboard</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <div class="brand"><h1>TruckGo</h1><p class="tag">Driver dashboard</p></div>
      <nav id="mainNav" class="site-nav">
        <a href="index.php" class="nav-link">Home</a>
        <a href="driver-profile.php" class="nav-link">Profile</a>
        <a href="shipments.php" class="nav-link">Shipments</a>
      </nav>
      <div class="auth-box"><div id="authPanelInner"></div></div>
    </div>
  </header>

  <main class="container">
    <section class="card">
      <h2>Assigned Shipments</h2>
      <div id="assignedShipments">
        <div class="muted small">Loading…</div>
      </div>
    </section>

    <section class="card">
      <h2>Live Tracker</h2>
      <div id="map" style="height:320px; border-radius:6px; overflow:hidden"></div>
      <div style="margin-top:8px"><button id="mapPlay" class="btn">Play</button> <button id="mapPause" class="btn ghost">Pause</button> <button id="centerAll" class="btn">Center</button></div>
    </section>
  </main>

  <footer class="site-footer">© TruckGo prototype</footer>
  <div class="toast-wrap" id="toastWrap" aria-live="polite"></div>
  <script src="app.js"></script>
  <script>
    (function(){
      async function loadAssigned(){
        const el = document.getElementById('assignedShipments'); if (!el) return;
        el.innerHTML = '';
        try{
          const json = await fetchJson(`${apiBase}/driver/assignments.php`);
          if (json.success && Array.isArray(json.data) && json.data.length>0){
            json.data.forEach(s=>{
              const d = document.createElement('div'); d.className='shipment';
              d.innerHTML = `<strong>${s.external_id || s.id}</strong> — ${s.pickup} → ${s.delivery} <div class="small muted">${s.status || 'assigned'}</div><div style="margin-top:6px"><button class="btn small accept" data-id="${s.id}">Accept</button> <button class="btn small ghost nav" data-id="${s.id}">Navigate</button></div>`;
              el.appendChild(d);
            });
          } else {
            el.innerHTML = '<div class="muted">No assigned shipments.</div>';
          }
        }catch(e){ el.innerHTML = '<div class="muted">Could not load assignments.</div>'; }
      }

      document.addEventListener('click', async (ev)=>{
        if (!ev.target) return;
        if (ev.target.classList.contains('accept')){
          const id = ev.target.getAttribute('data-id');
          try{ const json = await fetchJson(`${apiBase}/driver/accept/${id}`, { method: 'POST' }); if (json.success) { showToast('Shipment accepted'); loadAssigned(); } else showToast('Could not accept', true); }catch(e){ showToast('Network error', true); }
        }
        if (ev.target.classList.contains('nav')){ showToast('Open navigation (not implemented)'); }
      });

      loadAssigned();
    })();
  </script>
</body>
</html>
