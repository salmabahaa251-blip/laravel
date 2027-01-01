<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Category</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body class="container py-4">
    <form method="GET" action="/cat/update/{{ $id_c->id }}">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" value="{{ $id_c->name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <input type="text" name="descreption" value="{{ $id_c->descreption }}" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="/" class="btn btn-secondary">Back</a>
    </form>
</body>
</html>