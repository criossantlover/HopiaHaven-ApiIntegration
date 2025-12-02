<!DOCTYPE html>
<html>
<head>
    <title>Test API Connection</title>
</head>
<body>
    <h1>Testing HopiaAPI Connection</h1>
    
    <button onclick="testConnection()">Test Connection</button>
    <button onclick="testRegister()">Test Register</button>
    <button onclick="testLogin()">Test Login</button>
    
    <div id="result"></div>
    
    <script>
    const API_URL = 'https://hopiaapi.online/api';
    
    async function testConnection() {
        try {
            const response = await fetch(`${API_URL}/products`);
            const result = document.getElementById('result');
            result.innerHTML = `
                <p>Status: ${response.status}</p>
                <p>Connection: ${response.ok ? 'SUCCESS' : 'FAILED'}</p>
            `;
            console.log('Connection test:', response);
        } catch (error) {
            document.getElementById('result').innerHTML = `<p style="color: red;">Error: ${error.message}</p>`;
        }
    }
    
    async function testRegister() {
        const testData = {
            name: 'Test User ' + Date.now(),
            email: 'test' + Date.now() + '@example.com',
            password: 'password123',
            password_confirmation: 'password123'
        };
        
        try {
            const response = await fetch(`${API_URL}/register`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(testData)
            });
            
            const data = await response.json();
            const result = document.getElementById('result');
            result.innerHTML = `
                <h3>Register Test Result:</h3>
                <p>Status: ${response.status}</p>
                <pre>${JSON.stringify(data, null, 2)}</pre>
            `;
        } catch (error) {
            document.getElementById('result').innerHTML = `<p style="color: red;">Error: ${error.message}</p>`;
        }
    }
    
    async function testLogin() {
        const credentials = {
            email: 'admin@example.com', // Use an existing user
            password: 'password123'
        };
        
        try {
            const response = await fetch(`${API_URL}/login`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(credentials)
            });
            
            const data = await response.json();
            const result = document.getElementById('result');
            result.innerHTML = `
                <h3>Login Test Result:</h3>
                <p>Status: ${response.status}</p>
                <pre>${JSON.stringify(data, null, 2)}</pre>
            `;
        } catch (error) {
            document.getElementById('result').innerHTML = `<p style="color: red;">Error: ${error.message}</p>`;
        }
    }
    </script>
</body>
</html>