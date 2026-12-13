<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h2 class="mb-0" style="font-family: var(--font-serif); font-size: 2rem; color: var(--rose-400);">
                Classes
            </h2>
            <a href="{{ route('class-rooms.create') }}" class="btn-custom btn-primary-custom">
                <i class="bi bi-plus-lg"></i> Add Class
            </a>
        </div>
    </x-slot>

    <style>
        /* ===== ROSE GOLD THEME OVERRIDES FOR THIS PAGE ===== */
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
            --info: #8aa5b8;
            --info-bg: rgba(138,165,184,0.15);

            --glass-bg: rgba(30,22,21,0.6);
            --glass-border: rgba(212,160,167,0.15);
            --shadow-glow: 0 0 32px rgba(212,160,167,0.2);
            --font-sans: 'Plus Jakarta Sans', sans-serif;
            --font-serif: 'Fraunces', serif;
        }

        /* Apply Rose Gold ambient background */
        body {
            background-color: var(--bg-950) !important;
            background-image: 
                radial-gradient(ellipse 70% 50% at 15% 0%, rgba(212,160,167,0.10), transparent 60%),
                radial-gradient(ellipse 60% 40% at 85% 30%, rgba(138,165,184,0.06), transparent 60%),
                radial-gradient(ellipse 50% 40% at 50% 100%, rgba(183,110,121,0.08), transparent 60%) !important;
        }

        /* Buttons */
        .btn-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            font-family: var(--font-sans);
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 9999px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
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
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.75rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .btn-edit-custom:hover { background: rgba(212,165,116,0.25); color: var(--warning); }

        .btn-delete-custom {
            background: var(--danger-bg);
            color: var(--danger);
            border: 1px solid rgba(196,122,130,0.3);
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.75rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .btn-delete-custom:hover { background: rgba(196,122,130,0.25); color: var(--danger); }

        /* Badges */
        .badge-custom {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 9999px;
        }
        .badge-info { background: var(--info-bg); color: var(--info); border: 1px solid rgba(138,165,184,0.25); }

        /* Table */
        .card {
            background: var(--glass-bg) !important;
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border) !important;
            border-radius: 20px !important;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
        }
        .table { color: var(--text-primary) !important; --bs-table-bg: transparent; }
        .table thead th {
            color: var(--text-muted) !important;
            background: rgba(212,160,167,0.04) !important;
            border-bottom: 1px solid var(--glass-border) !important;
            text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.08em;
        }
        .table tbody td {
            color: var(--text-secondary) !important;
            border-bottom: 1px solid rgba(212,160,167,0.08) !important;
        }
        .table-hover tbody tr:hover { background-color: rgba(212,160,167,0.04) !important; }

        /* Mobile Cards */
        .mobile-class-card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 16px;
            transition: all 0.3s ease;
            animation: fadeUp 0.5s ease both;
        }
        .mobile-class-card:hover {
            border-color: rgba(212,160,167,0.3);
            box-shadow: 0 8px 24px rgba(0,0,0,0.4);
        }
        .mobile-class-card h5 {
            font-family: var(--font-sans);
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }
        .mobile-class-card .student-count {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 12px;
            background: linear-gradient(135deg, var(--rose-600), var(--rose-700));
            color: var(--bg-950);
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 999px;
        }
        .mobile-class-card .action-row {
            display: flex;
            gap: 8px;
            margin-top: 16px;
        }
        .mobile-class-card .action-row > * { flex: 1; }
        .mobile-class-card .action-row .btn-edit-custom,
        .mobile-class-card .action-row .btn-delete-custom {
            padding: 10px;
            font-size: 0.8rem;
            width: 100%;
            justify-content: center;
        }

        /* Empty State */
        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state-icon { font-size: 3rem; color: var(--text-muted); margin-bottom: 12px; opacity: 0.5; }
        .empty-state-title { font-size: 1.1rem; font-weight: 600; color: var(--text-primary); margin-bottom: 4px; }
        .empty-state-text { font-size: 0.9rem; color: var(--text-muted); }

        /* Animations */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <div class="py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="background: var(--success-bg); border: 1px solid rgba(125,168,125,0.3); color: var(--success); border-radius: 12px;">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- ========================================= --}}
        {{-- DESKTOP VIEW (Table) --}}
        {{-- ========================================= --}}
        <div class="card d-none d-md-block">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Class Name</th>
                            <th>Total Students</th>
                            <th style="width: 160px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($classRooms as $classRoom)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong style="color: var(--rose-300); font-weight: 600;">{{ $classRoom->name }}</strong></td>
                            <td>
                                <span class="badge-custom badge-info">
                                    <i class="bi bi-people-fill"></i> {{ $classRoom->students->count() }} Students
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('class-rooms.edit', $classRoom) }}" class="btn-edit-custom">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('class-rooms.destroy', $classRoom) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this class?')">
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
                            <td colspan="4">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="bi bi-door-open"></i></div>
                                    <div class="empty-state-title">No Classes Yet</div>
                                    <div class="empty-state-text">Create your first class to get started.</div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="d-none d-md-flex justify-content-center mt-4">
            {{ $classRooms->links() }}
        </div>

        {{-- ========================================= --}}
        {{-- MOBILE VIEW (Cards) --}}
        {{-- ========================================= --}}
        <div class="d-md-none">
            @forelse($classRooms as $classRoom)
                <div class="mobile-class-card" style="animation-delay: {{ $loop->index * 0.05 }}s;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5>{{ $classRoom->name }}</h5>
                        <span class="student-count">
                            <i class="bi bi-people-fill"></i> {{ $classRoom->students->count() }}
                        </span>
                    </div>

                    <div class="action-row">
                        <a href="{{ route('class-rooms.edit', $classRoom) }}" class="btn-edit-custom">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('class-rooms.destroy', $classRoom) }}" method="POST" onsubmit="return confirm('Delete this class?')">
                            @csrf @method('DELETE')
                            <button class="btn-delete-custom">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="alert text-center p-4 rounded" style="background: var(--bg-800); border: 1px solid var(--glass-border); color: var(--text-muted);">
                    <i class="bi bi-info-circle me-2"></i>No classes yet.
                </div>
            @endforelse

            <div class="mt-3 d-flex justify-content-center">
                {{ $classRooms->links() }}
            </div>
        </div>
    </div>
</x-app-layout>