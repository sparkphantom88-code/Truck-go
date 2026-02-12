<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TruckGo — Admin Dashboard</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <div class="brand"><h1>TruckGo</h1><p class="tag">Admin dashboard</p></div>
      <nav id="mainNav" class="site-nav">
        <a href="index.php" class="nav-link">Home</a>
        <a href="admin-profile.php" class="nav-link">Profile</a>
      </nav>
      <div class="auth-box"><div id="authPanelInner"></div></div>
    </div>
  </header>

  <main class="container">
    <div class="main-left">
      <section class="card">
        <h2>Monitoring</h2>
        <div style="margin:12px 0;">
          <button class="btn" onclick="loadDrivers()" style="margin-right:8px">View Drivers</button>
          <button class="btn" onclick="loadClients()" style="margin-right:8px">View Clients</button>
          <button class="btn" onclick="loadCoordinators()" style="margin-right:8px">View Coordinators</button>
          <button class="btn" onclick="loadShipments()">View Shipments</button>
        </div>
        
        <div id="monitoringContent" style="margin-top:16px"></div>
      </section>

      <section class="card">
        <h2>Recent Activity</h2>
        <ul id="recentActivity" style="list-style:none;padding:0;max-height:300px;overflow-y:auto">
          <li class="muted">Loading...</li>
        </ul>
      </section>
    </div>

    <aside class="main-right">
      <section class="card">
        <h2>System Overview</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:12px;margin-top:16px">
          <div style="padding:12px;background:#e7f3ff;border-radius:4px">
            <strong>Total Users</strong>
            <div id="totalUsers" style="font-size:20px;margin-top:8px;color:#0056b3">—</div>
          </div>
          <div style="padding:12px;background:#fff3e0;border-radius:4px">
            <strong>Drivers</strong>
            <div id="totalDrivers" style="font-size:20px;margin-top:8px;color:#ff6f00">—</div>
          </div>
          <div style="padding:12px;background:#f3e5f5;border-radius:4px">
            <strong>Clients</strong>
            <div id="totalClients" style="font-size:20px;margin-top:8px;color:#7b1fa2">—</div>
          </div>
          <div style="padding:12px;background:#e8f5e9;border-radius:4px">
            <strong>Coordinators</strong>
            <div id="totalCoordinators" style="font-size:20px;margin-top:8px;color:#388e3c">—</div>
          </div>
          <div style="padding:12px;background:#fce4ec;border-radius:4px">
            <strong>Shipments</strong>
            <div id="totalShipments" style="font-size:20px;margin-top:8px;color:#c2185b">—</div>
          </div>
        </div>
      </section>
    </aside>
  </main>

  <footer class="site-footer">© TruckGo prototype</footer>
  <div class="toast-wrap" id="toastWrap" aria-live="polite"></div>
  <script src="app.js"></script>
  <script>
    // Load statistics on page load
    async function loadStats() {
      try {
        const token = getToken();
        if (!token) {
          window.location.href = 'login.php';
          return;
        }

        const json = await fetchJson(`${apiBase}/admin/monitor.php?type=stats`, { headers: { 'Authorization': `Bearer ${token}` } });

        if (json && json.success && json.data) {
          document.getElementById('totalUsers').textContent = String(json.data.totalUsers || 0);
          document.getElementById('totalDrivers').textContent = String(json.data.totalDrivers || 0);
          document.getElementById('totalClients').textContent = String(json.data.totalClients || 0);
          document.getElementById('totalCoordinators').textContent = String(json.data.totalCoordinators || 0);
          document.getElementById('totalShipments').textContent = String(json.data.totalShipments || 0);
        } else {
          console.error('Stats error:', json && json.error);
          showToast('Error: ' + ((json && json.error) || 'unknown'), true);
        }
      } catch (e) {
        console.error('Error loading stats:', e);
        showToast('Error loading stats: ' + e.message, true);
      }
    }
    
    async function loadDrivers() {
      try {
        currentView = 'drivers';
        const token = getToken();
        const json = await fetchJson(`${apiBase}/admin/monitor.php?type=drivers`, { headers: { 'Authorization': `Bearer ${token}` } });
        
        if (json.success && json.data.drivers) {
          let html = '<h3>Drivers (' + json.data.drivers.length + ')</h3>';
          html += '<table style="width:100%;border-collapse:collapse;font-size:14px">';
          html += '<thead><tr style="background:#f5f5f5"><th style="padding:8px;text-align:left">Username</th><th style="padding:8px;text-align:left">Name</th><th style="padding:8px;text-align:left">Phone</th><th style="padding:8px;text-align:left">License</th><th style="padding:8px;text-align:left">Vehicle</th><th style="padding:8px;text-align:left">Status</th><th style="padding:8px;text-align:center">Actions</th></tr></thead>';
          html += '<tbody>';
          
          json.data.drivers.forEach(d => {
            const restricted = d.status === 'restricted';
            html += `<tr style="border-bottom:1px solid #eee">
              <td style="padding:8px">${d.username || '—'}</td>
              <td style="padding:8px">${d.full_name || '—'}</td>
              <td style="padding:8px">${d.phone || '—'}</td>
              <td style="padding:8px">${d.license_no || '—'}</td>
              <td style="padding:8px">${d.vehicle_type || '—'}</td>
              <td style="padding:8px"><span style="background:${restricted ? '#f8d7da' : '#d4edda'};padding:4px 8px;border-radius:3px;font-size:12px">${d.status || 'active'}</span></td>
              <td style="padding:8px;text-align:center">
                <button class="btn" style="padding:4px 8px;font-size:12px;margin:0 2px" onclick="toggleRestrict(${d.id}, ${restricted ? 'false' : 'true'});">${restricted ? 'Unrestrict' : 'Restrict'}</button>
                <button class="btn" style="padding:4px 8px;font-size:12px;margin:0 2px;background:#dc3545;color:white" onclick="deleteUser(${d.id}, '${d.username}')">Delete</button>
              </td>
            </tr>`;
          });
          
          html += '</tbody></table>';
          document.getElementById('monitoringContent').innerHTML = html;
        }
      } catch (e) {
        console.error('Error loading drivers:', e);
        showToast('❌ Error loading drivers: ' + e.message, true);
      }
    }
    
    async function loadClients() {
      try {
        currentView = 'clients';
        const token = getToken();
        const json = await fetchJson(`${apiBase}/admin/monitor.php?type=clients`, { headers: { 'Authorization': `Bearer ${token}` } });
        
        if (json.success && json.data.clients) {
          let html = '<h3>Clients (' + json.data.clients.length + ')</h3>';
          html += '<table style="width:100%;border-collapse:collapse;font-size:14px">';
          html += '<thead><tr style="background:#f5f5f5"><th style="padding:8px;text-align:left">Username</th><th style="padding:8px;text-align:left">Company</th><th style="padding:8px;text-align:left">Contact</th><th style="padding:8px;text-align:left">Phone</th><th style="padding:8px;text-align:left">Email</th><th style="padding:8px;text-align:left">Status</th><th style="padding:8px;text-align:center">Actions</th></tr></thead>';
          html += '<tbody>';
          
          json.data.clients.forEach(c => {
            const restricted = c.status === 'restricted';
            html += `<tr style="border-bottom:1px solid #eee">
              <td style="padding:8px">${c.username || '—'}</td>
              <td style="padding:8px">${c.company || '—'}</td>
              <td style="padding:8px">${c.contact_name || '—'}</td>
              <td style="padding:8px">${c.contact_phone || '—'}</td>
              <td style="padding:8px">${c.email || '—'}</td>
              <td style="padding:8px"><span style="background:${restricted ? '#f8d7da' : '#d4edda'};padding:4px 8px;border-radius:3px;font-size:12px">${c.status || 'active'}</span></td>
              <td style="padding:8px;text-align:center">
                <button class="btn" style="padding:4px 8px;font-size:12px;margin:0 2px" onclick="toggleRestrict(${c.id}, ${restricted ? 'false' : 'true'});">${restricted ? 'Unrestrict' : 'Restrict'}</button>
                <button class="btn" style="padding:4px 8px;font-size:12px;margin:0 2px;background:#dc3545;color:white" onclick="deleteUser(${c.id}, '${c.username}')">Delete</button>
              </td>
            </tr>`;
          });
          
          html += '</tbody></table>';
          document.getElementById('monitoringContent').innerHTML = html;
        }
      } catch (e) {
        console.error('Error loading clients:', e);
        showToast('❌ Error loading clients: ' + e.message, true);
      }
    }
    
    async function loadCoordinators() {
      try {
        currentView = 'coordinators';
        const token = getToken();
        const json = await fetchJson(`${apiBase}/admin/monitor.php?type=coordinators`, { headers: { 'Authorization': `Bearer ${token}` } });
        
        if (json.success && json.data.coordinators) {
          let html = '<h3>Coordinators (' + json.data.coordinators.length + ')</h3>';
          html += '<table style="width:100%;border-collapse:collapse;font-size:14px">';
          html += '<thead><tr style="background:#f5f5f5"><th style="padding:8px;text-align:left">Username</th><th style="padding:8px;text-align:left">Name</th><th style="padding:8px;text-align:left">Phone</th><th style="padding:8px;text-align:left">Region</th><th style="padding:8px;text-align:left">Status</th><th style="padding:8px;text-align:center">Actions</th></tr></thead>';
          html += '<tbody>';
          
          json.data.coordinators.forEach(c => {
            const restricted = c.status === 'restricted';
            html += `<tr style="border-bottom:1px solid #eee">
              <td style="padding:8px">${c.username || '—'}</td>
              <td style="padding:8px">${c.full_name || '—'}</td>
              <td style="padding:8px">${c.phone || '—'}</td>
              <td style="padding:8px">${c.region || '—'}</td>
              <td style="padding:8px"><span style="background:${restricted ? '#f8d7da' : '#d4edda'};padding:4px 8px;border-radius:3px;font-size:12px">${c.status || 'active'}</span></td>
              <td style="padding:8px;text-align:center">
                <button class="btn" style="padding:4px 8px;font-size:12px;margin:0 2px" onclick="toggleRestrict(${c.id}, ${restricted ? 'false' : 'true'});">${restricted ? 'Unrestrict' : 'Restrict'}</button>
                <button class="btn" style="padding:4px 8px;font-size:12px;margin:0 2px;background:#dc3545;color:white" onclick="deleteUser(${c.id}, '${c.username}')">Delete</button>
              </td>
            </tr>`;
          });
          
          html += '</tbody></table>';
          document.getElementById('monitoringContent').innerHTML = html;
        }
      } catch (e) {
        console.error('Error loading coordinators:', e);
        showToast('Error loading coordinators', true);
      }
    }
    
    async function loadShipments() {
      try {
        currentView = 'shipments';
        const token = getToken();
        const json = await fetchJson(`${apiBase}/admin/monitor.php?type=shipments`, { headers: { 'Authorization': `Bearer ${token}` } });
        
        if (json.success && json.data.shipments) {
          let html = '<h3>Recent Shipments (' + json.data.shipments.length + ')</h3>';
          html += '<table style="width:100%;border-collapse:collapse">';
          html += '<thead><tr style="background:#f5f5f5"><th style="padding:8px;text-align:left">ID</th><th style="padding:8px;text-align:left">Pickup</th><th style="padding:8px;text-align:left">Delivery</th><th style="padding:8px;text-align:left">Driver</th><th style="padding:8px;text-align:left">Status</th></tr></thead>';
          html += '<tbody>';
          
          json.data.shipments.forEach(s => {
            html += `<tr style="border-bottom:1px solid #eee">
              <td style="padding:8px">${s.external_id || s.id || '—'}</td>
              <td style="padding:8px">${s.pickup || '—'}</td>
              <td style="padding:8px">${s.delivery || '—'}</td>
              <td style="padding:8px">${s.driver || '—'}</td>
              <td style="padding:8px"><span style="background:${getStatusColor(s.status)};padding:4px 8px;border-radius:3px">${s.status || '—'}</span></td>
            </tr>`;
          });
          
          html += '</tbody></table>';
          document.getElementById('monitoringContent').innerHTML = html;
        }
      } catch (e) {
        console.error('Error loading shipments:', e);
        showToast('❌ Error loading shipments: ' + e.message, true);
      }
    }
    
    function getStatusColor(status) {
      const colors = {
        'pending': '#fff3cd',
        'assigned': '#cfe2ff',
        'in-transit': '#cff4fc',
        'delivered': '#d1e7dd',
        'cancelled': '#f8d7da'
      };
      return colors[status] || '#f5f5f5';
    }
    
    // Track current view for reload
    let currentView = 'stats';
    
    // User management functions
    async function deleteUser(userId, username) {
      const confirm_delete = confirm(`Are you sure you want to DELETE ${username}? This action cannot be undone!`);
      if (!confirm_delete) return;
      
      try {
        const token = getToken();
        const json = await fetchJson(`${apiBase}/admin/users.php`, {
          method: 'POST',
          headers: { 'Authorization': `Bearer ${token}` },
          body: JSON.stringify({ action: 'delete', userId: userId })
        });
        
        if (json.success) {
          showToast('✓ User deleted successfully');
          // Reload the current table based on what's being viewed
          setTimeout(() => {
            if (currentView === 'drivers') loadDrivers();
            else if (currentView === 'clients') loadClients();
            else if (currentView === 'coordinators') loadCoordinators();
            else if (currentView === 'shipments') loadShipments();
            loadStats(); // Also refresh stats
          }, 500);
        } else {
          showToast('❌ Delete failed: ' + (json.error || 'unknown'), true);
        }
      } catch (e) {
        console.error('deleteUser error:', e);
        showToast('❌ Network error: ' + e.message, true);
      }
    }
    
    async function toggleRestrict(userId, shouldRestrict) {
      const action = shouldRestrict ? 'restrict' : 'unrestrict';
      const message = shouldRestrict ? 'This user will be RESTRICTED from login' : 'This user will be ALLOWED to login again';
      
      const confirm_action = confirm(`Are you sure? ${message}`);
      if (!confirm_action) return;
      
      try {
        const token = getToken();
        const json = await fetchJson(`${apiBase}/admin/users.php`, {
          method: 'POST',
          headers: { 'Authorization': `Bearer ${token}` },
          body: JSON.stringify({ action: action, userId: userId })
        });
        
        if (json.success) {
          showToast('✓ ' + (json.data?.message || 'Action completed successfully'));
          // Reload the current table based on what's being viewed
          setTimeout(() => {
            if (currentView === 'drivers') loadDrivers();
            else if (currentView === 'clients') loadClients();
            else if (currentView === 'coordinators') loadCoordinators();
            loadStats(); // Also refresh stats
          }, 500);
        } else {
          showToast('❌ Action failed: ' + (json.error || 'unknown'), true);
        }
      } catch (e) {
        console.error('toggleRestrict error:', e);
        showToast('❌ Network error: ' + e.message, true);
      }
    }
    
    // Load stats on page load
    document.addEventListener('DOMContentLoaded', () => {
      loadStats();
      loadDriversClients();
    });
    
    // Refresh stats every 30 seconds
    setInterval(loadStats, 30000);

    // Combined drivers & clients view
    async function loadDriversClients(){
      try{
        const token = getToken();
        if (!token) return;
        const [driversJson, clientsJson] = await Promise.all([
          fetchJson(`${apiBase}/admin/monitor.php?type=drivers`, { headers: { 'Authorization': `Bearer ${token}` } }),
          fetchJson(`${apiBase}/admin/monitor.php?type=clients`, { headers: { 'Authorization': `Bearer ${token}` } })
        ]);

        const container = document.getElementById('monitoringContent');
        if (!container) return;
        container.innerHTML = '';

        const wrap = document.createElement('div'); wrap.style.display='grid'; wrap.style.gridTemplateColumns='1fr 1fr'; wrap.style.gap='12px';

        // Drivers panel
        const dv = document.createElement('div'); dv.innerHTML = `<h3>Drivers (${driversJson.data.drivers.length || 0})</h3>`;
        const dlist = document.createElement('div'); dlist.className='small';
        (driversJson.data.drivers || []).forEach(d => {
          const row = document.createElement('div'); row.style.padding='6px 0';
          row.innerHTML = `<strong>${d.username||d.full_name||'—'}</strong> <div class="muted small">${d.vehicle_type||''} • ${d.phone||''} • ${d.license_no||''} • ${d.status||d.driver_status||''}</div>`;
          dlist.appendChild(row);
        });
        dv.appendChild(dlist);

        // Clients panel
        const cv = document.createElement('div'); cv.innerHTML = `<h3>Clients (${clientsJson.data.clients.length || 0})</h3>`;
        const clist = document.createElement('div'); clist.className='small';
        (clientsJson.data.clients || []).forEach(c => {
          const row = document.createElement('div'); row.style.padding='6px 0';
          row.innerHTML = `<strong>${c.username||c.contact_name||c.company||'—'}</strong> <div class="muted small">${c.company?c.company+' • ':''}${c.contact_phone||''} • ${c.email||''} • ${c.status||''}</div>`;
          clist.appendChild(row);
        });
        cv.appendChild(clist);

        wrap.appendChild(dv); wrap.appendChild(cv);
        container.appendChild(wrap);
      }catch(err){ console.error('loadDriversClients', err); }
    }
  </script>
</body>
</html>
