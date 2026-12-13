<x-app-layout>
    <style>
        /* ===== PROFESSIONAL DESIGN SYSTEM — ROSE GOLD + COOL ===== */
        :root {
            --bg-950: #0f0b0c;
            --bg-900: #16100f;
            --bg-800: #1e1615;
            --bg-700: #271d1c;

            --rose-50:  #fdf5f6;
            --rose-100: #fbe9eb;
            --rose-200: #f7d4d8;
            --rose-300: #f0b3ba;
            --rose-400: #e58e97;
            --rose-500: #d4a0a7;
            --rose-600: #b76e79;
            --rose-700: #9a5560;

            --cool-500: #8aa5b8;
            --cool-400: #a3bccd;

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
            --info: #8aa5b8;
            --info-bg: rgba(138,165,184,0.15);

            --space-1: 0.25rem;
            --space-2: 0.5rem;
            --space-3: 0.75rem;
            --space-4: 1rem;
            --space-5: 1.5rem;
            --space-6: 2rem;
            --space-7: 2.5rem;
            --space-8: 3rem;

            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --radius-pill: 9999px;

            --shadow-sm: 0 1px 2px rgba(0,0,0,0.3);
            --shadow-md: 0 4px 16px rgba(0,0,0,0.35);
            --shadow-lg: 0 16px 48px rgba(0,0,0,0.45);
            --shadow-glow: 0 0 32px rgba(212,160,167,0.2);

            --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
            --duration-fast: 180ms;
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
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.96); }
            to   { opacity: 1; transform: scale(1); }
        }
        @keyframes countUp {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-up { animation: fadeUp var(--duration-slow) var(--ease-out) both; }

        /* ===== HEADER ===== */
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: var(--space-3);
            margin-bottom: var(--space-6);
            animation: fadeUp var(--duration-slow) var(--ease-out) both;
        }
        .report-header h1 {
            font-family: var(--font-serif);
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 700;
            color: var(--text-primary);
            margin: 0 0 var(--space-1);
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
            gap: var(--space-2);
        }
        .report-header h1 i { color: var(--rose-400); font-size: 0.85em; }
        .report-header p {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin: 0;
        }
        .report-header p .period {
            color: var(--rose-300);
            font-weight: 600;
        }

        /* ===== GLASS CARD ===== */
        .glass-card {
            background: rgba(30,22,21,0.6) !important;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(212,160,167,0.12) !important;
            border-radius: var(--radius-xl) !important;
            box-shadow: var(--shadow-sm);
            color: var(--text-primary);
            overflow: hidden;
            animation: fadeUp var(--duration-slow) var(--ease-out) both;
        }
        .glass-card .card-body { color: var(--text-primary); padding: 0; }

        /* ===== TABLE ===== */
        .table {
            color: var(--text-primary);
            --bs-table-bg: transparent;
            margin-bottom: 0;
        }
        .table thead th {
            color: var(--text-muted);
            border-color: rgba(212,160,167,0.12);
            background: rgba(212,160,167,0.04);
            font-family: var(--font-sans);
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: var(--space-3) var(--space-4);
            border-bottom: 1px solid rgba(212,160,167,0.12);
        }
        .table tbody td {
            color: var(--text-secondary);
            border-color: rgba(212,160,167,0.08);
            padding: var(--space-4);
            font-size: 0.9rem;
            vertical-align: middle;
        }
        .table tbody td:first-child {
            color: var(--text-dim);
            font-family: var(--font-serif);
            font-weight: 600;
        }
        .table tbody td:nth-child(2) {
            color: var(--text-primary);
            font-weight: 500;
        }
        .table tbody tr {
            transition: background var(--duration-fast) var(--ease-out);
        }
        .table tbody tr:hover {
            background: rgba(212,160,167,0.04);
        }

        /* ===== BADGES ===== */
        .badge-custom {
            display: inline-flex;
            align-items: center;
            gap: var(--space-1);
            padding: var(--space-1) var(--space-3);
            font-size: 0.72rem;
            font-weight: 600;
            border-radius: var(--radius-pill);
        }
        .badge-present { background: var(--success-bg); color: var(--success); border: 1px solid rgba(125,168,125,0.25); }
        .badge-absent  { background: var(--danger-bg);  color: var(--danger);  border: 1px solid rgba(196,122,130,0.25); }
        .badge-late    { background: var(--warning-bg); color: var(--warning); border: 1px solid rgba(212,165,116,0.25); }
        .badge-info    { background: var(--info-bg);    color: var(--info);    border: 1px solid rgba(138,165,184,0.25); }
        .badge-rose    { background: rgba(212,160,167,0.15); color: var(--rose-300); border: 1px solid rgba(212,160,167,0.25); }

        /* ===== PROGRESS BAR ===== */
        .progress {
            background: rgba(212,160,167,0.1) !important;
            border-radius: var(--radius-pill);
            height: 18px !important;
            overflow: hidden;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.2);
        }
        .progress-bar {
            background: linear-gradient(90deg, var(--rose-600), var(--rose-400)) !important;
            color: var(--bg-950) !important;
            font-weight: 700;
            font-size: 0.7rem;
            border-radius: var(--radius-pill);
            transition: width var(--duration-slow) var(--ease-out);
            box-shadow: 0 0 12px rgba(212,160,167,0.3);
        }

        /* ===== MOBILE CARDS ===== */
        .mobile-report-card {
            background: rgba(30,22,21,0.6);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(212,160,167,0.12);
            border-radius: var(--radius-lg);
            padding: var(--space-4);
            margin-bottom: var(--space-3);
            transition: all var(--duration-base) var(--ease-out);
            animation: fadeUp var(--duration-slow) var(--ease-out) both;
        }
        .mobile-report-card:hover {
            border-color: rgba(212,160,167,0.2);
            box-shadow: var(--shadow-md);
        }
        .mobile-report-card .student-name {
            font-family: var(--font-sans);
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0 0 var(--space-1);
        }
        .mobile-report-card .student-class {
            font-size: 0.8rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: var(--space-1);
        }
        .mobile-report-card .student-class i { color: var(--rose-400); }
        .mobile-report-card .percent-badge {
            background: linear-gradient(135deg, var(--rose-600), var(--rose-500));
            color: var(--bg-950);
            font-weight: 700;
            font-size: 0.8rem;
            padding: var(--space-1) var(--space-3);
            border-radius: var(--radius-pill);
            box-shadow: 0 2px 8px rgba(183,110,121,0.3);
            white-space: nowrap;
        }

        /* Stat mini boxes inside mobile card */
        .mini-stat {
            padding: var(--space-2);
            border-radius: var(--radius-sm);
            text-align: center;
            transition: transform var(--duration-base) var(--ease-out);
        }
        .mini-stat:hover { transform: translateY(-2px); }
        .mini-stat-label {
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 2px;
        }
        .mini-stat-value {
            font-family: var(--font-serif);
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1;
        }
        .mini-total   { background: rgba(212,160,167,0.08); }
        .mini-total .mini-stat-label { color: var(--text-muted); }
        .mini-present { background: var(--success-bg); }
        .mini-present .mini-stat-label { color: var(--success); }
        .mini-absent  { background: var(--danger-bg); }
        .mini-absent .mini-stat-label { color: var(--danger); }
        .mini-late    { background: var(--warning-bg); }
        .mini-late .mini-stat-label { color: var(--warning); }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: var(--space-7) var(--space-4);
            text-align: center;
        }
        .empty-state-icon {
            font-size: 2.5rem;
            color: var(--text-dim);
            margin-bottom: var(--space-3);
            opacity: 0.6;
        }
        .empty-state-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: var(--space-1);
        }
        .empty-state-text {
            font-size: 0.85rem;
            color: var(--text-muted);
        }
        .alert-info-custom {
            background: var(--info-bg);
            border: 1px solid rgba(138,165,184,0.3);
            color: var(--info);
            border-radius: var(--radius-lg);
            padding: var(--space-5);
            text-align: center;
            font-size: 0.9rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .report-header h1 { font-size: 1.4rem; }
            .report-header p { font-size: 0.8rem; }
            .mobile-report-card { padding: var(--space-3); }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>

    <div class="container py-4" style="max-width: 1280px;">

        <!-- ===== HEADER ===== -->
        <div class="report-header">
            <div>
                <h1>
                    <i class="bi bi-graph-up-arrow"></i>
                    Attendance Report
                </h1>
                <p>Overview for <span class="period">{{ now()->format('F Y') }}</span></p>
            </div>
        </div>

        {{-- ========================================= --}}
        {{-- DESKTOP VIEW (Table) --}}
        {{-- ========================================= --}}
        <div class="card glass-card d-none d-md-block">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Student</th>
                                <th>Class</th>
                                <th style="width: 80px;">Total</th>
                                <th style="width: 90px;">Present</th>
                                <th style="width: 90px;">Absent</th>
                                <th style="width: 80px;">Late</th>
                                <th style="width: 200px;">Attendance %</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reportData as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data['name'] }}</td>
                                <td>{{ $data['class'] }}</td>
                                <td style="color: var(--text-primary); font-weight: 600;">{{ $data['total'] }}</td>
                                <td><span class="badge-custom badge-present">{{ $data['present'] }}</span></td>
                                <td><span class="badge-custom badge-absent">{{ $data['absent'] }}</span></td>
                                <td><span class="badge-custom badge-late">{{ $data['late'] }}</span></td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: {{ $data['percentage'] }}%;">
                                            {{ $data['percentage'] }}%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <div class="empty-state-icon"><i class="bi bi-bar-chart"></i></div>
                                        <div class="empty-state-title">No Data Available</div>
                                        <div class="empty-state-text">Attendance records will appear here once students are marked.</div>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ========================================= --}}
        {{-- MOBILE VIEW (Cards) --}}
        {{-- ========================================= --}}
        <div class="d-md-none">
            @forelse($reportData as $data)
                <div class="mobile-report-card" style="animation-delay: {{ $loop->index * 0.05 }}s;">

                    {{-- Student & Class + Percent --}}
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="student-name">{{ $data['name'] }}</h5>
                            <span class="student-class">
                                <i class="bi bi-door-open"></i> {{ $data['class'] }}
                            </span>
                        </div>
                        <span class="percent-badge">{{ $data['percentage'] }}%</span>
                    </div>

                    {{-- Progress Bar --}}
                    <div class="progress mb-3" style="height: 12px !important;">
                        <div class="progress-bar" style="width: {{ $data['percentage'] }}%;"></div>
                    </div>

                    {{-- Stats Grid --}}
                    <div class="row g-2">
                        <div class="col-3">
                            <div class="mini-stat mini-total">
                                <div class="mini-stat-label">Total</div>
                                <div class="mini-stat-value">{{ $data['total'] }}</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="mini-stat mini-present">
                                <div class="mini-stat-label">Present</div>
                                <div class="mini-stat-value">{{ $data['present'] }}</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="mini-stat mini-absent">
                                <div class="mini-stat-label">Absent</div>
                                <div class="mini-stat-value">{{ $data['absent'] }}</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="mini-stat mini-late">
                                <div class="mini-stat-label">Late</div>
                                <div class="mini-stat-value">{{ $data['late'] }}</div>
                            </div>
                        </div>
                    </div>

                </div>
            @empty
                <div class="alert-info-custom">
                    <i class="bi bi-info-circle me-2"></i>No data available.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>