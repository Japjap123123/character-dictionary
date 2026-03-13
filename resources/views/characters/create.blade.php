<!DOCTYPE html>
<html>
<head>
<title>Create Character</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h1>Character Dictionary</h1>

<div class="card mt-4 shadow-sm">
<div class="card-body">

<h3 class="mb-4">Create Character</h3>

<form action="/characters/store" method="POST">
@csrf

<div class="mb-3">
<label class="form-label">Name</label>
<input type="text" name="name" class="form-control">
</div>

<div class="mb-3">
<label class="form-label">Power</label>
<input type="text" name="power" class="form-control">
</div>

<div class="mb-3">
<label class="form-label">Universe</label>
<input type="text" name="universe" class="form-control">
</div>

<button class="btn btn-success">Add Character</button>
<a href="/characters" class="btn btn-outline-danger">Cancel</a>

</form>

</div>
</div>

</div>

</body>
</html>