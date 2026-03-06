<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-weight: bold;
        }
        .table th {
            background-color: #495057;
            color: white;
        }
        .btn-custom {
            margin: 2px;
        }
    </style>
</head>
<body>
    <div class="header text-center">
        <div class="container">
            <h1>Product Management Dashboard</h1>
            <p class="mb-0">Manage your products efficiently</p>
        </div>
    </div>
    <div class="container mt-5">
        <a href="{{ route('web.products.create') }}" class="btn btn-primary btn-lg mb-4"><i class="bi bi-plus-circle"></i> Add New Product</a>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">All Products</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ substr($product->description, 0, 50) }}</td>
                                <td>R{{ number_format($product->price, 2, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('web.products.show', $product) }}" class="btn btn-info btn-sm btn-custom"><i class="bi bi-eye"></i> View</a>
                                    <a href="{{ route('web.products.edit', $product) }}" class="btn btn-warning btn-sm btn-custom"><i class="bi bi-pencil"></i> Edit</a>
                                    <form action="{{ route('web.products.destroy', $product) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-custom" onclick="return confirm('Are you sure you want to delete this product?')"><i class="bi bi-trash"></i> Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($products->isEmpty())
                    <div class="text-center mt-4">
                        <p class="text-muted">No products found. <a href="{{ route('web.products.create') }}" class="btn btn-link"><i class="bi bi-plus"></i> Create one now</a>.</p>
                    </div>
                @endif
            </div>
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $products->links() }}
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
