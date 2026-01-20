<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vending Machine API - Swagger UI</title>
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/swagger-ui-dist@4/swagger-ui.css">
    <style>
        html {
            box-sizing: border-box;
            overflow: -moz-scrollbars-vertical;
            overflow-y: scroll;
        }
        *, *:before, *:after {
            box-sizing: inherit;
        }
        body {
            margin: 0;
            padding: 0;
            background: #fafafa;
        }
        .topbar {
            background-color: #1e90ff;
            padding: 15px 20px;
            color: white;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .topbar h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        .topbar p {
            margin: 5px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        #swagger-ui {
            padding-top: 20px;
        }
        .swagger-ui {
            font-family: sans-serif;
        }
    </style>
</head>
<body>
    <div class="topbar">
        <h1>🍹 Vending Machine API</h1>
        <p>Interactive API Documentation with JWT Authentication</p>
    </div>
    
    <div id="swagger-ui"></div>

    <script src="https://unpkg.com/swagger-ui-dist@4/swagger-ui-bundle.js"></script>
    <script src="https://unpkg.com/swagger-ui-dist@4/swagger-ui-standalone-preset.js"></script>
    <script>
        // Define token functions FIRST - outside of onload
        window.setAuthToken = function() {
            const token = prompt('Enter your JWT token:');
            if (token && token.trim() !== '') {
                localStorage.setItem('swagger_auth_token', token.trim());
                alert('✅ Token saved successfully!');
                location.reload();
            } else if (token === '') {
                alert('⚠️ No token entered');
            }
        };

        window.clearAuthToken = function() {
            if (confirm('Are you sure you want to clear the token?')) {
                localStorage.removeItem('swagger_auth_token');
                alert('✅ Token cleared');
                location.reload();
            }
        };

        // Initialize Swagger UI when document is ready
        window.addEventListener('load', function() {
            console.log('Page loaded, initializing Swagger UI...');
            
            // Get the swagger UI bundle
            if (typeof SwaggerUIBundle === 'undefined') {
                console.error('SwaggerUIBundle not found!');
                return;
            }

            try {
                const ui = SwaggerUIBundle({
                    url: '/swagger-spec.json',
                    dom_id: '#swagger-ui',
                    deepLinking: true,
                    presets: [
                        SwaggerUIBundle.presets.apis,
                        window.SwaggerUIStandalonePreset
                    ],
                    plugins: [
                        SwaggerUIBundle.plugins.DownloadUrl
                    ],
                    layout: 'StandaloneLayout',
                    requestInterceptor: function(request) {
                        const token = localStorage.getItem('swagger_auth_token');
                        if (token) {
                            request.headers['Authorization'] = 'Bearer ' + token;
                        }
                        return request;
                    }
                });
                window.ui = ui;
                console.log('✅ Swagger UI initialized successfully');
            } catch (error) {
                console.error('❌ Error initializing Swagger UI:', error);
            }
        });
    </script>

    <div style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; display: flex; gap: 10px; flex-wrap: wrap; justify-content: flex-end;">
        <button id="setTokenBtn" onclick="window.setAuthToken()" style="
            padding: 12px 24px;
            background-color: #1e90ff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        " onmouseover="this.style.backgroundColor='#0066cc'; this.style.transform='scale(1.05)'" onmouseout="this.style.backgroundColor='#1e90ff'; this.style.transform='scale(1)'">
            🔐 Set Token
        </button>
        <button id="clearTokenBtn" onclick="window.clearAuthToken()" style="
            padding: 12px 24px;
            background-color: #ff6b6b;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        " onmouseover="this.style.backgroundColor='#cc0000'; this.style.transform='scale(1.05)'" onmouseout="this.style.backgroundColor='#ff6b6b'; this.style.transform='scale(1)'">
            ✕ Clear Token
