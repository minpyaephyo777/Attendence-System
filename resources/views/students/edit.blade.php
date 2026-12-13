<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h2 class="font-semibold text-xl mb-0" style="color: var(--text-primary); font-family: var(--font-serif);">
                Edit Student
            </h2>
            <a href="{{ route('students.index') }}" class="btn-custom btn-outline-custom btn-sm-custom">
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

            --danger: #c47a82;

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

            --shadow-md: 0 4px 16px rgba(0,0,0,0.35);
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
            display: inline-flex; align-items: center; justify-content: center; gap: var(--space-2);
            padding: var(--space-3) var(--space-5); font-family: var(--font-sans); font-size: 0.9rem;
            font-weight: 600; border-radius: var(--radius-pill); border: 1px solid transparent;
            cursor: pointer; transition: all var(--duration-base) var(--ease-out); text-decoration: none;
        }
        .btn-sm-custom { padding: var(--space-2) var(--space-4); font-size: 0.8rem; }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--rose-600) 0%, var(--rose-700) 100%);
            color: var(--bg-950); border-color: var(--rose-600);
            box-shadow: 0 4px 16px rgba(183,110,121,0.35);
        }
        .btn-primary-custom:hover {
            color: var(--bg-950); transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(183,110,121,0.5), var(--shadow-glow);
        }

        .btn-outline-custom { background: transparent; color: var(--text-primary); border-color: rgba(212,160,167,0.4); }
        .btn-outline-custom:hover { background: rgba(212,160,167,0.1); border-color: var(--rose-400); color: var(--rose-200); }
        .btn-ghost-custom { background: rgba(212,160,167,0.06); color: var(--text-secondary); border: 1px solid rgba(212,160,167,0.15); }
        .btn-ghost-custom:hover { background: rgba(212,160,167,0.12); color: var(--text-primary); border-color: rgba(212,160,167,0.3); }

        /* ===== GLASS CARD ===== */
        .glass-card {
            background: rgba(30,22,21,0.6) !important; backdrop-filter: blur(20px);
            border: 1px solid rgba(212,160,167,0.12) !important; border-radius: var(--radius-xl) !important;
            box-shadow: var(--shadow-md); color: var(--text-primary); overflow: hidden;
            animation: fadeUp var(--duration-slow) var(--ease-out) both;
        }
        .glass-card .card-body { padding: var(--space-7) !important; }

        /* ===== FORM CONTROLS ===== */
        .form-label {
            display: block; font-family: var(--font-sans); font-size: 0.8rem; font-weight: 600;
            letter-spacing: 0.03em; text-transform: uppercase; color: var(--text-muted); margin-bottom: var(--space-2);
        }
        .form-control {
            width: 100%; padding: var(--space-3) var(--space-4);
            background: rgba(212,160,167,0.05); border: 1px solid rgba(212,160,167,0.15);
            border-radius: var(--radius-md); color: var(--text-primary); font-size: 0.95rem; transition: all var(--duration-base) var(--ease-out);
        }
        .form-control::placeholder { color: var(--text-dim); }
        .form-control:focus {
            outline: none; background: rgba(212,160,167,0.08);
            border-color: var(--rose-500); box-shadow: 0 0 0 3px rgba(212,160,167,0.15);
        }
        .form-control:hover:not(:focus) { border-color: rgba(212,160,167,0.25); }

        select.form-control {
            appearance: none; -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23d4c0c2' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right var(--space-4) center; padding-right: var(--space-7);
            cursor: pointer;
        }
        select.form-control option { background: var(--bg-800); color: var(--text-primary); padding: var(--space-3); }

        .text-danger { display: block; margin-top: var(--space-1); font-size: 0.78rem; color: var(--danger); font-weight: 500; }

        /* ===== FORM LAYOUT ===== */
        .form-footer {
            display: flex; gap: var(--space-3); flex-wrap: wrap;
            margin-top: var(--space-6); padding-top: var(--space-5); border-top: 1px solid rgba(212,160,167,0.1);
        }
        .field-group { margin-bottom: var(--space-5); animation: fadeUp var(--duration-slow) var(--ease-out) both; }
        .field-group:nth-child(1) { animation-delay: 0.05s; }
        .field-group:nth-child(2) { animation-delay: 0.1s; }
        .field-group:nth-child(3) { animation-delay: 0.15s; }
        .field-group:nth-child(4) { animation-delay: 0.2s; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .glass-card .card-body { padding: var(--space-5) !important; }
            .form-footer { flex-direction: column; }
            .form-footer .btn-custom { width: 100%; }
        }
    </style>

    <div class="py-4 py-md-5">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="card glass-card">
                <div class="card-body">

                    <!-- Form Action points to UPDATE with the $student object -->
                    <form action="{{ route('students.update', $student->id) }}" method="POST">
                        @csrf 
                        @method('PUT')

                        <div class="field-group">
                            <label class="form-label">Student ID</label>
                            <input type="text" name="student_code" class="form-control"
                                   value="{{ old('student_code', $student->student_code) }}" placeholder="e.g. STU001" required>
                            @error('student_code') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="field-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', $student->name) }}" placeholder="Enter full name" required>
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="field-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email', $student->email) }}" placeholder="you@example.com" required>
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="field-group">
                            <label class="form-label">Class</label>
                            <select name="class_room_id" class="form-control" required>
                                <option value="">-- Select Class --</option>
                                @foreach($classRooms as $room)
                                    <option value="{{ $room->id }}" {{ old('class_room_id', $student->class_room_id) == $room->id ? 'selected' : '' }}>
                                        {{ $room->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('class_room_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-footer">
                            <button type="submit" class="btn-custom btn-primary-custom">
                                <i class="bi bi-check-lg"></i> Update Student
                            </button>
                            <a href="{{ route('students.index') }}" class="btn-custom btn-ghost-custom">
                                <i class="bi bi-x-lg"></i> Cancel
                            </a>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>