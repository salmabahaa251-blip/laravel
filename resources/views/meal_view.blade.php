<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meals</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container py-4">
        <form method="GET" action="/meal/stor">
            <div class="d-flex align-items-center gap-2 my-4">
                <label for="catSelect" class="form-label mb-0">Category</label>
                <select name="category_id" id="catSelect" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>

                <label for="nameInput" class="form-label mb-0">Name</label>
                <input type="text" name="name" class="form-control" id="nameInput" required>

                <label for="priceInput" class="form-label mb-0">Price</label>
                <input type="number" step="0.01" name="price" class="form-control" id="priceInput" required>

                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>

        <div class="border rounded-3 overflow-auto">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Category</th>
                        <th scope="col">Name</th>
                        <th scope="col">Price</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($meals as $m)
                    <tr>
                        <th scope="row">{{ $m->id }}</th>
                        <td>{{ $m->category->name ?? $m->category_id }}</td>
                        <td>{{ $m->name }}</td>
                        <td>{{ $m->price }}</td>
                        <td class="d-flex gap-2">
                            <a href="/meal/edeit/{{ $m->id }}" class="btn btn-primary btn-sm">
                                Update
                            </a>
                            <a href="/meal/destroy/{{ $m->id }}" class="btn btn-danger btn-sm">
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