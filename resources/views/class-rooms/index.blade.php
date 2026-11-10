<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800">Classes</h2>
            <a href="{{ route('class-rooms.create') }}" class="btn btn-primary">+ Add Class</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr><th>#</th><th>Name</th><th>Students</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            @forelse($classRooms as $classRoom)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $classRoom->name }}</td>
                                <td>{{ $classRoom->students->count() }}</td>
                                <td>
                                    <a href="{{ route('class-rooms.edit', $classRoom) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('class-rooms.destroy', $classRoom) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center">No classes yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $classRooms->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>