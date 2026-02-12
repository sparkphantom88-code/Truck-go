<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TruckGo — Client Dashboard</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <div class="brand"><h1>TruckGo</h1><p class="tag">Client dashboard</p></div>
      <nav id="mainNav" class="site-nav">
        <a href="index.php" class="nav-link">Home</a>
        <a href="client-profile.php" class="nav-link">Profile</a>
      </nav>
      <div class="auth-box"><div id="authPanelInner"></div></div>
    </div>
  </header>

  <main class="container">
    <section class="card">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h2 style="margin: 0;">Your Shipments</h2>
        <button type="button" class="btn primary" onclick="window.location.href='request-shipment.php'">Request Truck</button>
      </div>
      <div id="clientShipments">Loading…</div>
    </section>

    <section class="card">
      <h2>Quick Quote</h2>
      <form id="qqFormClient">
        <div class="row"><label for="qqDistance">Distance (mi)</label><input id="qqDistance" value="10"></div>
        <div class="row"><label for="qqWeight">Weight (lbs)</label><input id="qqWeight" value="1000"></div>
        <div class="row actions"><button class="btn primary" id="qqSubmit">Get Quote</button></div>
      </form>
      <div id="qqResultClient"></div>
    </section>
  </main>

  <footer class="site-footer">© TruckGo prototype</footer>
  <div class="toast-wrap" id="toastWrap" aria-live="polite"></div>
  <script src="app.js"></script>
  <script>
    (function(){
      async function loadClientShipments(){
        const el = document.getElementById('clientShipments'); if (!el) return; el.innerHTML='';
        const token = typeof getToken === 'function' ? getToken() : null;
        if (!token) { el.innerHTML = '<div class="muted">Please <a href="login.php">login</a> to view your shipments.</div>'; return; }
        try{
          const json = await fetchJson(`${apiBase}/client/shipments.php`, { headers: { 'Authorization': `Bearer ${token}` } });
          if (json.success && json.data && json.data.length>0){
            json.data.forEach(s=>{
              const d=document.createElement('div'); d.className='shipment';
              d.innerHTML=`<strong>${s.external_id||s.id}</strong> — ${s.pickup} → ${s.delivery} <div class="small muted">${s.status||''}</div>`;
              el.appendChild(d);
            });
          } else el.innerHTML='<div class="muted">No shipments</div>'
        }catch(e){ console.error('loadClientShipments', e); el.innerHTML='<div class="muted">Could not load shipments.</div>' }
      }
      loadClientShipments();
      const form = document.getElementById('qqFormClient'); if (form){ form.addEventListener('submit', (ev)=>{ ev.preventDefault(); const d = Number(document.getElementById('qqDistance').value); const w = Number(document.getElementById('qqWeight').value); const res = calculateQuote(d,w,'medium'); document.getElementById('qqResultClient').innerHTML = `Estimated: <strong>$${res.total}</strong>`; showToast('Quote ready'); }); }
    })();
  </script>
</body>
</html>
