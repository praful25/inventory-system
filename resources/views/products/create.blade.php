@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header">
        <h3>Add Product</h3>
    </div>

    <div class="card-body">

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('products.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label>Name</label>
                <input type="text"
                    name="name"
                    class="form-control" value="{{ old('name') }}">
            </div>

            <div class="mb-3">
                <label>SKU</label>
                <input type="text"
                    name="sku"
                    class="form-control" value="{{ old('sku') }}">
            </div>

            <div class="mb-3">
                <label>Price</label>
                <input type="number"
                    step="0.01"
                    min="0"
                    name="price"
                    class="form-control"
                    value="{{ old('price') }}">
            </div>

            <div class="mb-3">
                <label>Quantity</label>
                <input type="number"
                    min="0"
                    name="quantity"
                    class="form-control"
                    value="{{ old('quantity') }}">
            </div>

            <div class="mb-3">
                <label>Category</label>

                <select
                    name="category_id"
                    class="form-select mb-3">

                    <option value="">
                        Select Category
                    </option>

                    @foreach($categories as $category)

                    <option
                        value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>

                        {{ $category->name }}

                    </option>

                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label>Product Image</label>

                <input type="file"
                    name="image"
                    class="form-control">
            </div>

            <div class="mb-3">
                <label>Status</label>

                <select name="status"
                    class="form-select">

                    <option value="active">
                        Active
                    </option>

                    <option value="inactive">
                        Inactive
                    </option>

                </select>
            </div>

            <button class="btn btn-primary">
                Save Product
            </button>

            <a href="{{ route('products.index') }}"
                class="btn btn-secondary">
                Back
            </a>

        </form>

    </div>

</div>

@endsection