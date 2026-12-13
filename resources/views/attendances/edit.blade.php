<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h2 class="font-semibold text-xl mb-0" style="color: var(--text-primary); font-family: var(--font-serif);">
                Edit Attendance
            </h2>
            <a href="{{ route('attendances.index') }}" class="btn-custom btn-outline-custom btn-sm-custom">
                <i class="bi bi-arrow-left"></i> Back to List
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
            --info: #8aa5b8;
            --info-bg: rgba(138,165,184,0.15);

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

        .btn-outline-custom {
            background: transparent;
            color: var(--text-primary);
            border-color: rgba(212,160,167,0.4);
        }
        .btn-outline-custom:hover {
            background: rgba(212,160,167,0.1);
            border-color: var(--rose-400);
            color: var(--rose-200);
        }

        .btn-ghost-custom {
            background: rgba(212,160,167,0.06);
            color: var(--text-secondary);
            border: 1px solid rgba(212,160,167,0.15);
        }
        .btn-ghost-custom:hover {
            background: rgba(212,160,167,0.12);
            color: var(--text-primary);
            border-color: rgba(212,160,167,0.3);
        }

        /* ===== GLASS CARD ===== */
        .glass-card {
            background: rgba(30,22,21,0.6) !important;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(212,160,167,0.12) !important;
            border-radius: var(--radius-xl) !important;
            box-shadow: var(--shadow-md);
            color: var(--text-primary);
            overflow: hidden;
            animation: fadeUp var(--duration-slow) var(--ease-out) both;
        }
        .glass-card .card-body {
            padding: var(--space-7) !important;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ===== FORM CONTROLS ===== */
        .form-label {
            display: block;
            font-family: var(--font-sans);
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: var(--space-2);
        }

        .form-control {
            width: 100%;
            padding: var(--space-3) var(--space-4);
            background: rgba(212,160,167,0.05) !important;
            border: 1px solid rgba(212,160,167,0.18) !important;
            border-radius: var(--radius-md) !important;
            color: var(--text-primary) !important;
            font-family: var(--font-sans);
            font-size: 0.95rem;
            transition: all var(--duration-base) var(--ease-out);
        }
        .form-control::placeholder { color: var(--text-dim); }
        .form-control:focus {
            outline: none;
            background: rgba(212,160,167,0.08) !important;
            border-color: var(--rose-500) !important;
            box-shadow: 0 0 0 3px rgba(212,160,167,0.15) !important;
            color: var(--text-primary);
        }
        .form-control:hover:not(:focus) {
            border-color: rgba(212,160,167,0.3) !important;
        }

        select.form-control {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23d4c0c2' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right var(--space-4) center;
            padding-right: var(--space-7) !important;
            cursor: pointer;
        }
        select.form-control option {
            background: var(--bg-800);
            color: var(--text-primary);
            padding: var(--space-3);
        }

        /* Date input icon color fix */
        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(0.8) sepia(20%) saturate(500%) hue-rotate(300deg);
            cursor: pointer;
        }

        /* ===== ERROR MESSAGE ===== */
        .text-danger {
            display: block;
            margin-top: var(--space-1);
            font-size: 0.78rem;
            color: var(--danger);
            font-weight: 500;
        }

        /* ===== FORM FOOTER ===== */
        .form-footer {
            display: flex;
            gap: var(--space-3);
            flex-wrap: wrap;
            margin-top: var(--space-6);
            padding-top: var(--space-5);
            border-top: 1px solid rgba(212,160,167,0.1);
        }

        /* ===== FIELD WRAPPER ===== */
        .field-group {
            margin-bottom: var(--space-5);
            animation: fadeUp var(--duration-slow) var(--ease-out) both;
        }
        .field-group:nth-child(1) { animation-delay: 0.05s; }
        .field-group:nth-child(2) { animation-delay: 0.1s; }
        .field-group:nth-child(3) { animation-delay: 0.15s; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .glass-card .card-body { padding: var(--space-5) !important; }
            .form-footer { flex-direction: column; }
            .form-footer .btn-custom { width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>

    <div class="py-4 py-md-5">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="card glass-card">
                <div class="card-body">

                    <form action="{{ route('attendances.update', $attendance) }}" method="POST">
                        @csrf @method('PUT')

                        <div class="field-group">
                            <label class="form-label" for="student_id">Student</label>
                            <select name="student_id" id="student_id" class="form-control" required>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" {{ $attendance->student_id == $student->id ? 'selected' : '' }}>
                                        {{ $student->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('student_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label class="form-label" for="date">Date</label>
                            <input type="date" name="date" id="date" class="form-control" value="{{ $attendance->date }}" required>
                            @error('date')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label class="form-label" for="status">Status</label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="present" {{ $attendance->status == 'present' ? 'selected' : '' }}>Present</option>
                                <option value="absent" {{ $attendance->status == 'absent' ? 'selected' : '' }}>Absent</option>
                                <option value="late" {{ $attendance->status == 'late' ? 'selected' : '' }}>Late</option>
                            </select>
                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-footer">
                            <button type="submit" class="btn-custom btn-primary-custom">
                                <i class="bi bi-check-lg"></i> Update Attendance
                            </button>
                            <a href="{{ route('attendances.index') }}" class="btn-custom btn-ghost-custom">
                                <i class="bi bi-x-lg"></i> Cancel
                            </a>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>