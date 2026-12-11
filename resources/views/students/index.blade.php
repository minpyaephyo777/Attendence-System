<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h2 class="font-semibold text-xl text-white mb-0">Students</h2>
            <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add Student</a>
        </div>
    </x-slot>

    <div class="py-4 py-md-5">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Search Box --}}
            <div class="mb-4">
                <input type="text" id="searchInput" class="form-control form-control-lg" 
                       placeholder="Search by Student ID, Name, or Email..." style="border-radius: 12px;">
            </div>

            {{-- ========================================= --}}
            {{-- DESKTOP VIEW (Table) - md အထက်မှာပဲပြ --}}
            {{-- ========================================= --}}
            <div class="card glass-card d-none d-md-block">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Class</th>
                                    <th>Last Attendance</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="studentsTableBody">
                                @forelse($students as $student)
                                <tr>
                                    <td><strong>{{ $student->student_code ?? 'N/A' }}</strong></td>
                                    <td>{{ $student->name }}</td>
                                    <td>{{ $student->email }}</td>
                                    <td>{{ $student->classRoom->name ?? '-' }}</td>
                                    <td>
                                        @php
                                            $lastAttendance = $student->attendances->sortByDesc('created_at')->first();
                                        @endphp
                                        @if($lastAttendance)
                                            <span class="badge bg-info">{{ $lastAttendance->created_at->format('Y-m-d H:i') }}</span>
                                            <br>
                                            <small class="text-white-50">{{ ucfirst($lastAttendance->status) }}</small>
                                        @else
                                            <span class="text-white-50">No attendance yet</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="text-center py-4">No students yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="d-none d-md-block mt-3">
                {{ $students->links() }}
            </div>

            {{-- ========================================= --}}
            {{-- MOBILE VIEW (Cards) - md အောက်မှာပဲပြ --}}
            {{-- ========================================= --}}
            <div class="d-md-none" id="mobileStudentsList">
                @forelse($students as $student)
                    <div class="mobile-student-card mb-3" style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2); border-radius: 15px; padding: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                        
                        {{-- Name & ID --}}
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="text-white fw-bold mb-1" style="font-size: 1.1rem;">{{ $student->name }}</h5>
                                <span class="badge" style="background: #7c5cff;">{{ $student->student_code ?? 'N/A' }}</span>
                            </div>
                            {{-- Action Buttons --}}
                            <div class="d-flex gap-1">
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning py-1 px-2" style="font-size: 0.75rem;">Edit</a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Delete?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger py-1 px-2" style="font-size: 0.75rem;">Del</button>
                                </form>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="text-white-50 mb-2" style="font-size: 0.85rem; word-break: break-all;">
                            <i class="bi bi-envelope me-1"></i> {{ $student->email }}
                        </div>

                        {{-- Class --}}
                        <div class="text-white mb-3" style="font-size: 0.85rem;">
                            <i class="bi bi-door-open me-1"></i> Class: <strong>{{ $student->classRoom->name ?? '-' }}</strong>
                        </div>

                        {{-- Last Attendance --}}
                        <div class="pt-2 border-top border-secondary">
                            <small class="text-white-50 d-block mb-1">Last Attendance:</small>
                            @php
                                $lastAttendance = $student->attendances->sortByDesc('created_at')->first();
                            @endphp
                            @if($lastAttendance)
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-white" style="font-size: 0.8rem;">
                                        <i class="bi bi-clock-history me-1"></i> {{ $lastAttendance->created_at->format('M d, Y h:i A') }}
                                    </span>
                                    @if($lastAttendance->status == 'present')
                                        <span class="badge bg-success">Present</span>
                                    @elseif($lastAttendance->status == 'late')
                                        <span class="badge bg-warning text-dark">Late</span>
                                    @else
                                        <span class="badge bg-danger">Absent</span>
                                    @endif
                                </div>
                            @else
                                <span class="text-white-50" style="font-size: 0.8rem;">No attendance recorded yet</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="alert alert-info text-center">No students found.</div>
                @endforelse

                {{-- Mobile Pagination --}}
                <div class="mt-3 d-flex justify-content-center">
                    {{ $students->links() }}
                </div>
            </div>

        </div>
    </div>

    {{-- AJAX Live Search Script --}}
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function () {
            const query = this.value.toLowerCase().trim();
            
            // Desktop Table Search
            const rows = document.querySelectorAll('#studentsTableBody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });

            // Mobile Cards Search
            const cards = document.querySelectorAll('#mobileStudentsList .mobile-student-card');
            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                card.style.display = text.includes(query) ? '' : 'none';
            });
        });
    </script>
</x-app-layout>