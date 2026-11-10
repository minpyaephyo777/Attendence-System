<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Attendance System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #fff;
        }
        .navbar-custom {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }
        .hero-section {
            padding: 120px 0 80px;
        }
        .hero-title {
            font-size: 3.2rem;
            font-weight: 700;
            line-height: 1.2;
        }
        .hero-subtitle {
            font-size: 1.2rem;
            font-weight: 300;
            opacity: 0.9;
        }
        .btn-custom {
            padding: 14px 40px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-light-custom {
            background: #fff;
            color: #764ba2;
        }
        .btn-light-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .btn-outline-custom {
            border: 2px solid #fff;
            color: #fff;
        }
        .btn-outline-custom:hover {
            background: #fff;
            color: #764ba2;
        }
        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 35px 25px;
            transition: all 0.3s ease;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.15);
        }
        .feature-icon {
            font-size: 2.8rem;
            margin-bottom: 15px;
        }
        .footer {
            padding: 30px 0;
            text-align: center;
            opacity: 0.8;
            font-size: 0.9rem;
        }
        .logo-icon {
            font-size: 1.8rem;
            margin-right: 8px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="bi bi-calendar-check logo-icon"></i>
                Student Attendance System
            </a>
            <div class="ms-auto">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-light-custom btn-custom btn-sm me-2">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-custom btn-custom btn-sm me-2">
                            Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-light-custom btn-custom btn-sm">
                                Register
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="hero-title mb-4">
                Manage Student Attendance <br> Efficiently & Easily
            </h1>
            <p class="hero-subtitle mb-5">
                A web-based system to track, manage, and report student attendance 
                with a modern and simple interface.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-light-custom btn-custom">
                        <i class="bi bi-speedometer2"></i> Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-light-custom btn-custom">
                        <i class="bi bi-person-plus"></i> Get Started
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-custom btn-custom">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon">👥</div>
                        <h5 class="fw-bold">Manage Students</h5>
                        <p class="mb-0 opacity-75">
                            Add, edit, and organize student profiles by class easily.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon">✅</div>
                        <h5 class="fw-bold">Track Attendance</h5>
                        <p class="mb-0 opacity-75">
                            Mark students as Present, Absent, or Late with a click.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon">📊</div>
                        <h5 class="fw-bold">Reports & Analytics</h5>
                        <p class="mb-0 opacity-75">
                            View attendance reports and percentage for each student.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p class="mb-0">
                &copy; {{ date('Y') }} Student Attendance System. Built with Laravel & Bootstrap 5.
            </p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>