<x-app-layout>
    <style>
        :root {
            --dark-green: #1b4332;
            --mid-green: #2d6a4f;
            --light-green: #40916c;
            --accent-green: #52b788;
            --camel: #c19a6b;
            --warm-chocolate: #7b3f00;
            --chocolate-red: #a0522d;
            --taupe: #8b7d6b;
            --pale-pink: #f8d7da;
            --pale-pink-soft: #fce4e4;
        }
        body {
            background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 50%, #40916c 100%) !important;
            background-attachment: fixed !important;
            min-height: 100vh;
        }
        .sas-main { color: #fff; }

        .dash-header h2 { color: #fff; font-weight: 700; }
        .dash-header p { color: rgba(255,255,255,0.75); }

        .glass-card {
            background: rgba(255,255,255,0.12) !important;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255,255,255,0.22) !important;
            border-radius: 20px !important;
            box-shadow: 0 8px 32px rgba(0,0,0,0.18);
            color: #fff;
        }
        .glass-card .card-body { color: #fff; }
        .glass-card .card-header {
            background: rgba(255,255,255,0.08) !important;
            border-bottom: 1px solid rgba(255,255,255,0.15) !important;
            color: #fff !important;
            border-radius: 20px 20px 0 0 !important;
        }

        /* Stat Cards */
        .stat-card {
            border-radius: 20px;
            padding: 22px;
            color: #fff;
            border: 1px solid rgba(255,255,255,0.25);
            backdrop-filter: blur(18px);
            box-shadow: 0 8px 28px rgba(0,0,0,0.2);
            transition: transform 0.25s ease;
            height: 100%;
        }
        .stat-card:hover { transform: translateY(-6px); }

        .stat-students { background: linear-gradient(135deg, #2d6a4f 0%, #40916c 100%); }
        .stat-classes  { background: linear-gradient(135deg, #7b3f00 0%, #a0522d 100%); }
        .stat-present  { background: linear-gradient(135deg, #c19a6b 0%, #a0522d 100%); color: #fff; }
        .stat-absent   { background: linear-gradient(135deg, #8b0000 0%, #b22222 100%); }
        .stat-late     { background: linear-gradient(135deg, #8b7d6b 0%, #a0522d 100%); }

        .stat-card .stat-label { font-size: 0.8rem; letter-spacing: 1px; text-transform: uppercase; opacity: 0.85; }
        .stat-card .stat-value { font-size: 2.2rem; font-weight: 700; line-height: 1; }
        .stat-card .stat-icon { font-size: 2rem; opacity: 0.85; }

        .badge-present { background: #2d6a4f !important; color: #fff; }
        .badge-absent  { background: #8b0000 !important; color: #fff; }
        .badge-late    { background: #a0522d !important; color: #fff; }

        .table { color: #fff; --bs-table-bg: transparent; }
        .table thead th {
            color: #fff; border-color: rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.08);
            font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .table tbody td { color: #fff; border-color: rgba(255,255,255,0.12); }
        .progress { background: rgba(255,255,255,0.15) !important; border-radius: 20px; }

        .alert-glass {
            background: rgba(82,183,136,0.2); border: 1px solid rgba(82,183,136,0.4);
            color: #d8f3dc; border-radius: 14px;
        }

        .logout-liquid {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; padding: 11px 16px; border-radius: 14px;
            border: 1px solid rgba(248, 215, 218, 0.5);
            background: rgba(248, 215, 218, 0.18);
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            color: #fce4e4; font-size: 0.9rem; font-weight: 500; letter-spacing: 0.3px;
            cursor: pointer; transition: all 0.3s ease;
            box-shadow: inset 0 1px 1px rgba(255,255,255,0.25), 0 4px 15px rgba(0,0,0,0.15);
            text-decoration: none;
        }
        .logout-liquid:hover {
            background: rgba(248, 215, 218, 0.32);
            border-color: rgba(248, 215, 218, 0.75);
            color: #fff; transform: translateY(-2px);
            box-shadow: inset 0 1px 2px rgba(255,255,255,0.35), 0 8px 22px rgba(0,0,0,0.25);
        }
        .logout-liquid i { font-size: 1rem; }

        /* Mobile Card for Students */
        .student-mobile-card {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 10px;
        }
        .student-mobile-card .student-name {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .student-mobile-card .student-badges {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .student-mobile-card .student-badges .badge {
            font-size: 0.7rem;
            padding: 5px 10px;
        }
        .student-mobile-card .percent-badge {
            background: #c19a6b;
            color: #2d1b0e;
            font-weight: 700;
            font-size: 0.9rem;
            padding: 4px 12px;
            border-radius: 20px;
        }

        /* ===== Responsive Design (Mobile) ===== */
        @media (max-width: 768px) {
            .stat-card { padding: 16px; }
            .stat-card .stat-value { font-size: 1.7rem; }
            .stat-card .stat-label { font-size: 0.7rem; letter-spacing: 0.5px; }
            .stat-card .stat-icon { font-size: 1.6rem; }

            .dash-header h2 { font-size: 1.5rem; }
            .dash-header p { font-size: 0.85rem; }
            
            /* Logout ကို ဖုန်းမှာ သေးသေးလေးပဲပြ */
            .logout-liquid { 
                width: auto; 
                padding: 8px 12px; 
                font-size: 0.8rem; 
                border-radius: 10px;
            }

            .glass-card .card-header { padding: 12px 16px; font-size: 0.9rem; }
            .glass-card .card-body { padding: 12px; }
        }

        @media (max-width: 576px) {
            .stat-card { padding: 14px; border-radius: 16px; }
            .stat-card .stat-value { font-size: 1.5rem; }
            .stat-card .stat-icon { font-size: 1.3rem; }
            .stat-card .stat-label { font-size: 0.65rem; }
        }
    </style>

    <!-- Header (Mobile Friendly) -->
    <div class="dash-header d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold mb-0"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h2>
            <p class="mb-0">Welcome back, {{ Auth::user()->name }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-liquid">
                <i class="bi bi-box-arrow-right"></i> <span class="d-none d-sm-inline">Logout</span>
            </button>
        </form>
    </div>

    {{-- ===== Summary Cards (Mobile: 2 per row, Desktop: 4 per row) ===== --}}
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card stat-students">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Students</div>
                        <div class="stat-value">{{ \App\Models\Student::where('user_id', auth()->id())->count() }}</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card stat-classes">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Classes</div>
                        <div class="stat-value">{{ \App\Models\ClassRoom::where('user_id', auth()->id())->count() }}</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-door-open-fill"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card stat-present">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Today Present</div>
                        <div class="stat-value">{{ \App\Models\Attendance::where('user_id', auth()->id())->where('date', today())->where('status', 'present')->count() }}</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card stat-absent">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Today Absent</div>
                        <div class="stat-value">{{ \App\Models\Attendance::where('user_id', auth()->id())->where('date', today())->where('status', 'absent')->count() }}</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-x-circle-fill"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Today Late --}}
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card stat-late">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Today Late</div>
                        <div class="stat-value">{{ \App\Models\Attendance::where('user_id', auth()->id())->where('date', today())->where('status', 'late')->count() }}</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-clock-fill"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Class list --}}
    @php
        $classRooms = \App\Models\ClassRoom::with('students')
            ->where('user_id', auth()->id())
            ->latest()->get();
    @endphp

    @foreach($classRooms as $classRoom)
        <div class="card glass-card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <strong><i class="bi bi-door-open me-2"></i>Class: {{ $classRoom->name }}</strong>
                <span class="badge rounded-pill" style="background: rgba(82,183,136,0.35); color:#d8f3dc;">
                    {{ $classRoom->students->count() }} Students
                </span>
            </div>
            <div class="card-body p-0 p-md-3">
                
                {{-- Desktop: Table (md အထက်မှာပဲပြ) --}}
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover mb-0">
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
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar" style="width: {{ $percent }}%; background: #c19a6b; color:#2d1b0e; font-weight:600;">
                                                {{ $percent }}%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center" style="color: rgba(255,255,255,0.6);">
                                        No students in this class yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile: Cards (md အောက်မှာပဲပြ) --}}
                <div class="d-md-none p-3">
                    @forelse($classRoom->students as $student)
                        @php
                            $total = $student->attendances->count();
                            $present = $student->attendances->where('status', 'present')->count();
                            $absent = $student->attendances->where('status', 'absent')->count();
                            $late = $student->attendances->where('status', 'late')->count();
                            $percent = $total > 0 ? round(($present / $total) * 100, 1) : 0;
                        @endphp
                        <div class="student-mobile-card">
                            <div class="student-name">
                                <span>{{ $loop->iteration }}. {{ $student->name }}</span>
                                <span class="percent-badge">{{ $percent }}%</span>
                            </div>
                            <div class="student-badges">
                                <span class="badge badge-present">Present: {{ $present }}</span>
                                <span class="badge badge-absent">Absent: {{ $absent }}</span>
                                <span class="badge badge-late">Late: {{ $late }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-center small mb-0" style="color: rgba(255,255,255,0.6);">
                            No students in this class yet.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>
    @endforeach

    @if($classRooms->isEmpty())
        <div class="alert alert-glass">
            No classes available. <a href="{{ route('class-rooms.create') }}" style="color:#fff; font-weight:700;">Create a class first</a>.
        </div>
    @endif
</x-app-layout>