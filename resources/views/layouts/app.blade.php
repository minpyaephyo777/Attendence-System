<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Student Attendance System') }}</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.15);
            --glass-border: rgba(255, 255, 255, 0.25);
            --glass-shadow: 0 8px 32px rgba(31, 38, 135, 0.2);
            --accent: #7c5cff;
            --accent-2: #00d4ff;
        }

        * { font-family: 'Poppins', sans-serif; }

        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 50%, #40916c 100%);
            background-attachment: fixed;
            color: #fff;
        }

        /* ---- Sidebar ---- */
        .sas-sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: 260px;
            padding: 25px 18px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
            transition: transform 0.3s ease;
        }

        .sas-logo-box {
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }
        .sas-logo-link { text-decoration: none; display: flex; flex-direction: column; }
        .sas-logo-big {
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: 3px;
            background: linear-gradient(135deg, #fff, #a5d8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
        }
        .sas-logo-text {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.75);
            letter-spacing: 1px;
            margin-top: 5px;
            text-transform: uppercase;
        }

        .sas-nav { display: flex; flex-direction: column; gap: 6px; flex: 1; }
        .sas-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 400;
            transition: all 0.25s ease;
            border: 1px solid transparent;
        }
        .sas-nav-link:hover {
            background: rgba(255,255,255,0.15);
            color: #fff;
            transform: translateX(4px);
        }
        .sas-nav-link.active {
            background: rgba(255,255,255,0.22);
            border-color: rgba(255,255,255,0.35);
            color: #fff;
            font-weight: 500;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .sas-nav-link i { font-size: 1.1rem; }

        .sas-user-box {
            border-top: 1px solid rgba(255,255,255,0.2);
            padding-top: 18px;
            margin-top: 15px;
        }
        .sas-user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        .sas-avatar {
            width: 42px; height: 42px;
            border-radius: 50%;
            background: rgba(255,255,255,0.25);
            border: 1px solid rgba(255,255,255,0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #fff;
            font-size: 1.1rem;
        }
        .sas-user-name { color: #fff; font-size: 0.9rem; font-weight: 500; }
        .sas-user-email { color: rgba(255,255,255,0.65); font-size: 0.72rem; }
        .sas-logout-btn {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            background: rgba(255,80,80,0.25);
            border: 1px solid rgba(255,120,120,0.4);
            color: #ffd9d9;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.25s;
        }
        .sas-logout-btn:hover { background: rgba(255,80,80,0.4); }

        /* ---- Main Content ---- */
        .sas-main {
            margin-left: 260px;
            padding: 30px 35px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* Mobile Topbar */
        .mobile-topbar {
            display: none; /* Default ဖျောက် */
            background: rgba(27, 67, 50, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.2);
            padding: 12px 15px;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        /* Glass cards */
        .card {
            background: rgba(255,255,255,0.14) !important;
            backdrop-filter: blur(18px) saturate(160%);
            -webkit-backdrop-filter: blur(18px) saturate(160%);
            border: 1px solid rgba(255,255,255,0.25) !important;
            border-radius: 18px !important;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
            color: #fff;
        }
        .card-body { color: #fff; }
        .card-header {
            background: rgba(255,255,255,0.1) !important;
            border-bottom: 1px solid rgba(255,255,255,0.2) !important;
            color: #fff !important;
        }

        /* Tables */
        .table { color: #fff; --bs-table-bg: transparent; }
        .table thead th {
            color: #fff;
            border-color: rgba(255,255,255,0.25);
            background: rgba(255,255,255,0.08);
        }
        .table tbody td { color: #fff; border-color: rgba(255,255,255,0.15); }
        .table-light { background: transparent !important; }

        /* Buttons */
        .btn { border-radius: 10px; font-weight: 500; }
        .btn-primary {
            background: linear-gradient(135deg, #7c5cff, #5b2c8f);
            border: none;
        }
        .btn-primary:hover { filter: brightness(1.1); }
        .btn-warning { background: #f5b041; border: none; }
        .btn-danger { background: #e74c3c; border: none; }
        .btn-secondary { background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); }

        h2, h1, h5 { color: #fff !important; }
        .alert-success {
            background: rgba(46, 204, 113, 0.25);
            border: 1px solid rgba(46, 204, 113, 0.4);
            color: #eaffea;
        }
        .alert-info {
            background: rgba(52, 152, 219, 0.25);
            border: 1px solid rgba(52, 152, 219, 0.4);
            color: #e8f6ff;
        }

        /* ===== Responsive Design ===== */
        @media (max-width: 991px) {
            /* ဖုန်းနဲ့ Tablet မှာ Sidebar ကို ဘေးကို ဖျောက် */
            .sas-sidebar {
                transform: translateX(-100%);
            }
            .sas-sidebar.show {
                transform: translateX(0);
            }
            .sas-main {
                margin-left: 0;
                padding: 20px 15px;
            }
            .mobile-topbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
        }

        /* Offcanvas Customization */
        .offcanvas-start {
            width: 280px !important;
            background: linear-gradient(180deg, #1b4332 0%, #2d6a4f 100%);
            color: white;
            border-right: none;
        }
        .offcanvas-header {
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
    </style>
</head>
<body>
    <!-- Desktop Sidebar -->
    <aside class="sas-sidebar d-none d-lg-flex" id="desktopSidebar">
        @include('layouts.sidebar-content')
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title fw-bold">SAS Menu</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0 d-flex flex-column">
            @include('layouts.sidebar-content')
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="w-100">
        <!-- Mobile Topbar (Hamburger) -->
        <div class="mobile-topbar">
            <div class="fw-bold fs-4" style="letter-spacing: 2px;">SAS</div>
            <button class="btn text-white fs-3 p-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                <i class="bi bi-list"></i>
            </button>
        </div>

        <main class="sas-main">
            @isset($header)
                <div class="mb-4">
                    {{ $header }}
                </div>
            @endisset

            {{ $slot }}
        </main>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>