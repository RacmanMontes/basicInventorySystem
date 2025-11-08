@extends('components.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Products</h3>
    <a href="{{ route('products.create') }}" class="btn btn-primary">➕ Add Product</a>
</div>

@if ($products->where('is_low', true)->count() > 0)
    <div class="alert alert-warning text-dark fw-bold">
        ⚠️ Some products are running low on stock!
    </div>
@endif

<table class="table table-bordered table-hover text-center align-middle bg-light text-dark">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Quantity</th>
            <th>Price (₱)</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($products as $product)
        <tr class="{{ $product->is_low ? 'table-danger' : '' }}">
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->quantity }}</td>
            <td>{{ number_format($product->price, 2) }}</td>
            <td>
                @if ($product->is_low)
                    <span class="badge bg-danger">Low Stock</span>
                @else
                    <span class="badge bg-success">In Stock</span>
                @endif
            </td>
            <td>
                <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-info text-white">👁️ View</a>
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">✏️ Edit</a>

                {{-- ➕ Add Stock --}}
                <form action="{{ route('products.add', $product->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-primary"
                        onclick="return confirm('Add 1 unit to {{ $product->name }}?')">
                        ➕ Add
                    </button>
                </form>

                {{-- 📦 Dispense --}}
                <form action="{{ route('products.dispense', $product->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-success"
                        onclick="return confirm('Dispense 1 unit of {{ $product->name }}?')">
                        📦 Dispense
                    </button>
                </form>

                {{-- 🗑️ Delete --}}
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Delete this product?')" class="btn btn-sm btn-danger">🗑️ Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6">No products found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
