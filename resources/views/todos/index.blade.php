<x-layout>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Todo List</h2>
        <a href="{{ route('todos.create') }}" class="btn btn-primary">Add New Task</a>
    </div>

    @if($todos->count())
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>Status</th>
                <th>Task</th>
                <th>Description</th>
                <th width="160">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($todos as $todo)
            <tr>
                <td class="text-center">
                    {{ $todo->is_done ? '✅' : '⬜' }}
                </td>
                <td><strong>{{ $todo->title }}</strong></td>
                <td>{{ $todo->description }}</td>
                <td>
                    <a href="{{ route('todos.edit', $todo) }}" class="btn btn-sm btn-warning">✏ Edit</a>

                    <form action="{{ route('todos.destroy', $todo) }}" 
                          method="POST" 
                          style="display:inline;">
                        @csrf 
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">🗑 Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <div class="alert alert-info">No tasks yet. Add one!</div>
    @endif

    <form method="POST" action="/logout" class="mt-3">
        @csrf
        <button class="btn btn-secondary w-100">Logout</button>
    </form>
</div>

</x-layout>
