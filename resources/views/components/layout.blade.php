<!DOCTYPE html>
<html lang="en">
<head>
  <title>Todo App</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
  <div class="container-fluid">

    <a class="navbar-brand" href="{{ route('todos.index') }}">Todo App</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
      
      <form action="/logout" method="POST" class="d-flex">
        @csrf
        <button class="btn btn-outline-light btn-sm ms-auto">Logout</button>
      </form>
   
    
  </div>
</nav>

<main class="container mt-4">
  {{ $slot }}
</main>

</body>
</html>
