<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Dashboard</h2>
            <p class="opacity-75 mb-0">Welcome back, {{ Auth::user()->name }}</p>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75 small">Students</p>
                            <h2 class="mb-0 fw-bold">{{ \App\Models\Student::count() }}</h2>
                        </div>
                        <div class="fs-1"><i class="bi bi-people"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75 small">Classes</p>
                            <h2 class="mb-0 fw-bold">{{ \App\Models\ClassRoom::count() }}</h2>
                        </div>
                        <div class="fs-1"><i class="bi bi-door-open"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75 small">Today Present</p>
                            <h2 class="mb-0 fw-bold">{{ \App\Models\Attendance::where('date', today())->where('status', 'present')->count() }}</h2>
                        </div>
                        <div class="fs-1 text-success"><i class="bi bi-check-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75 small">Today Absent</p>
                            <h2 class="mb-0 fw-bold">{{ \App\Models\Attendance::where('date', today())->where('status', 'absent')->count() }}</h2>
                        </div>
                        <div class="fs-1 text-danger"><i class="bi bi-x-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Class အလိုက် ကျောင်းသားစာရင်း --}}
    @php
        $classRooms = \App\Models\ClassRoom::with('students')->get();
    @endphp

    @foreach($classRooms as $classRoom)
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong><i class="bi bi-door-open"></i> Class: {{ $classRoom->name }}</strong>
                <span class="badge bg-light text-dark">{{ $classRoom->students->count() }} Students</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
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
                                    <td><span class="badge bg-success">{{ $present }}</span></td>
                                    <td><span class="badge bg-danger">{{ $absent }}</span></td>
                                    <td><span class="badge bg-warning">{{ $late }}</span></td>
                                    <td>
                                        <div class="progress" style="height: 20px; background: rgba(255,255,255,0.15);">
                                            <div class="progress-bar bg-info" style="width: {{ $percent }}%">
                                                {{ $percent }}%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center opacity-75">
                                        ဒီ class မှာ ကျောင်းသား မရှိသေးပါ။
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach

    @if($classRooms->isEmpty())
        <div class="alert alert-info">
            Class မရှိသေးပါ။ <a href="{{ route('class-rooms.create') }}" class="text-white fw-bold">Class အရင်ဆောက်ပါ</a>။
        </div>
    @endif
</x-app-layout>