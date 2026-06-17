@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Products</h2>

    <a href="{{ route('products.create') }}"
        class="btn btn-primary">
        Add Product
    </a>
</div>
@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<div class="card mb-3">

    <div class="card-body">

        <form method="GET"
            action="{{ route('products.index') }}">

            <div class="row">

                <div class="col-md-8">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by Product Name or SKU"
                        value="{{ request('search') }}">

                </div>

                <div class="col-md-4">

                    <button
                        class="btn btn-primary">

                        Search

                    </button>

                    <a href="{{ route('products.index') }}"
                        class="btn btn-secondary">

                        Reset

                    </a>

                </div>

            </div>

        </form>

    </div>

</div>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>SKU</th>
            <th>Category</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

        @forelse($products as $product)

        <tr>

            <td>{{ $product->id }}</td>

            <td>
                @if($product->image)
                <img
                    src="{{ asset('storage/'.$product->image) }}"
                    width="60">
                @endif
            </td>

            <td>{{ $product->name }}</td>
            <td>{{ $product->sku }}</td>
            <td>{{ $product->category->name }}</td>
            <td>₹{{ $product->price }}</td>
            <td>{{ $product->quantity }}</td>

            <td>
                <span class="badge bg-success">
                    {{ $product->status }}
                </span>
            </td>

            <td>

                <a href="{{ route('products.edit',$product->id) }}"
                    class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form
                    action="{{ route('products.destroy', $product->id) }}"
                    method="POST"
                    class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete this product?')">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>
            <td colspan="9">
                No Products Found
            </td>
        </tr>
        @endforelse

    </tbody>

</table>

<div class="mt-3">
    {{ $products->links() }}
</div>

@endsection