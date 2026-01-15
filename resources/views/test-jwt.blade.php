<!DOCTYPE html>
<html>
<head>
    <title>JWT Test</title>
    <style>
        body { font-family: Arial; max-width: 800px; margin: 50px auto; padding: 20px; }
        .section { margin: 20px 0; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        input, button { padding: 10px; margin: 5px 0; width: 100%; }
        button { background: #007bff; color: white; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        pre { background: #f4f4f4; padding: 10px; border-radius: 3px; overflow-x: auto; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>JWT Authentication Test</h1>

    <!-- Register Section -->
    <div class="section">
        <h2>1. Register</h2>
        <input type="email" id="reg-email" placeholder="Email" value="admin@test.com">
        <input type="password" id="reg-password" placeholder="Password" value="password123">
        <button onclick="register()">Register</button>
        <pre id="reg-response"></pre>
    </div>

    <!-- Login Section -->
    <div class="section">
        <h2>2. Login</h2>
        <input type="email" id="login-email" placeholder="Email" value="admin@test.com">
        <input type="password" id="login-password" placeholder="Password" value="password123">
        <button onclick="login()">Login</button>
        <pre id="login-response"></pre>
    </div>

    <!-- Dashboard Section -->
    <div class="section">
        <h2>3. Access Dashboard (Protected)</h2>
        <input type="text" id="token" placeholder="Paste token here">
        <button onclick="dashboard()">Access Dashboard</button>
        <pre id="dashboard-response"></pre>
    </div>

    <!-- User Info Section -->
    <div class="section">
        <h2>4. Get User Info</h2>
        <button onclick="getUser()">Get User Info</button>
        <pre id="user-response"></pre>
    </div>

    <!-- Logout Section -->
    <div class="section">
        <h2>5. Logout</h2>
        <button onclick="logout()">Logout</button>
        <pre id="logout-response"></pre>
    </div>

    <script>
        const API_URL = 'http://localhost:8001/api';
        let currentToken = '';

        async function register() {
            const email = document.getElementById('reg-email').value;
            const password = document.getElementById('reg-password').value;
            
            try {
                const response = await fetch(`${API_URL}/register`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email, password })
                });
                
                const data = await response.json();
                document.getElementById('reg-response').innerHTML = JSON.stringify(data, null, 2);
                
                if (data.access_token) {
                    currentToken = data.access_token;
                    document.getElementById('token').value = currentToken;
                    document.getElementById('reg-response').className = 'success';
                }
            } catch (error) {
                document.getElementById('reg-response').innerHTML = 'Error: ' + error.message;
                document.getElementById('reg-response').className = 'error';
            }
        }

        async function login() {
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;
            
            try {
                const response = await fetch(`${API_URL}/login`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email, password })
                });
                
                const data = await response.json();
                document.getElementById('login-response').innerHTML = JSON.stringify(data, null, 2);
                
                if (data.access_token) {
                    currentToken = data.access_token;
                    document.getElementById('token').value = currentToken;
                    document.getElementById('login-response').className = 'success';
                }
            } catch (error) {
                document.getElementById('login-response').innerHTML = 'Error: ' + error.message;
                document.getElementById('login-response').className = 'error';
            }
        }

        async function dashboard() {
            const token = document.getElementById('token').value || currentToken;
            
            try {
                const response = await fetch(`${API_URL}/dashboard`, {
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                document.getElementById('dashboard-response').innerHTML = JSON.stringify(data, null, 2);
                document.getElementById('dashboard-response').className = response.ok ? 'success' : 'error';
            } catch (error) {
                document.getElementById('dashboard-response').innerHTML = 'Error: ' + error.message;
                document.getElementById('dashboard-response').className = 'error';
            }
        }

        async function getUser() {
            const token = document.getElementById('token').value || currentToken;
            
            try {
                const response = await fetch(`${API_URL}/user`, {
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                document.getElementById('user-response').innerHTML = JSON.stringify(data, null, 2);
                document.getElementById('user-response').className = response.ok ? 'success' : 'error';
            } catch (error) {
                document.getElementById('user-response').innerHTML = 'Error: ' + error.message;
                document.getElementById('user-response').className = 'error';
            }
        }

        async function logout() {
            const token = document.getElementById('token').value || currentToken;
            
            try {
                const response = await fetch(`${API_URL}/logout`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                document.getElementById('logout-response').innerHTML = JSON.stringify(data, null, 2);
                
                if (response.ok) {
                    currentToken = '';
                    document.getElementById('token').value = '';
                    document.getElementById('logout-response').className = 'success';
                }
            } catch (error) {
                document.getElementById('logout-response').innerHTML = 'Error: ' + error.message;
                document.getElementById('logout-response').className = 'error';
            }
        }
    </script>
</body>
</html>
