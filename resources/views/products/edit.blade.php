<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Product</h3>
                    </div>
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('products.update', $product->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="name" class="form-label">Product Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                    name="name" value="{{ old('name', $product->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Product Description</label>
                                <input type="text" class="form-control @error('description') is-invalid @enderror"
                                    id="description" name="description" value="{{ old('description', $product->description) }}" required>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label">Product Price</label>
                                <input type="number" class="form-control @error('price') is-invalid @enderror"
                                    id="price" name="price" value="{{ old('price', $product->price) }}" step="0.01" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="stock" class="form-label">Product Stock</label>
                                <input type="number" class="form-control @error('stock') is-invalid @enderror"
                                    id="stock" name="stock" value="{{ old('stock', $product->stock) }}" step="1" required>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <select class="form-select @error('category') is-invalid @enderror" id="category"
                                    name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="Electronics" {{ old('category') == 'Electronics' ? 'selected' : '' }}>
                                        Electronics</option>
                                    <option value="Clothing" {{ old('category') == 'Clothing' ? 'selected' : '' }}>
                                        Clothing</option>
                                    <option value="Books" {{ old('category') == 'Books' ? 'selected' : '' }}>Books
                                    </option>
                                    <option value="Home" {{ old('category') == 'Home' ? 'selected' : '' }}>Home</option>
                                    <option value="Toys" {{ old('category') == 'Toys' ? 'selected' : '' }}>Toys</option>
                                    <option value="Gadgets" {{ old('category') == 'Gadgets' ? 'selected' : '' }}>Gadgets
                                    </option>
                                    <option value="Accessories" {{ old('category') == 'Accessories' ? 'selected' : '' }}>
                                        Accessories</option>
                                    <option value="Outdoors" {{ old('category') == 'Outdoors' ? 'selected' : '' }}>
                                        Outdoors</option>
                                    <option value="Fitness" {{ old('category') == 'Fitness' ? 'selected' : '' }}>Fitness
                                    </option>
                                    <option value="Beauty" {{ old('category') == 'Beauty' ? 'selected' : '' }}>Beauty
                                    </option>
                                    <option value="Health" {{ old('category') == 'Health' ? 'selected' : '' }}>Health
                                    </option>
                                    <option value="Automotive" {{ old('category') == 'Automotive' ? 'selected' : '' }}>
                                        Automotive</option>
                                    <option value="Music" {{ old('category') == 'Music' ? 'selected' : '' }}>Music
                                    </option>
                                    <option value="Office" {{ old('category') == 'Office' ? 'selected' : '' }}>Office
                                    </option>
                                    <option value="Pet Supplies" {{ old('category') == 'Pet Supplies' ? 'selected' : '' }}>Pet Supplies</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update Product</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
