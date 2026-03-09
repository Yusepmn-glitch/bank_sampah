const API_URL = '/api';

function getToken() { return localStorage.getItem('token'); }
function setToken(token) { localStorage.setItem('token', token); }
function logout() { localStorage.removeItem('token'); window.location.href = 'login.html'; }

async function apiFetch(endpoint, options = {}) {
    const token = getToken();
    const headers = { 'Content-Type': 'application/json', ...options.headers };
    if (token) headers['Authorization'] = `Bearer ${token}`;

    const res = await fetch(`${API_URL}/${endpoint}`, { ...options, headers });
    const data = await res.json();
    
    if (res.status === 401) logout();
    return data;
}

// Global check for protected pages
if (!window.location.pathname.includes('login.html') && !window.location.pathname.includes('register.html') && !getToken()) {
    window.location.href = 'login.html';
}
