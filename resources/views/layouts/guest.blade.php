<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Student Attendance System') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&display=swap" rel="stylesheet">
        
        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* ===== ROSE GOLD AUTH THEME ===== */
            :root {
                --bg-950: #0f0b0c;
                --bg-900: #16100f;
                --bg-800: #1e1615;
                
                --rose-300: #f0b3ba;
                --rose-400: #e58e97;
                --rose-500: #d4a0a7;
                --rose-600: #b76e79;
                --rose-700: #9a5560;

                --text-primary: #f7eef0;
                --text-muted: #a88f91;

                --font-sans: 'Plus Jakarta Sans', sans-serif;
                --font-serif: 'Fraunces', serif;
            }

            /* Force global box-sizing to prevent double borders */
            *, *::before, *::after {
                box-sizing: border-box !important;
            }

            body {
                margin: 0;
                font-family: var(--font-sans);
                background-color: var(--bg-950) !important;
                background-image: 
                    radial-gradient(ellipse 60% 50% at 20% 0%, rgba(212,160,167,0.12), transparent 60%),
                    radial-gradient(ellipse 50% 40% at 80% 100%, rgba(138,165,184,0.06), transparent 60%),
                    radial-gradient(ellipse 50% 40% at 50% 100%, rgba(183,110,121,0.08), transparent 60%) !important;
                background-attachment: fixed;
                color: var(--text-primary);
                overflow-x: hidden;
            }

            /* Smooth Entrance & Float */
            @keyframes fadeUp {
                from { opacity: 0; transform: translateY(20px); }
                to   { opacity: 1; transform: translateY(0); }
            }
            @keyframes float {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-6px); }
            }

            .auth-wrapper {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }

            .auth-logo {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                font-family: var(--font-serif);
                font-size: 2.5rem;
                font-weight: 700;
                color: var(--text-primary);
                text-decoration: none;
                margin-bottom: 30px;
                animation: fadeUp 0.6s ease-out both;
            }
            .auth-logo i { color: var(--rose-500); font-size: 2rem; }
            .auth-logo span { color: var(--rose-500); }

            .auth-card {
                width: 100%;
                max-width: 440px;
                background: rgba(30, 22, 21, 0.85) !important; /* Slightly more opaque for better text contrast */
                backdrop-filter: blur(24px) saturate(180%);
                -webkit-backdrop-filter: blur(24px) saturate(180%);
                border: 1px solid rgba(212, 160, 167, 0.2) !important;
                border-radius: 24px;
                padding: 40px;
                box-shadow: 0 16px 48px rgba(0, 0, 0, 0.5), 0 0 40px rgba(212, 160, 167, 0.1);
                
                /* Apply float AFTER fadeUp finishes */
                animation: fadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) both, float 5s ease-in-out 0.8s infinite;
            }

            /* Global Input Styling */
            .auth-card input[type="text"],
            .auth-card input[type="email"],
            .auth-card input[type="password"] {
                background: var(--bg-800) !important;
                border: 1px solid rgba(212, 160, 167, 0.25) !important;
                color: var(--text-primary) !important;
                border-radius: 12px;
                padding: 14px 16px;
                width: 100%;
                transition: border-color 0.3s ease, box-shadow 0.3s ease;
                box-sizing: border-box !important; /* Fixes the double border issue */
            }
            .auth-card input::placeholder { color: #7a6062 !important; }
            
            .auth-card input:focus {
                background: #1a1312 !important;
                border: 1px solid var(--rose-500) !important;
                box-shadow: 0 0 0 3px rgba(212, 160, 167, 0.15) !important;
                outline: none !important; /* Removes the browser's default double border */
            }
            
            .auth-card label {
                color: var(--text-muted);
                font-size: 0.8rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                margin-bottom: 8px;
                display: block;
            }

            .auth-card button[type="submit"] {
                background: linear-gradient(135deg, var(--rose-600) 0%, var(--rose-700) 100%) !important;
                border: none;
                color: var(--bg-950) !important;
                font-weight: 700;
                padding: 14px;
                border-radius: 12px;
                width: 100%;
                transition: all 0.3s ease;
                margin-top: 10px;
            }
            .auth-card button[type="submit"]:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 24px rgba(183, 110, 121, 0.4);
            }

            .auth-card a {
                color: var(--rose-400) !important;
                text-decoration: none;
                font-weight: 600;
                transition: color 0.2s;
            }
            .auth-card a:hover {
                color: var(--rose-300) !important;
            }
        </style>
    </head>
    <body class="antialiased">
        
        <div class="auth-wrapper">
            <a href="/" class="auth-logo">
                <i class="bi bi-calendar-check"></i>
                SAS<span>.</span>
            </a>

            <div class="auth-card">
                {{ $slot }}
            </div>
        </div>

    </body>
</html>