
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Student Attendance System') }}</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --bg-950: #0f0b0c;
            --bg-900: #16100f;
            --bg-800: #1e1615;
            --bg-700: #271d1c;

            --rose-300: #f0b3ba;
            --rose-400: #e58e97;
            --rose-500: #d4a0a7;
            --rose-600: #b76e79;
            --rose-700: #9a5560;

            --text-primary: #f7eef0;
            --text-secondary: #d4c0c2;
            --text-muted: #a88f91;

            --sidebar-width: 270px;

            --font-sans: 'Plus Jakarta Sans', sans-serif;
            --font-serif: 'Fraunces', serif;
        }

        * {
            font-family: var(--font-sans);
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        body {
            margin: 0;
            min-height: 100vh;
            background-color: var(--bg-950);
            background-image:
                radial-gradient(circle at 15% 50%, rgba(212,160,167,.08), transparent 25%),
                radial-gradient(circle at 85% 30%, rgba(138,165,184,.05), transparent 25%);
            background-attachment: fixed;
            color: var(--text-primary);
            overflow-x: hidden;
        }

        /* Desktop sidebar */
        .sas-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            z-index: 1000;
        }

        /* Main content */
        .sas-main {
            margin-left: var(--sidebar-width);
            padding: 40px;
            min-height: 100vh;
            animation: fadeUp .8s cubic-bezier(.16,1,.3,1) .2s both;
        }

        /* Cards */
        .card,
        .glass-card {
            background: rgba(30,22,21,.65) !important;
            backdrop-filter: blur(20px) saturate(150%);
            -webkit-backdrop-filter: blur(20px) saturate(150%);
            border: 1px solid rgba(212,160,167,.15) !important;
            border-radius: 20px !important;
            box-shadow: 0 8px 32px rgba(0,0,0,.4) !important;
            color: var(--text-primary) !important;
            transition: box-shadow .3s ease;
        }

        .card:hover,
        .glass-card:hover {
            box-shadow: 0 12px 40px rgba(0,0,0,.5),
                        0 0 20px rgba(212,160,167,.1) !important;
        }

        .card-header {
            background: rgba(255,255,255,.02) !important;
            border-bottom: 1px solid rgba(212,160,167,.15) !important;
            color: var(--rose-400) !important;
            font-family: var(--font-serif);
        }

        /* Tables */
        .table {
            color: var(--text-primary) !important;
            --bs-table-bg: transparent;
            --bs-table-color: var(--text-primary);
            --bs-table-hover-bg: rgba(212,160,167,.05);
            --bs-table-hover-color: var(--text-primary);
            margin-bottom: 0;
        }

        .table thead th {
            color: var(--rose-400) !important;
            border-bottom: 1px solid rgba(212,160,167,.15) !important;
            background: rgba(212,160,167,.05);
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 15px;
        }

        .table tbody td {
            color: var(--text-secondary) !important;
            border-bottom: 1px solid rgba(255,255,255,.05) !important;
            padding: 15px;
            vertical-align: middle;
        }

        /* Forms */
        .form-control,
        .form-select,
        select {
            background-color: var(--bg-800) !important;
            border: 1px solid rgba(212,160,167,.2) !important;
            color: var(--text-primary) !important;
            border-radius: 10px;
            padding: 12px 15px;
        }

        .form-control::placeholder {
            color: #a88f91 !important;
            opacity: .7;
        }

        .form-control:focus,
        .form-select:focus,
        select:focus {
            background-color: var(--bg-800) !important;
            color: var(--text-primary) !important;
            border-color: var(--rose-500) !important;
            box-shadow: 0 0 0 3px rgba(212,160,167,.2) !important;
        }

        /* Dropdown options */
        select option {
            background-color: var(--bg-700);
            color: var(--text-primary);
        }

        select option:checked {
            background-color: var(--rose-700);
            color: white;
        }

        /* Labels */
        .form-label,
        label {
            color: var(--text-muted);
        }

        /* Buttons */
        .btn {
            border-radius: 10px;
            font-weight: 600;
            padding: 10px 20px;
            transition: all .3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--rose-500), var(--rose-700)) !important;
            border: none !important;
            color: var(--bg-950) !important;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(212,160,167,.3);
            filter: brightness(1.1);
        }

        .btn-warning {
            background: rgba(212,165,116,.2) !important;
            color: #d4a574 !important;
            border: 1px solid rgba(212,165,116,.4) !important;
        }

        .btn-danger {
            background: rgba(196,122,130,.2) !important;
            color: #c47a82 !important;
            border: 1px solid rgba(196,122,130,.4) !important;
        }

        .btn-secondary {
            background: var(--bg-800) !important;
            border: 1px solid rgba(212,160,167,.2) !important;
            color: var(--text-primary) !important;
        }

        /* Typography */
        h1, h2, h3, h4, h5 {
            font-family: var(--font-serif);
            color: var(--text-primary) !important;
        }

        .text-white {
            color: var(--text-primary) !important;
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        /* Badges */
        .badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
        }

        .bg-success {
            background: rgba(125,168,125,.2) !important;
            color: #a3d9a3 !important;
            border: 1px solid rgba(125,168,125,.3);
        }

        .bg-danger {
            background: rgba(196,122,130,.2) !important;
            color: #ffb3b3 !important;
            border: 1px solid rgba(196,122,130,.3);
        }

        .bg-warning {
            background: rgba(212,165,116,.2) !important;
            color: #ffd58e !important;
            border: 1px solid rgba(212,165,116,.3);
        }

        .bg-info {
            background: rgba(138,165,184,.2) !important;
            color: #b3d4ff !important;
            border: 1px solid rgba(138,165,184,.3);
        }

        /* Alerts */
        .alert-success {
            background: rgba(125,168,125,.1) !important;
            border: 1px solid #7da87d !important;
            color: #a3d9a3 !important;
        }

        .alert-info {
            background: rgba(138,165,184,.1) !important;
            border: 1px solid #8aa5b8 !important;
            color: #b3d4ff !important;
        }

        /* Mobile topbar */
        .mobile-topbar {
            display: none;
            background: var(--bg-900);
            border-bottom: 1px solid rgba(212,160,167,.15);
            padding: 15px 20px;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        /* Mobile offcanvas */
        #mobileSidebar {
            width: 300px;
            max-width: 85vw;
            background: var(--bg-900) !important;
            color: var(--text-primary);
            border-right: 1px solid rgba(212,160,167,.15);
        }

        #mobileSidebar .offcanvas-header {
            border-bottom: 1px solid rgba(212,160,167,.15);
        }

        #mobileSidebar .offcanvas-body {
            overflow-x: hidden;
            overflow-y: auto;
        }

        /*
         * IMPORTANT:
         * The included sidebar is normally fixed on desktop.
         * Reset those properties inside the mobile offcanvas.
         */
        #mobileSidebar .sas-sidebar {
            display: flex !important;
            position: relative !important;
            inset: auto !important;
            width: 100% !important;
            height: auto !important;
            min-height: 100%;
            padding: 15px !important;
            border: none !important;
            background: transparent !important;
            box-shadow: none !important;
            transform: none !important;
            overflow: visible !important;
        }

        #mobileSidebar .sas-logo-box {
            margin-bottom: 15px;
        }

        #mobileSidebar .sas-nav {
            flex: 1;
        }

        #mobileSidebar .sas-user-box {
            margin-top: 25px;
        }

        /* Responsive */
        @media (max-width: 991.98px) {

            /* Hide only desktop sidebar */
            #desktopSidebar {
                display: none !important;
            }

            .sas-main {
                margin-left: 0 !important;
                padding: 20px !important;
                animation: fadeUp .5s ease both;
            }

            .mobile-topbar {
                display: flex !important;
                justify-content: space-between;
                align-items: center;
            }
        }

        @media (max-width: 575px) {
            .sas-main {
                padding: 15px !important;
            }

            .card,
            .glass-card {
                border-radius: 14px !important;
            }

            .table-responsive {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

    <!-- DESKTOP SIDEBAR -->
    <aside class="sas-sidebar d-none d-lg-flex" id="desktopSidebar">
        @include('layouts.sidebar-content')
    </aside>

    <!-- MOBILE SIDEBAR -->
    <div
        class="offcanvas offcanvas-start d-lg-none"
        tabindex="-1"
        id="mobileSidebar"
        aria-labelledby="mobileSidebarLabel"
    >
        <div class="offcanvas-header">
            <h5
                class="offcanvas-title fw-bold"
                id="mobileSidebarLabel"
                style="font-family: var(--font-serif); color: var(--rose-500);"
            >
                SAS Menu
            </h5>

            <button
                type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="offcanvas"
                aria-label="Close"
            ></button>
        </div>

        <div class="offcanvas-body p-0">
            @include('layouts.sidebar-content')
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="w-100">

        <!-- MOBILE TOPBAR -->
        <div class="mobile-topbar">

            <div
                class="fw-bold fs-4"
                style="letter-spacing: 2px; font-family: var(--font-serif); color: var(--rose-500);"
            >
                SAS<span style="color: var(--rose-400);">.</span>
            </div>

            <button
                class="btn text-white fs-3 p-0"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileSidebar"
                aria-controls="mobileSidebar"
                aria-label="Open navigation menu"
            >
                <i class="bi bi-list" style="color: var(--rose-500);"></i>
            </button>

        </div>

        <!-- PAGE CONTENT -->
        <main class="sas-main">

            @isset($header)
                <div class="mb-4">
                    {{ $header }}
                </div>
            @endisset

            {{ $slot }}

        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
