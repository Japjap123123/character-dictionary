<!DOCTYPE html>
<html>
<head>
<title>Edit Character</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h1>Character Dictionary</h1>

<div class="card mt-4 shadow-sm">
<div class="card-body">

<h3 class="mb-4">Edit Character</h3>

<form action="/characters/update/{{ $character->id }}" method="POST">
@csrf

<div class="mb-3">
<label class="form-label">Name</label>
<input type="text" name="name" class="form-control" value="{{ $character->name }}">
</div>

<div class="mb-3">
<label class="form-label">Power</label>
<input type="text" name="power" class="form-control" value="{{ $character->power }}">
</div>

<div class="mb-3">
<label class="form-label">Universe</label>
<input type="text" name="universe" class="form-control" value="{{ $character->universe }}">
</div>

<button class="btn btn-primary">Update</button>
<a href="/characters" class="btn btn-outline-danger">Cancel</a>

</form>

</div>
</div>

</div>

</body>
</html>