<x-layout>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <h2 class="mb-4">Edit Task</h2>

            <form action="{{ route('todos.update', $todo) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input name="title" value="{{ $todo->title }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" required>{{ $todo->description }}</textarea>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" name="is_done" {{ $todo->is_done ? 'checked' : '' }}>
                    <label class="form-check-label">Done</label>
                </div>

                <button class="btn btn-success w-100">Update Task</button>
            </form>

            <a href="{{ route('todos.index') }}" class="btn btn-link mt-3">⬅ Back</a>

        </div>
    </div>
</div>

</x-layout>
