<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 500px;
            width: 100%;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }
        label {
            font-weight: bold;
            color: #555;
        }
        input, textarea {
            border-radius: 10px;
            border: 1px solid #ddd;
            padding: 10px;
            width: 100%;
            margin-top: 5px;
            margin-bottom: 15px;
        }
        button {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            color: white;
            font-weight: bold;
            width: 100%;
            cursor: pointer;
        }
        button:hover {
            background: linear-gradient(45deg, #5a6fd8, #6a4190);
        }
        .btn-secondary {
            border-radius: 25px;
            padding: 10px 30px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Edit Product</h1>
        <form action="{{ route('web.products.update', $product) }}" method="POST" class="mt-4">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label fw-bold">Name</label>
                <input type="text" class="form-control form-control-lg" id="name" name="name" value="{{ $product->name }}" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label fw-bold">Description</label>
                <textarea class="form-control form-control-lg" id="description" name="description" rows="3" required oninput="updateCharCount()">{{ $product->description }}</textarea>
                <small class="text-muted float-end"><span id="wordCount">{{ strlen($product->description) }}</span></small>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label fw-bold">Price</label>
                <div class="input-group">
                    <span class="input-group-text">R</span>
                    <input type="number" step="0.01" min="0" class="form-control form-control-lg" id="price" name="price" value="{{ $product->price }}" required>
                </div>
            </div>
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="{{ route('web.products.index') }}" class="btn btn-secondary me-md-2">Back</a>
                <button type="submit" class="btn btn-primary">Update Product</button>
            </div>
        </form>
    </div>
    <script>
        function formatPrice(input) {
            let value = input.value.replace(/[^\d]/g, '');
            if (value) {
                input.value = 'R' + parseFloat(value) + ',00';
            } else {
                input.value = 'R0,00';
            }
        }
        function updateCharCount() {
            const text = document.getElementById('description').value;
            document.getElementById('wordCount').textContent = text.length;
        }
    </script>
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
