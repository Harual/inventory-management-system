
@extends('layouts.app')

@section('title', 'Dashboard - StockMate')

@section('content')

    <h2 class="fw-bold mb-1">Dashboard</h2>
    <p class="text-muted mb-4">Welcome to StockMate Inventory Management System</p>

    <div class="row g-3 mb-4">

        <div class="col-md">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Products</p>
                    <h3 class="fw-bold">{{ $totalProducts }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Categories</p>
                    <h3 class="fw-bold">{{ $totalCategories }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Suppliers</p>
                    <h3 class="fw-bold">{{ $totalSuppliers }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Stock</p>
                    <h3 class="fw-bold">{{ $totalStock }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Low Stock</p>
                    <h3 class="fw-bold text-danger">{{ $lowStock }}</h3>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Recent Stock Transactions</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Product</th>
                            <th>Type</th>
                            <th>Quantity</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($recentTransactions as $transaction)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $transaction->product->name }}</td>
                                <td>
                                    @if ($transaction->type == 'in')
                                        <span class="badge bg-success">STOCK IN</span>
                                    @else
                                        <span class="badge bg-danger">STOCK OUT</span>
                                    @endif
                                </td>
                                <td>{{ $transaction->quantity }}</td>
                                <td>{{ $transaction->date }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No recent transactions.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

@endsection
