@extends('components.layout')

@section('content')
<div class="card bg-light text-dark mx-auto" style="max-width: 600px;">
    <div class="card-header bg-dark text-light">
        <h4 class="mb-0">Product Details</h4>
    </div>
    <div class="card-body">
        <p><strong>ID:</strong> {{ $product->id }}</p>
        <p><strong>Name:</strong> {{ $product->name }}</p>
        <p><strong>Quantity:</strong> {{ $product->quantity }}</p>
        <p><strong>Price:</strong> ₱{{ number_format($product->price, 2) }}</p>

        @if ($product->quantity < 5)
            <p><strong>Status:</strong> <span class="badge bg-danger">Low Stock</span></p>
        @else
            <p><strong>Status:</strong> <span class="badge bg-success">In Stock</span></p>
        @endif

        <div class="mt-3 d-flex justify-content-between">
            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">✏️ Edit</a>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">⬅️ Back</a>
            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">🗑️ Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
