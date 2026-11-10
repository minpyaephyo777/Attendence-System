<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Attendance Report</h2>
            <p class="opacity-75 mb-0">This month ({{ now()->format('F Y') }})</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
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
                            <td><span class="badge bg-warning">{{ $data['late'] }}</span></td>
                            <td>
                                <div class="progress" style="height: 20px; background: rgba(255,255,255,0.15);">
                                    <div class="progress-bar bg-info" style="width: {{ $data['percentage'] }}%">
                                        {{ $data['percentage'] }}%
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center opacity-75">No data available.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>