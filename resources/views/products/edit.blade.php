
@extends('layouts.app')

@section('title', 'Edit Product - StockMate')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Edit Product</h2>
        <p class="text-muted mb-0">Update product information</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
        Back to Products
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Category</label>
                    <select name="category_id" class="form-select" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Supplier</label>
                    <select name="supplier_id" class="form-select">
                        <option value="">No Supplier</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}"
                                {{ $product->supplier_id == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Product Name</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ $product->name }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">SKU</label>
                    <input type="text" name="sku" class="form-control"
                        value="{{ $product->sku }}" required>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ $product->description }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Purchase Price</label>
                    <input type="number" name="purchase_price" class="form-control"
                        value="{{ $product->purchase_price }}" min="0" step="0.01" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Selling Price</label>
                    <input type="number" name="selling_price" class="form-control"
                        value="{{ $product->selling_price }}" min="0" step="0.01" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Stock</label>
                    <input type="number" name="stock" class="form-control"
                        value="{{ $product->stock }}" min="0" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Minimum Stock</label>
                    <input type="number" name="minimum_stock" class="form-control"
                        value="{{ $product->minimum_stock }}" min="0" required>
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">
                    Update Product
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-light border">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
