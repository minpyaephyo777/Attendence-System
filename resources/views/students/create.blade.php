<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h2 class="font-semibold text-xl mb-0" style="color: var(--text-primary); font-family: var(--font-serif);">
                Add New Student
            </h2>
            <a href="{{ route('students.index') }}" class="btn-custom btn-outline-custom btn-sm-custom">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
    </x-slot>

    <style>
        :root {
            --bg-950: #0f0b0c;
            --bg-800: #1e1615;
            --rose-400: #e58e97;
            --rose-500: #d4a0a7;
            --rose-600: #b76e79;
            --rose-700: #9a5560;
            --text-primary: #f7eef0;
            --text-muted: #a88f91;
            --danger: #c47a82;
            --glass-border: rgba(212,160,167,0.15);
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 70% 50% at 15% 0%, rgba(212,160,167,0.10), transparent 60%),
                radial-gradient(ellipse 60% 40% at 85% 30%, rgba(138,165,184,0.06), transparent 60%);
            z-index: -1;
            pointer-events: none;
        }

        .btn-custom {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 12px 24px; font-weight: 600; border-radius: 9999px;
            border: 1px solid transparent; cursor: pointer; transition: all 0.3s ease; text-decoration: none;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--rose-600) 0%, var(--rose-700) 100%);
            color: var(--bg-950); border-color: var(--rose-600);
            box-shadow: 0 4px 16px rgba(183,110,121,0.35);
        }
        .btn-primary-custom:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(183,110,121,0.5); color: var(--bg-950); }
        .btn-outline-custom { background: transparent; color: var(--text-primary); border-color: rgba(212,160,167,0.4); }
        .btn-outline-custom:hover { background: rgba(212,160,167,0.1); color: #fff; }
        .btn-sm-custom { padding: 8px 16px; font-size: 0.8rem; }

        .glass-card {
            background: rgba(30,22,21,0.6) !important;
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border) !important;
            border-radius: 20px !important;
            box-shadow: 0 16px 48px rgba(0,0,0,0.4);
        }
        .glass-card .card-body { padding: 40px !important; }

        .form-label {
            display: block; font-size: 0.8rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.05em;
            color: var(--text-muted); margin-bottom: 8px;
        }
        .form-control {
            width: 100%; padding: 14px 16px;
            background: rgba(212,160,167,0.05) !important;
            border: 1px solid rgba(212,160,167,0.18) !important;
            border-radius: 12px !important;
            color: var(--text-primary) !important;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            background: rgba(212,160,167,0.08) !important;
            border-color: var(--rose-500) !important;
            box-shadow: 0 0 0 3px rgba(212,160,167,0.15) !important;
            outline: none;
        }
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23d4c0c2' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 40px;
        }
        .text-danger { color: var(--danger); font-size: 0.8rem; margin-top: 4px; display: block; }
        .field-group { margin-bottom: 24px; }
    </style>

    <div class="py-4 py-md-5">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="card glass-card">
                <div class="card-body">

                    {{-- Point to store, not update --}}
                    <form action="{{ route('students.store') }}" method="POST">
                        @csrf

                        <div class="field-group">
                            <label class="form-label">Student ID</label>
                            <input type="text" name="student_code" class="form-control"
                                   value="{{ old('student_code') }}" placeholder="e.g. STU001" required>
                            @error('student_code') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="field-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name') }}" placeholder="Enter full name" required>
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="field-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email') }}" placeholder="you@example.com" required>
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="field-group">
                            <label class="form-label">Class</label>
                            <select name="class_room_id" class="form-control" required>
                                <option value="">-- Select Class --</option>
                                @foreach($classRooms as $room)
                                    <option value="{{ $room->id }}" {{ old('class_room_id') == $room->id ? 'selected' : '' }}>
                                        {{ $room->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('class_room_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="d-flex gap-3 mt-5 pt-4" style="border-top: 1px solid rgba(212,160,167,0.1);">
                            <button type="submit" class="btn-custom btn-primary-custom">
                                <i class="bi bi-check-lg"></i> Save Student
                            </button>
                            <a href="{{ route('students.index') }}" class="btn-custom btn-outline-custom">
                                Cancel
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>