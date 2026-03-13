<!DOCTYPE html>
<html>
<head>
<title>Character Dictionary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h1 class="mb-4">Character Dictionary</h1>

<div class="d-flex justify-content-between mb-3">
<h3>Characters</h3>
<a href="/characters/create" class="btn btn-primary">Create Character</a>
</div>

@foreach($characters as $char)

<div class="card mb-3 shadow-sm">
<div class="card-body d-flex justify-content-between align-items-center">

<div>
<h5 class="card-title">{{ $char->name }}</h5>
<p class="mb-1 text-muted">{{ $char->power }}</p>
<p class="mb-0 text-secondary">{{ $char->universe }}</p>
</div>

<div>
<a href="/characters/edit/{{ $char->id }}" class="btn btn-warning btn-sm">Edit</a>
<a href="/characters/delete/{{ $char->id }}" class="btn btn-danger btn-sm">Delete</a>
</div>

</div>
</div>

@endforeach

</div>

</body>
</html>