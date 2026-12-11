<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold text-white mb-0">Attendance Report</h2>
            <p class="text-white-50 mb-0">This month ({{ now()->format('F Y') }})</p>
        </div>
    </div>

    {{-- ========================================= --}}
    {{-- DESKTOP VIEW (Table) --}}
    {{-- ========================================= --}}
    <div class="card glass-card d-none d-md-block">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Total</th>
                            <th>Present</th>
                            <th>Absent</th>
                            <th>Late</th>
                            <th>Attendance %</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportData as $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $data['name'] }}</td>
                            <td>{{ $data['class'] }}</td>
                            <td>{{ $data['total'] }}</td>
                            <td><span class="badge bg-success">{{ $data['present'] }}</span></td>
                            <td><span class="badge bg-danger">{{ $data['absent'] }}</span></td>
                            <td><span class="badge bg-warning text-dark">{{ $data['late'] }}</span></td>
                            <td>
                                <div class="progress" style="height: 20px; background: rgba(255,255,255,0.15);">
                                    <div class="progress-bar bg-info" style="width: {{ $data['percentage'] }}%">
                                        {{ $data['percentage'] }}%
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center py-4 text-white-50">No data available.</td></tr>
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
            <div class="mb-3" style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2); border-radius: 15px; padding: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                
                {{-- Student & Class --}}
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="text-white fw-bold mb-1">{{ $data['name'] }}</h5>
                        <span class="text-white-50 small"><i class="bi bi-door-open me-1"></i> {{ $data['class'] }}</span>
                    </div>
                    <span class="badge rounded-pill" style="background: #7c5cff; font-size: 0.9rem;">
                        {{ $data['percentage'] }}%
                    </span>
                </div>

                {{-- Progress Bar --}}
                <div class="progress mb-3" style="height: 12px; background: rgba(255,255,255,0.15); border-radius: 10px;">
                    <div class="progress-bar bg-info" style="width: {{ $data['percentage'] }}%"></div>
                </div>

                {{-- Stats Grid --}}
                <div class="row g-2 text-center">
                    <div class="col-3">
                        <div class="p-2 rounded" style="background: rgba(255,255,255,0.05);">
                            <div class="text-white-50" style="font-size: 0.7rem;">Total</div>
                            <div class="text-white fw-bold">{{ $data['total'] }}</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 rounded" style="background: rgba(40,167,69,0.2);">
                            <div class="text-success" style="font-size: 0.7rem;">Present</div>
                            <div class="text-white fw-bold">{{ $data['present'] }}</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 rounded" style="background: rgba(220,53,69,0.2);">
                            <div class="text-danger" style="font-size: 0.7rem;">Absent</div>
                            <div class="text-white fw-bold">{{ $data['absent'] }}</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 rounded" style="background: rgba(255,193,7,0.2);">
                            <div class="text-warning" style="font-size: 0.7rem;">Late</div>
                            <div class="text-white fw-bold">{{ $data['late'] }}</div>
                        </div>
                    </div>
                </div>

            </div>
        @empty
            <div class="alert alert-info text-center">No data available.</div>
        @endforelse
    </div>
</x-app-layout>