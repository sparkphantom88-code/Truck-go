<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TruckGo — Request a Truck</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <div class="brand"><h1>TruckGo</h1><p class="tag">Request a Truck for Your Shipment</p></div>
      <div class="auth-box"><div id="authPanelInner"></div></div>
    </div>
  </header>

  <main class="container">
    <section class="card">
      <h2>Request a Truck Shipment</h2>
      <p class="muted">Fill in the details below to request a truck for your goods.</p>
      
      <form id="shipmentForm">
        <div style="background:#f9f9f9;padding:16px;border-radius:4px;margin-bottom:16px">
          <h3 style="margin-top:0">Shipment Details</h3>
          
          <div class="row"><label for="pickup">Pickup Location *</label>
            <input id="pickup" name="pickup" placeholder="City, Address" required>
          </div>
          
          <div class="row"><label for="delivery">Delivery Location *</label>
            <input id="delivery" name="delivery" placeholder="City, Address" required>
          </div>
          
          <div class="row" style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div><label for="distance">Distance (km) *</label>
              <input id="distance" name="distance" type="number" min="1" value="15" required readonly style="background:#f0f0f0;cursor:not-allowed">
              <span class="details">Auto-calculated</span>
            </div>
            <div><label for="weight">Weight (kg) *</label>
              <input id="weight" name="weight" type="number" min="1" value="500" required>
            </div>
          </div>
        </div>
        
        <div style="background:#f9f9f9;padding:16px;border-radius:4px;margin-bottom:16px">
          <h3 style="margin-top:0">Cargo Details</h3>
          
          <div class="row"><label for="cargoType">Cargo Type *</label>
            <select id="cargoType" name="cargoType" required>
              <option value="">Select cargo type...</option>
              <option value="electronics">Electronics</option>
              <option value="furniture">Furniture</option>
              <option value="machinery">Machinery</option>
              <option value="food">Food & Beverages</option>
              <option value="textiles">Textiles</option>
              <option value="chemicals">Chemicals</option>
              <option value="construction">Construction Materials</option>
              <option value="vehicles">Vehicles</option>
              <option value="other">Other</option>
            </select>
          </div>
          
          <div class="row"><label for="description">Description</label>
            <textarea id="description" name="description" placeholder="Describe your cargo..." style="min-height:80px;font-family:inherit;padding:8px;border:1px solid #ccc;border-radius:4px"></textarea>
          </div>
          
          <div class="row"><label for="fragile">
            <input type="checkbox" id="fragile" name="fragile"> Fragile goods (requires special handling)
          </label></div>
          
          <div class="row"><label for="temperature">
            <input type="checkbox" id="temperature" name="temperature"> Temperature controlled (refrigeration needed)
          </label></div>
        </div>
        
        <div style="background:#f9f9f9;padding:16px;border-radius:4px;margin-bottom:16px">
          <h3 style="margin-top:0">Truck Requirements</h3>
          
          <div class="row"><label for="truckType">Truck Type *</label>
            <select id="truckType" name="truckType" required>
              <option value="">Select truck type...</option>
              <option value="van">Van (up to 2,268 kg)</option>
              <option value="pickup">Pickup Truck (up to 4,536 kg)</option>
              <option value="box">Box Truck (4,536 - 11,340 kg)</option>
              <option value="straight">Straight Truck (11,340 - 22,680 kg)</option>
              <option value="flatbed">Flatbed (22,680+ kg)</option>
              <option value="tanker">Tanker (liquid cargo)</option>
              <option value="refrigerated">Refrigerated (temperature controlled)</option>
            </select>
          </div>
          
          <div class="row"><label for="urgency">Urgency Level</label>
            <select id="urgency" name="urgency">
              <option value="standard">Standard (3-5 days)</option>
              <option value="express">Express (1-2 days)</option>
              <option value="urgent">Urgent (same day)</option>
            </select>
          </div>
        </div>
        
        <div style="background:#e7f3ff;padding:16px;border-radius:4px;margin-bottom:16px">
          <h3 style="margin-top:0">Estimated Quote</h3>
          <p><strong>Base Rate:</strong> 5,000 Tsh</p>
          <p><strong>Distance Cost:</strong> <span id="distanceCost">22,500 Tsh</span> (1,500 Tsh/km × <span id="distanceVal">15</span> km)</p>
          <p><strong>Weight Cost:</strong> <span id="weightCost">10,000 Tsh</span> (20 Tsh/kg × <span id="weightVal">500</span> kg)</p>
          <hr>
          <p style="font-size:18px"><strong>Total Estimate:</strong> <span id="totalCost" style="color:#0056b3">37,500 Tsh</span></p>
          <p class="muted small">*Final quote will be confirmed after review</p>
        </div>
        
        <div class="row actions">
          <button class="btn primary" type="submit">Submit Shipment Request</button>
          <button class="btn" type="button" onclick="window.location.href='client-dashboard.php'">Skip for Now</button>
        </div>
      </form>
      
      <div id="formResult"></div>
    </section>
  </main>

  <footer class="site-footer">© TruckGo prototype</footer>
  <div class="toast-wrap" id="toastWrap" aria-live="polite"></div>
  <script src="app.js"></script>
  <script>
    (function(){
      try {
        console.log('shipment form script initializing');
        const form = document.getElementById('shipmentForm');
        if (!form) {
          console.warn('shipmentForm not found');
          return;
        }

        // Simulate distance calculation from coordinates (in real app, use Google Maps API)
        async function calculateDistance() {
          const pickupEl = document.getElementById('pickup');
          const deliveryEl = document.getElementById('delivery');
          const distanceEl = document.getElementById('distance');
          if (!pickupEl || !deliveryEl || !distanceEl) return;

          const pickup = pickupEl.value;
          const delivery = deliveryEl.value;
          
          if (!pickup || !delivery) {
            distanceEl.value = '0';
            updateQuote();
            return;
          }
          
          // Simple simulation: base distance + variation
          const pickupHash = pickup.charCodeAt(0) + pickup.length;
          const deliveryHash = delivery.charCodeAt(0) + delivery.length;
          const calculatedDistance = 10 + ((pickupHash + deliveryHash) % 50);
          
          distanceEl.value = calculatedDistance;
          updateQuote();
        }

        // Update quote calculator on input change
        function updateQuote() {
          const distanceEl = document.getElementById('distance');
          const weightEl = document.getElementById('weight');
          if (!distanceEl || !weightEl) return;

          const distance = parseInt(distanceEl.value) || 0;
          const weight = parseInt(weightEl.value) || 0;
          
          const baseRate = 5000; // Tsh
          const distanceCost = distance * 1500; // 1,500 Tsh per km
          const weightCost = weight * 20; // 20 Tsh per kg
          const total = baseRate + distanceCost + weightCost;
          
          const distanceCostEl = document.getElementById('distanceCost');
          const weightCostEl = document.getElementById('weightCost');
          const totalCostEl = document.getElementById('totalCost');
          const distanceValEl = document.getElementById('distanceVal');
          const weightValEl = document.getElementById('weightVal');

          if (distanceCostEl) distanceCostEl.textContent = distanceCost.toLocaleString() + ' Tsh';
          if (weightCostEl) weightCostEl.textContent = weightCost.toLocaleString() + ' Tsh';
          if (totalCostEl) totalCostEl.textContent = total.toLocaleString() + ' Tsh';
          if (distanceValEl) distanceValEl.textContent = distance;
          if (weightValEl) weightValEl.textContent = weight;
        }

        // Listen for pickup/delivery changes to recalculate distance
        const pickupEl = document.getElementById('pickup');
        const deliveryEl = document.getElementById('delivery');
        const weightEl = document.getElementById('weight');

        if (pickupEl) pickupEl.addEventListener('change', calculateDistance);
        if (deliveryEl) deliveryEl.addEventListener('change', calculateDistance);
        if (weightEl) weightEl.addEventListener('change', updateQuote);
        if (weightEl) weightEl.addEventListener('input', updateQuote);

        // Submit form
        form.addEventListener('submit', async (ev) => {
          ev.preventDefault();
          console.log('shipment form submit triggered');

          const token = typeof getToken === 'function' ? getToken() : null;
          if (!token) {
            showToast('Please login first', true);
            window.location.href = 'login.php';
            return;
          }

          const payload = {
            pickup: (document.getElementById('pickup') || {}).value,
            delivery: (document.getElementById('delivery') || {}).value,
            distance: parseInt((document.getElementById('distance') || {}).value) || 0,
            weight: parseInt((document.getElementById('weight') || {}).value) || 0,
            cargoType: (document.getElementById('cargoType') || {}).value,
            description: (document.getElementById('description') || {}).value,
            fragile: !!(document.getElementById('fragile') && document.getElementById('fragile').checked),
            temperature: !!(document.getElementById('temperature') && document.getElementById('temperature').checked),
            truckType: (document.getElementById('truckType') || {}).value,
            urgency: (document.getElementById('urgency') || {}).value
          };

          try {
            const json = await fetchJson(`${apiBase}/client/shipments.php`, {
              method: 'POST',
              body: JSON.stringify(payload),
              headers: { 'Authorization': `Bearer ${token}` }
            });

            if (json && json.success) {
              showToast('Shipment request submitted successfully!');
              setTimeout(() => {
                window.location.href = 'client-dashboard.php';
              }, 1500);
            } else {
              showToast('Submission failed: ' + (json && json.error ? json.error : 'unknown'), true);
            }
          } catch (e) {
            console.error('submit error', e);
            showToast('Network error', true);
          }
        });

        // Initial quote calculation
        updateQuote();
      } catch (err) {
        console.error('Shipment script initialization error', err);
      }
    })();
  </script>
</body>
</html>
