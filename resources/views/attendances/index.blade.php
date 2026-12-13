<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h2 class="font-semibold text-xl mb-0" style="color: var(--text-primary); font-family: var(--font-serif);">
                Attendance
            </h2>
            <a href="{{ route('attendances.create') }}" class="btn-custom btn-primary-custom btn-sm-custom">
                <i class="bi bi-plus-lg"></i> Mark Attendance
            </a>
        </div>
    </x-slot>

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

        /* ===== BUTTONS ===== */
        .btn-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-2);
            padding: var(--space-3) var(--space-5);
            font-family: var(--font-sans);
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 0.01em;
            border-radius: var(--radius-pill);
            border: 1px solid transparent;
            cursor: pointer;
            transition: all var(--duration-base) var(--ease-out);
            white-space: nowrap;
            text-decoration: none;
        }
        .btn-custom:active { transform: translateY(1px); }
        .btn-sm-custom { padding: var(--space-2) var(--space-4); font-size: 0.8rem; }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--rose-600) 0%, var(--rose-700) 100%);
            color: var(--bg-950);
            border-color: var(--rose-600);
            box-shadow: 0 4px 16px rgba(183,110,121,0.35);
        }
        .btn-primary-custom:hover {
            color: var(--bg-950);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(183,110,121,0.5), var(--shadow-glow);
        }

        .btn-edit-custom {
            background: var(--warning-bg);
            color: var(--warning);
            border: 1px solid rgba(212,165,116,0.3);
            border-radius: var(--radius-md);
            padding: var(--space-1) var(--space-3);
            font-size: 0.75rem;
            font-weight: 600;
            transition: all var(--duration-base) var(--ease-out);
        }
        .btn-edit-custom:hover {
            background: rgba(212,165,116,0.25);
            color: var(--warning);
            border-color: var(--warning);
        }

        .btn-delete-custom {
            background: var(--danger-bg);
            color: var(--danger);
            border: 1px solid rgba(196,122,130,0.3);
            border-radius: var(--radius-md);
            padding: var(--space-1) var(--space-3);
            font-size: 0.75rem;
            font-weight: 600;
            transition: all var(--duration-base) var(--ease-out);
        }
        .btn-delete-custom:hover {
            background: rgba(196,122,130,0.25);
            color: var(--danger);
            border-color: var(--danger);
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

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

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
        .table tbody tr { transition: background var(--duration-fast) var(--ease-out); }
        .table tbody tr:hover { background: rgba(212,160,167,0.04); }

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

        /* ===== ALERTS ===== */
        .alert-success-custom {
            background: var(--success-bg);
            border: 1px solid rgba(125,168,125,0.3);
            color: var(--success);
            border-radius: var(--radius-lg);
            padding: var(--space-4) var(--space-5);
            font-size: 0.9rem;
            margin-bottom: var(--space-4);
            animation: fadeUp var(--duration-slow) var(--ease-out) both;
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

        /* ===== MOBILE CARD ===== */
        .mobile-attendance-card {
            background: rgba(30,22,21,0.6);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(212,160,167,0.12);
            border-radius: var(--radius-lg);
            padding: var(--space-4);
            margin-bottom: var(--space-3);
            transition: all var(--duration-base) var(--ease-out);
            animation: fadeUp var(--duration-slow) var(--ease-out) both;
        }
        .mobile-attendance-card:hover {
            border-color: rgba(212,160,167,0.2);
            box-shadow: var(--shadow-md);
        }
        .mobile-attendance-card h5 {
            font-family: var(--font-sans);
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }
        .mobile-attendance-card .date-line {
            font-size: 0.82rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: var(--space-1);
            margin-bottom: var(--space-3);
        }
        .mobile-attendance-card .date-line i { color: var(--rose-400); }
        .mobile-attendance-card .action-row {
            display: flex;
            gap: var(--space-2);
        }
        .mobile-attendance-card .action-row > * { flex: 1; }
        .mobile-attendance-card .action-row .btn-edit-custom,
        .mobile-attendance-card .action-row .btn-delete-custom {
            padding: var(--space-2) var(--space-3);
            font-size: 0.8rem;
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-1);
        }

        /* ===== PAGINATION ===== */
        .pagination { margin: 0; }
        .pagination .page-link {
            background: rgba(212,160,167,0.08);
            border-color: rgba(212,160,167,0.2);
            color: var(--text-secondary);
            border-radius: var(--radius-md) !important;
            margin: 0 2px;
            font-size: 0.85rem;
            transition: all var(--duration-base) var(--ease-out);
        }
        .pagination .page-link:hover {
            background: rgba(212,160,167,0.18);
            color: var(--rose-200);
            border-color: var(--rose-500);
        }
        .pagination .page-item.active .page-link {
            background: var(--rose-600);
            border-color: var(--rose-600);
            color: var(--bg-950);
            font-weight: 700;
        }
        .pagination .page-item.disabled .page-link {
            background: rgba(212,160,167,0.03);
            color: var(--text-dim);
            border-color: rgba(212,160,167,0.1);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .mobile-attendance-card { padding: var(--space-3); }
            .mobile-attendance-card h5 { font-size: 0.95rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>

    <div class="py-4 py-md-5">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="alert-success-custom alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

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
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th style="width: 160px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendances as $attendance)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $attendance->student->name ?? '-' }}</td>
                                    <td style="color: var(--text-muted);">
                                        <i class="bi bi-calendar me-1"></i>{{ $attendance->date }}
                                    </td>
                                    <td>
                                        @if($attendance->status == 'present')
                                            <span class="badge-custom badge-present">
                                                <i class="bi bi-check-circle-fill"></i> Present
                                            </span>
                                        @elseif($attendance->status == 'absent')
                                            <span class="badge-custom badge-absent">
                                                <i class="bi bi-x-circle-fill"></i> Absent
                                            </span>
                                        @else
                                            <span class="badge-custom badge-late">
                                                <i class="bi bi-clock-fill"></i> Late
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('attendances.edit', $attendance) }}" class="btn-edit-custom">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <form action="{{ route('attendances.destroy', $attendance) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this record?')">
                                                @csrf @method('DELETE')
                                                <button class="btn-delete-custom">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <div class="empty-state-icon"><i class="bi bi-calendar-check"></i></div>
                                            <div class="empty-state-title">No Attendance Records</div>
                                            <div class="empty-state-text">Attendance will appear here once you start marking.</div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="d-none d-md-flex justify-content-center mt-4">
                {{ $attendances->links() }}
            </div>

            {{-- ========================================= --}}
            {{-- MOBILE VIEW (Cards) --}}
            {{-- ========================================= --}}
            <div class="d-md-none">
                @forelse($attendances as $attendance)
                    <div class="mobile-attendance-card" style="animation-delay: {{ $loop->index * 0.05 }}s;">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5>{{ $attendance->student->name ?? '-' }}</h5>
                            @if($attendance->status == 'present')
                                <span class="badge-custom badge-present">Present</span>
                            @elseif($attendance->status == 'absent')
                                <span class="badge-custom badge-absent">Absent</span>
                            @else
                                <span class="badge-custom badge-late">Late</span>
                            @endif
                        </div>

                        <div class="date-line">
                            <i class="bi bi-calendar"></i> {{ $attendance->date }}
                        </div>

                        <div class="action-row">
                            <a href="{{ route('attendances.edit', $attendance) }}" class="btn-edit-custom">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('attendances.destroy', $attendance) }}" method="POST" onsubmit="return confirm('Delete this record?')">
                                @csrf @method('DELETE')
                                <button class="btn-delete-custom">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="alert-info-custom">
                        <i class="bi bi-info-circle me-2"></i>No attendance records yet.
                    </div>
                @endforelse

                <div class="mt-3 d-flex justify-content-center">
                    {{ $attendances->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>