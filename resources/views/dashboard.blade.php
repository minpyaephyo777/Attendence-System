<x-app-layout>
    <style>
        /* ===== PROFESSIONAL DESIGN SYSTEM — ROSE GOLD + COOL ===== */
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

            --text-primary:   #f7eef0;
            --text-secondary: #d4c0c2;
            --text-muted:     #a88f91;
            --text-dim:       #7a6062;

            --success: #7da87d;
            --success-bg: rgba(125,168,125,0.15);
            --warning: #d4a574;
            --warning-bg: rgba(212,165,116,0.15);
            --danger: #c47a82;
            --danger-bg: rgba(196,122,130,0.15);

            --space-1: 0.25rem;
            --space-2: 0.5rem;
            --space-3: 0.75rem;
            --space-4: 1rem;
            --space-5: 1.5rem;
            --space-6: 2rem;
            --space-7: 2.5rem;

            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --radius-pill: 9999px;

            --shadow-sm: 0 1px 2px rgba(0,0,0,0.3);
            --shadow-md: 0 4px 16px rgba(0,0,0,0.35);
            --shadow-lg: 0 16px 48px rgba(0,0,0,0.45);
            --shadow-glow: 0 0 32px rgba(212,160,167,0.2);

            --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
            --duration-base: 300ms;
            --duration-slow: 500ms;

            --font-sans: 'Plus Jakarta Sans', -apple-system, sans-serif;
            --font-serif: 'Fraunces', Georgia, serif;
        }

        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&display=swap');

        /* Cool rose gold ambient glow */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 70% 50% at 15% 0%, rgba(212,160,167,0.10), transparent 60%),
                radial-gradient(ellipse 60% 40% at 85% 30%, rgba(138,165,184,0.06), transparent 60%),
                radial-gradient(ellipse 50% 40% at 50% 100%, rgba(183,110,121,0.08), transparent 60%);
            z-index: -1;
            pointer-events: none;
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up { animation: fadeUp var(--duration-slow) var(--ease-out) both; }

        /* ===== HEADER & WIDGETS ===== */
        .dash-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: var(--space-4);
            margin-bottom: var(--space-6);
            animation: fadeUp var(--duration-slow) var(--ease-out) both;
        }
        .dash-header h1 {
            font-family: var(--font-serif);
            font-size: clamp(1.8rem, 3vw, 2.2rem);
            font-weight: 700;
            color: var(--text-primary);
            margin: 0 0 var(--space-1);
        }
        .dash-header p { color: var(--text-muted); margin: 0; }
        .dash-header p .name { color: var(--rose-300); font-weight: 600; }

        /* Widgets Container */
        .header-widgets {
            display: flex;
            align-items: center;
            gap: var(--space-3);
            flex-wrap: wrap;
        }

        /* Location Badge */
        .location-badge {
            display: inline-flex;
            align-items: center;
            gap: var(--space-2);
            padding: var(--space-2) var(--space-4);
            background: rgba(212,160,167,0.1);
            border: 1px solid rgba(212,160,167,0.2);
            border-radius: var(--radius-pill);
            font-size: 0.8rem;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all var(--duration-base) var(--ease-out);
        }
        .location-badge:hover {
            background: rgba(212,160,167,0.18);
            border-color: var(--rose-400);
        }
        .location-badge .status-dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: var(--danger);
        }
        .location-badge.active .status-dot { background: var(--rose-400); }

        /* Weather Widget */
        .weather-widget-mini {
            display: flex;
            align-items: center;
            gap: var(--space-3);
            padding: var(--space-2) var(--space-4);
            background: rgba(30,22,21,0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(212,160,167,0.15);
            border-radius: var(--radius-pill);
            box-shadow: var(--shadow-sm);
            transition: all var(--duration-base) var(--ease-out);
        }
        .weather-widget-mini:hover {
            transform: translateY(-2px);
            border-color: rgba(212,160,167,0.3);
        }
        .weather-widget-mini img { width: 32px; height: 32px; }
        .weather-widget-mini .temp { font-family: var(--font-serif); font-size: 1.1rem; font-weight: 700; line-height: 1; color: var(--text-primary); }
        .weather-widget-mini .desc { font-size: 0.7rem; color: var(--text-muted); text-transform: capitalize; }

        /* ===== STAT CARDS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: var(--space-4);
            margin-bottom: var(--space-6);
        }
        @media (min-width: 576px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (min-width: 992px) { .stats-grid { grid-template-columns: repeat(4, 1fr); } }

        .stat-card {
            position: relative;
            padding: var(--space-5);
            border-radius: var(--radius-lg);
            color: var(--text-primary);
            border: 1px solid rgba(212,160,167,0.12);
            backdrop-filter: blur(16px);
            box-shadow: var(--shadow-sm);
            transition: all var(--duration-base) var(--ease-out);
            height: 100%;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            border-color: rgba(212,160,167,0.25);
            box-shadow: var(--shadow-md), var(--shadow-glow);
        }
        
        .stat-students { background: linear-gradient(135deg, rgba(74,48,53,0.8) 0%, rgba(107,64,72,0.8) 100%); }
        .stat-classes  { background: linear-gradient(135deg, rgba(90,58,62,0.8) 0%, rgba(125,74,82,0.8) 100%); }
        .stat-present  { background: linear-gradient(135deg, rgba(139,90,98,0.9) 0%, rgba(183,110,121,0.9) 100%); }
        .stat-absent   { background: linear-gradient(135deg, rgba(107,42,48,0.8) 0%, rgba(139,58,66,0.8) 100%); }

        .stat-card .stat-label { font-size: 0.7rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: rgba(245,230,232,0.75); margin-bottom: var(--space-2); }
        .stat-card .stat-value { font-family: var(--font-serif); font-size: 2.2rem; font-weight: 700; line-height: 1; color: var(--text-primary); }
        .stat-card .stat-icon { font-size: 1.75rem; color: rgba(245,230,232,0.5); }

        /* ===== CHART & TABLE ===== */
        .chart-card, .table-card {
            background: rgba(30,22,21,0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(212,160,167,0.12);
            border-radius: var(--radius-xl);
            padding: var(--space-5);
            margin-bottom: var(--space-6);
            animation: fadeUp var(--duration-slow) var(--ease-out) both;
        }
        .table-card { padding: 0; overflow: hidden; }
        .chart-card h3 { font-family: var(--font-serif); font-size: 1.2rem; margin-bottom: var(--space-4); color: var(--text-primary); }

        .table-card .table { margin-bottom: 0; --bs-table-bg: transparent; color: var(--text-primary); }
        .table-card thead th {
            background: rgba(212,160,167,0.04); color: var(--text-muted); font-size: 0.7rem;
            text-transform: uppercase; letter-spacing: 0.08em; padding: var(--space-3) var(--space-4);
            border-bottom: 1px solid rgba(212,160,167,0.12);
        }
        .table-card tbody td {
            color: var(--text-secondary); padding: var(--space-4);
            border-bottom: 1px solid rgba(212,160,167,0.08); vertical-align: middle;
        }
        .table-card tbody td:nth-child(2) { color: var(--text-primary); font-weight: 500; }
        
        .badge-present { background: var(--success-bg); color: var(--success); border: 1px solid rgba(125,168,125,0.25); }
        .badge-absent  { background: var(--danger-bg); color: var(--danger); border: 1px solid rgba(196,122,130,0.25); }
        .badge-late    { background: var(--warning-bg); color: var(--warning); border: 1px solid rgba(212,165,116,0.25); }

        @media (max-width: 768px) {
            .dash-header { flex-direction: column; align-items: flex-start; }
            .header-widgets { width: 100%; margin-top: var(--space-3); }
        }
    </style>

    <div class="container py-4" style="max-width: 1280px;">
        
        {{-- HEADER + LOCATION + WEATHER --}}
        <div class="dash-header">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome back, <span class="name">{{ Auth::user()->name }}</span></p>
            </div>
            
            <div class="header-widgets">
                <!-- Location Badge -->
                <button type="button" class="location-badge" id="locationBadge" onclick="detectLocationManual()">
                    <span class="status-dot" id="locStatusDot"></span>
                    <i class="bi bi-geo-alt-fill"></i>
                    <span class="loc-text" id="locText">Location</span>
                </button>

                <!-- Weather Widget -->
                <div class="weather-widget-mini" id="weatherWidget">
                    <img id="weatherIcon" src="" alt="" style="display:none;">
                    <div>
                        <div class="temp" id="weatherTemp">--°C</div>
                        <div class="desc" id="weatherDesc">Loading...</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- STAT CARDS --}}
        <div class="stats-grid">
            <div class="stat-card stat-students animate-fade-up" style="animation-delay: 0.05s;">
                <div>
                    <div class="stat-label">Students</div>
                    <div class="stat-value">{{ \App\Models\Student::where('user_id', auth()->id())->count() }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            </div>
            <div class="stat-card stat-classes animate-fade-up" style="animation-delay: 0.1s;">
                <div>
                    <div class="stat-label">Classes</div>
                    <div class="stat-value">{{ \App\Models\ClassRoom::where('user_id', auth()->id())->count() }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-door-open-fill"></i></div>
            </div>
            <div class="stat-card stat-present animate-fade-up" style="animation-delay: 0.15s;">
                <div>
                    <div class="stat-label">Present Today</div>
                    <div class="stat-value">{{ \App\Models\Attendance::where('user_id', auth()->id())->where('date', today())->where('status', 'present')->count() }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
            </div>
            <div class="stat-card stat-absent animate-fade-up" style="animation-delay: 0.2s;">
                <div>
                    <div class="stat-label">Absent Today</div>
                    <div class="stat-value">{{ \App\Models\Attendance::where('user_id', auth()->id())->where('date', today())->where('status', 'absent')->count() }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-x-circle-fill"></i></div>
            </div>
        </div>

        {{-- CHART SECTION --}}
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="chart-card h-100">
                    <h3><i class="bi bi-bar-chart me-2" style="color:var(--rose-400);"></i>Attendance Overview</h3>
                    <div style="height: 250px;">
                        <canvas id="attendanceChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="chart-card h-100 d-flex flex-column justify-content-center align-items-center text-center">
                    <div style="font-size: 3rem; color: var(--rose-500); margin-bottom: 10px;">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h4 style="font-family:var(--font-serif); color:var(--text-primary);">Late Today</h4>
                    <p class="stat-value" style="font-size: 3rem; color:var(--warning); margin:0;">
                        {{ \App\Models\Attendance::where('user_id', auth()->id())->where('date', today())->where('status', 'late')->count() }}
                    </p>
                    <p style="color:var(--text-muted); font-size: 0.9rem;">Students marked as late</p>
                </div>
            </div>
        </div>

        {{-- CLASS LIST --}}
        @php
            $classRooms = \App\Models\ClassRoom::with('students')->where('user_id', auth()->id())->latest()->get();
        @endphp

        @foreach($classRooms as $classRoom)
            <div class="table-card mb-4">
                <div class="p-4 border-bottom" style="border-color: rgba(212,160,167,0.1) !important; display:flex; justify-content:space-between; align-items:center;">
                    <strong style="color: var(--text-primary); font-size: 1.1rem;">
                        <i class="bi bi-door-open me-2" style="color:var(--rose-400);"></i>{{ $classRoom->name }}
                    </strong>
                    <span class="badge" style="background: rgba(212,160,167,0.15); color: var(--rose-300); border: 1px solid rgba(212,160,167,0.25); border-radius: 999px; padding: 5px 12px;">
                        {{ $classRoom->students->count() }} Students
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>Present</th>
                                <th>Absent</th>
                                <th>Late</th>
                                <th>Attendance %</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($classRoom->students as $student)
                                @php
                                    $total = $student->attendances->count();
                                    $present = $student->attendances->where('status', 'present')->count();
                                    $absent = $student->attendances->where('status', 'absent')->count();
                                    $late = $student->attendances->where('status', 'late')->count();
                                    $percent = $total > 0 ? round(($present / $total) * 100, 1) : 0;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $student->name }}</td>
                                    <td><span class="badge badge-present">{{ $present }}</span></td>
                                    <td><span class="badge badge-absent">{{ $absent }}</span></td>
                                    <td><span class="badge badge-late">{{ $late }}</span></td>
                                    <td>
                                        <div class="progress" style="height: 8px; background: rgba(212,160,167,0.1); border-radius: 10px;">
                                            <div class="progress-bar" style="width: {{ $percent }}%; background: linear-gradient(90deg, var(--rose-600), var(--rose-400)); border-radius: 10px;"></div>
                                        </div>
                                        <small style="color:var(--text-muted); font-size:0.75rem; margin-top:4px; display:block;">{{ $percent }}%</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4" style="color: var(--text-muted);">
                                        No students in this class yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // ===== 1. LOCATION & WEATHER API =====
        function detectLocation() {
            if (!navigator.geolocation) {
                updateWeatherUI('Geolocation not supported');
                return;
            }
            
            // Show detecting state
            document.getElementById('weatherDesc').textContent = 'Detecting...';
            document.getElementById('locText').textContent = 'Locating...';

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude.toFixed(4);
                    const lng = position.coords.longitude.toFixed(4);
                    updateLocationBadge(lat, lng);
                    fetchWeather(lat, lng);
                },
                () => {
                    updateLocationBadge(null, null);
                    updateWeatherUI('Location denied — Yangon');
                    fetchWeather(16.8409, 96.1735); // Default Yangon
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 600000 }
            );
        }

        function detectLocationManual() {
            detectLocation();
        }

        function updateLocationBadge(lat, lng) {
            const badge = document.getElementById('locationBadge');
            const text = document.getElementById('locText');
            const dot = document.getElementById('locStatusDot');
            
            if (lat && lng) {
                badge.classList.add('active');
                text.textContent = `${lat}, ${lng}`;
                dot.style.background = 'var(--rose-400)';
            } else {
                badge.classList.remove('active');
                text.textContent = 'Location';
                dot.style.background = 'var(--danger)';
            }
        }

        function fetchWeather(lat, lng) {
            fetch(`/api/weather?lat=${lat}&lng=${lng}`)
                .then(r => r.json())
                .then(data => {
                    if (data.error || !data.main) {
                        updateWeatherUI('Weather unavailable');
                        return;
                    }
                    document.getElementById('weatherTemp').textContent = Math.round(data.main.temp) + '°C';
                    document.getElementById('weatherDesc').textContent = data.weather[0].description;
                    const icon = document.getElementById('weatherIcon');
                    icon.src = `https://openweathermap.org/img/wn/${data.weather[0].icon}.png`;
                    icon.style.display = 'block';
                })
                .catch(() => updateWeatherUI('Weather unavailable'));
        }

        function updateWeatherUI(msg) {
            document.getElementById('weatherDesc').textContent = msg;
            document.getElementById('weatherTemp').textContent = '--°C';
            document.getElementById('weatherIcon').style.display = 'none';
        }

        // Init Weather on Load
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(detectLocation, 500);
        });

        // ===== 2. CHART.JS ANIMATED CHART =====
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('attendanceChart').getContext('2d');
            
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(183, 110, 121, 0.8)');
            gradient.addColorStop(1, 'rgba(183, 110, 121, 0.1)');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Attendance',
                        data: [12, 19, 15, 22, 18, 5, 2],
                        backgroundColor: gradient,
                        borderColor: '#b76e79',
                        borderWidth: 1,
                        borderRadius: 6,
                        barThickness: 30,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(212,160,167,0.08)' },
                            ticks: { color: '#a88f91', font: { family: 'Plus Jakarta Sans' } }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#a88f91', font: { family: 'Plus Jakarta Sans' } }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeOutQuart'
                    }
                }
            });
        });
    </script>
</x-app-layout>