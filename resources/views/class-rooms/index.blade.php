<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h2 class="font-semibold text-xl text-white mb-0">Classes</h2>
            <a href="{{ route('class-rooms.create') }}" class="btn btn-primary">+ Add Class</a>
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

            {{-- ========================================= --}}
            {{-- DESKTOP VIEW (Table) - md အထက်မှာပဲပြ --}}
            {{-- ========================================= --}}
            <div class="card glass-card d-none d-md-block">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Students</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($classRooms as $classRoom)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $classRoom->name }}</td>
                                    <td>
                                        <span class="badge" style="background: #7c5cff;">{{ $classRoom->students->count() }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('class-rooms.edit', $classRoom) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('class-rooms.destroy', $classRoom) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center py-4">No classes yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="d-none d-md-block mt-3">
                {{ $classRooms->links() }}
            </div>

            {{-- ========================================= --}}
            {{-- MOBILE VIEW (Cards) - md အောက်မှာပဲပြ --}}
            {{-- ========================================= --}}
            <div class="d-md-none">
                @forelse($classRooms as $classRoom)
                    <div class="mb-3" style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2); border-radius: 15px; padding: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                        
                        {{-- Name & Student Count --}}
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-white fw-bold mb-0">{{ $classRoom->name }}</h5>
                            <span class="badge rounded-pill" style="background: #7c5cff; font-size: 0.85rem;">
                                <i class="bi bi-people-fill me-1"></i> {{ $classRoom->students->count() }}
                            </span>
                        </div>

                        {{-- Actions --}}
                        <div class="d-flex gap-2">
                            <a href="{{ route('class-rooms.edit', $classRoom) }}" class="btn btn-sm btn-warning flex-fill">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </a>
                            <form action="{{ route('class-rooms.destroy', $classRoom) }}" method="POST" class="flex-fill" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger w-100">
                                    <i class="bi bi-trash me-1"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-info text-center">No classes yet.</div>
                @endforelse

                {{-- Mobile Pagination --}}
                <div class="mt-3 d-flex justify-content-center">
                    {{ $classRooms->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>