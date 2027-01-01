<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container py-4">
        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="GET" action="/cat/stor">
            <div class="d-flex align-items-center gap-2 my-4">
                <label for="nameInput" class="form-label mb-0">Name</label>
                <input type="text" name="name" class="form-control" id="nameInput" required>

                <label for="descInput" class="form-label mb-0">Description</label>
                <input type="text" name="descreption" class="form-control" id="descInput">

                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>

        <div class="border rounded-3 overflow-auto">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Description</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cat as $c)
                    <tr>
                        <th scope="row">{{ $c->id }}</th>
                        <td>{{ $c->name }}</td>
                        <td>{{ $c->descreption }}</td>
                        <td class="d-flex gap-2">
                            <a href="/cat/edeit/{{ $c->id }}" class="btn btn-primary btn-sm">
                                Update
                            </a>

                            <a href="/cat/destroy/{{ $c->id }}" class="btn btn-danger btn-sm">
                                Delete
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>