
@extends('layouts.app')

@section('title', 'Edit Supplier - StockMate')

@section('content')

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Supplier</h2>
        <p class="text-muted mb-0">Update supplier information</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Supplier Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $supplier->name) }}"
                           required>

                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Phone Number</label>
                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone', $supplier->phone) }}">

                    @error('phone')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $supplier->email) }}">

                    @error('email')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Address</label>
                    <textarea name="address"
                              class="form-control"
                              rows="4">{{ old('address', $supplier->address) }}</textarea>

                    @error('address')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Supplier
                </button>

                <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

@endsection
