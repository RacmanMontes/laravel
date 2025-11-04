<x-layout>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <h2 class="mb-4">Add Task</h2>

            <form action="{{ route('todos.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input name="title" class="form-control" placeholder="Task title" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Task details..." required></textarea>
                </div>

                <button class="btn btn-primary w-100">Save Task</button>
            </form>

            <a href="{{ route('todos.index') }}" class="btn btn-link mt-3">⬅ Back</a>

        </div>
    </div>
</div>

</x-layout>
