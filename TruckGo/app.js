// TruckGo Application JavaScript

// API Base URL - dynamically determine the base path
const apiBase = '/TruckGo/api';

// Fetch JSON helper
async function fetchJson(url, options = {}) {
    try {
        const headers = { 'Content-Type': 'application/json', ...(options.headers || {}) };
        const response = await fetch(url, { headers, ...options });

        const contentType = response.headers.get('content-type') || '';
        const text = await response.text();

        if (contentType.indexOf('application/json') !== -1) {
            try {
                return JSON.parse(text);
            } catch (err) {
                console.error('Invalid JSON response from', url, text);
                throw new Error('Invalid JSON response');
            }
        }

        // Non-JSON response: surface status and body for easier debugging
        if (!response.ok) {
            const err = new Error('Request failed: ' + response.status + ' ' + response.statusText);
            err.body = text;
            throw err;
        }

        return { success: false, error: text || 'Non-JSON response' };
    } catch (error) {
        console.error('Fetch error:', error);
        throw error;
    }
}

// Show toast notification
function showToast(message, isError = false) {
    const toastWrap = document.getElementById('toastWrap');
    if (!toastWrap) return;
    
    const toast = document.createElement('div');
    toast.className = `toast ${isError ? 'error' : 'success'}`;
    toast.textContent = message;
    toast.style.cssText = `
        padding: 12px 16px;
        margin: 8px;
        border-radius: 4px;
        background: ${isError ? '#dc3545' : '#28a745'};
        color: white;
        animation: slideIn 0.3s ease-out;
    `;
    
    toastWrap.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => toast.remove(), 300);
    }, 20000);
}

// Calculate quote
function calculateQuote(distance, weight, vehicleType) {
    const baseRate = 50;
    const perMile = 1.5;
    const perPound = 0.02;
    
    const distance_cost = distance * perMile;
    const weight_cost = weight * perPound;
    const total = baseRate + distance_cost + weight_cost;
    
    return {
        base: baseRate,
        distance_cost: distance_cost,
        weight_cost: weight_cost,
        total: Math.round(total * 100) / 100
    };
}

// Get stored token
function getToken() {
    return localStorage.getItem('authToken');
}

// Set stored token
function setToken(token) {
    localStorage.setItem('authToken', token);
}

// Clear stored token
function clearToken() {
    localStorage.removeItem('authToken');
}

// Get user role
function getUserRole() {
    return localStorage.getItem('userRole');
}

// Get current user
function getCurrentUser() {
    return localStorage.getItem('currentUser');
}

// Load auth state on page load
document.addEventListener('DOMContentLoaded', function() {
    const token = getToken();
    const currentUser = getCurrentUser();
    const userRole = getUserRole();
    
    const authArea = document.getElementById('authArea');
    const authPanelInner = document.getElementById('authPanelInner');
    const currentUserSpan = document.getElementById('currentUser');
    
    if (token && currentUser) {
        if (authArea) authArea.innerHTML = `<button class="btn small" onclick="logout()">Logout</button>`;
        if (authPanelInner) authPanelInner.innerHTML = `<button class="btn small" onclick="logout()">Logout</button>`;
        if (currentUserSpan) currentUserSpan.textContent = currentUser + (userRole ? ` (${userRole})` : '');
        
        // Redirect to dashboard if on login page
        const currentPage = window.location.pathname;
        if (currentPage.includes('login.php') || currentPage.includes('register.php') || currentPage.includes('index.php')) {
            setTimeout(() => {
                if (userRole === 'driver') {
                    window.location.href = 'driver-dashboard.php';
                } else if (userRole === 'client') {
                    window.location.href = 'request-shipment.php';
                } else if (userRole === 'coordinator') {
                    window.location.href = 'coordinator-dashboard.php';
                } else if (userRole === 'admin') {
                    window.location.href = 'admin-dashboard.php';
                } else {
                    window.location.href = 'index.php';
                }
            }, 300);
        }
    } else {
        if (authArea) authArea.innerHTML = `<a href="login.php" class="btn small">Login</a>`;
        if (authPanelInner) authPanelInner.innerHTML = `<a href="login.php" class="btn small">Login</a>`;
        if (currentUserSpan) currentUserSpan.textContent = 'not signed in';
    }
});

// Logout function
function logout() {
    clearToken();
    localStorage.removeItem('userRole');
    localStorage.removeItem('currentUser');
    showToast('Logged out');
    setTimeout(() => window.location.href = 'index.php', 500);
}

// CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(400px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(400px); opacity: 0; }
    }
`;
document.head.appendChild(style);
