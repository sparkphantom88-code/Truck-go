<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TruckGo — Coordinator Dashboard</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <div class="brand"><h1>TruckGo</h1><p class="tag">Coordinator dashboard</p></div>
      <nav id="mainNav" class="site-nav">
        <a href="index.php" class="nav-link">Home</a>
        <a href="coordinator-profile.php" class="nav-link">Profile</a>
        <a href="shipments.php" class="nav-link">Shipments</a>
      </nav>
      <div class="auth-box"><div id="authPanelInner"></div></div>
    </div>
  </header>

  <main class="container">
    <section class="card">
      <h2>Pending Coordination Tasks</h2>
      <div id="coordTasks">Loading…</div>
    </section>

    <section class="card">
      <h2>Drivers & Clients</h2>
      <div id="coordRoster">Loading…</div>
    </section>
  </main>

  <footer class="site-footer">© TruckGo prototype</footer>
  <div class="toast-wrap" id="toastWrap" aria-live="polite"></div>
  <script src="app.js"></script>
  <script>
    (function(){
        async function loadTasks(){
          const el = document.getElementById('coordTasks'); if (!el) return; el.innerHTML='';
          const token = typeof getToken === 'function' ? getToken() : null;
          if (!token) { el.innerHTML = '<div class="muted">Please <a href="login.php">login</a> to view tasks.</div>'; return; }
          try{
            const json = await fetchJson(`${apiBase}/coordinator/tasks.php`, { headers: { 'Authorization': `Bearer ${token}` } });
            if (json.success && json.data && json.data.length>0){
              json.data.forEach(t=>{
                const d=document.createElement('div'); d.className='shipment';
                d.innerHTML=`<strong>${t.title||('Task '+t.id)}</strong> — ${t.note||''} <div class="small muted">${t.status||''}</div>`;
                el.appendChild(d);
              });
            } else el.innerHTML='<div class="muted">No tasks</div>';
          }catch(e){ console.error('loadTasks', e); el.innerHTML='<div class="muted">Could not load tasks.</div>' }
        }
      let coordinatorDrivers = [];
      let coordinatorClients = [];
      async function loadRoster(){
        const el = document.getElementById('coordRoster'); if (!el) return; el.innerHTML='';
        const token = typeof getToken === 'function' ? getToken() : null;
        if (!token) { el.innerHTML = '<div class="muted">Please <a href="login.php">login</a> to view roster.</div>'; return; }
        try{
          const json = await fetchJson(`${apiBase}/coordinator/roster`, { headers: { 'Authorization': `Bearer ${token}` } });
          if (json.success && json.data){
            coordinatorDrivers = json.data.drivers || [];
            coordinatorClients = json.data.clients || [];
            const pendingMap = json.data.pending_by_client || {};

            const header = document.createElement('div'); header.className='muted small'; header.textContent = `Drivers: ${coordinatorDrivers.length} • Clients: ${coordinatorClients.length}`;
            el.appendChild(header);

            const wrap = document.createElement('div'); wrap.style.display = 'grid'; wrap.style.gridTemplateColumns = '1fr 1fr'; wrap.style.gap = '12px'; wrap.style.marginTop = '8px';

            // Drivers column
            const driversCol = document.createElement('div');
            const dTitle = document.createElement('h4'); dTitle.style.margin='6px 0'; dTitle.textContent = 'Drivers'; driversCol.appendChild(dTitle);
            if (coordinatorDrivers.length === 0) {
              const none = document.createElement('div'); none.className='muted'; none.textContent = 'No drivers available'; driversCol.appendChild(none);
            } else {
              const dl = document.createElement('div'); dl.className='small';
              coordinatorDrivers.forEach(d => {
                const row = document.createElement('div'); row.style.padding='6px 0';
                row.innerHTML = `<strong>${d.full_name || d.username}</strong> ${d.plate ? '• ' + d.plate : ''} <div class="muted small">${d.vehicle_type || ''} • ${d.phone || ''} • ${d.status||''}</div>`;
                dl.appendChild(row);
              });
              driversCol.appendChild(dl);
            }

            // Clients column
            const clientsCol = document.createElement('div');
            const cTitle = document.createElement('h4'); cTitle.style.margin='6px 0'; cTitle.textContent = 'Clients'; clientsCol.appendChild(cTitle);
            if (coordinatorClients.length === 0) {
              const none = document.createElement('div'); none.className='muted'; none.textContent = 'No clients available'; clientsCol.appendChild(none);
            } else {
              const cl = document.createElement('div'); cl.className='small';
              coordinatorClients.forEach(c => {
                const cnt = pendingMap[c.id] || 0;
                const row = document.createElement('div'); row.style.padding='6px 0';
                row.innerHTML = `<strong>${c.contact_name || c.username || c.company}</strong> <div class="muted small">${c.company ? c.company + ' • ' : ''}${c.contact_phone || ''} • ${c.email || ''} ${cnt ? ' • <strong>'+cnt+' pending</strong>' : ''}</div>`;
                cl.appendChild(row);
              });
              clientsCol.appendChild(cl);
            }

            wrap.appendChild(driversCol);
            wrap.appendChild(clientsCol);
            el.appendChild(wrap);
          } else el.innerHTML='<div class="muted">Roster not available</div>'
        }catch(e){ console.error('loadRoster', e); el.innerHTML='<div class="muted">Could not load roster.</div>' }
      }
      loadTasks(); loadRoster(); loadShipments();
      
      async function loadShipments(){
        const el = document.getElementById('coordTasks'); // reuse the tasks area or you can create a new section
        // create or use a separate container
        const container = document.createElement('div'); container.id = 'coordShipments'; container.innerHTML = '<h3 style="margin-top:12px;margin-bottom:8px">Shipments</h3>';
        el.parentNode.insertBefore(container, el.nextSibling);

        const token = typeof getToken === 'function' ? getToken() : null;
        if (!token) { container.innerHTML += '<div class="muted">Please login to view shipments.</div>'; return; }

        try{
          const json = await fetchJson(`${apiBase}/coordinator/shipments.php`, { headers: { 'Authorization': `Bearer ${token}` } });
          if (json.success && json.data && json.data.length>0){
            json.data.forEach(s=>{
              const d=document.createElement('div'); d.className='shipment';
              const meta = document.createElement('div'); meta.className = 'small muted'; meta.textContent = `${s.status||''} • Client: ${s.client_name||s.client_id||'N/A'}`;

              const title = document.createElement('div'); title.innerHTML = `<strong>${s.external_id||s.id}</strong> — ${s.pickup} → ${s.delivery}`;

              // driver select
              const select = document.createElement('select'); select.style.margin = '8px 0';
              const emptyOpt = document.createElement('option'); emptyOpt.value=''; emptyOpt.textContent = '-- assign driver --'; select.appendChild(emptyOpt);
              coordinatorDrivers.forEach(dr => {
                const opt = document.createElement('option'); opt.value = dr.id; opt.textContent = (dr.full_name || dr.username) + (dr.plate ? ' • ' + dr.plate : '');
                if (s.driver_id && Number(s.driver_id) === Number(dr.id)) opt.selected = true;
                select.appendChild(opt);
              });

              const assignBtn = document.createElement('button'); assignBtn.className='btn'; assignBtn.textContent = 'Assign'; assignBtn.style.marginLeft='8px';
              assignBtn.addEventListener('click', async () => {
                const driverId = select.value;
                if (!driverId) { showToast('Please select a driver', true); return; }
                try{
                  assignBtn.disabled = true;
                  assignBtn.textContent = 'Assigning...';
                  const token = typeof getToken === 'function' ? getToken() : null;
                  const res = await fetchJson(`${apiBase}/coordinator/assign.php`, { method: 'POST', body: JSON.stringify({ shipment_id: s.id, driver_id: driverId }), headers: { 'Authorization': `Bearer ${token}` } });
                  if (res.success) {
                    showToast('Assigned');
                    meta.textContent = 'assigned • Client: ' + (s.client_name||s.client_id||'N/A');
                    assignBtn.textContent = 'Assigned';
                  } else {
                    showToast('Assign failed: ' + (res.error||'unknown'), true);
                    assignBtn.textContent = 'Assign';
                  }
                }catch(err){ console.error('assign error', err); showToast('Network error', true); assignBtn.textContent = 'Assign'; }
                assignBtn.disabled = false;
              });

              d.appendChild(title);
              d.appendChild(meta);
              d.appendChild(select);
              d.appendChild(assignBtn);
              container.appendChild(d);
            });
          } else {
            container.innerHTML += '<div class="muted">No shipments</div>'
          }
        }catch(e){ console.error('loadShipments', e); container.innerHTML += '<div class="muted">Could not load shipments.</div>' }
      }
    })();
  </script>
</body>
</html>
