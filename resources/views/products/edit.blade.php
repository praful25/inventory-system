@extends('layouts.app')

@section('content')

<div class="card shadow">
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <div class="card-header">
        <h3>Edit Product</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('products.update',$product->id) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')
            <select name="category_id" class="form-select mb-3">

                @foreach($categories as $category)

                <option
                    value="{{ $category->id }}"
                    {{ $product->category_id == $category->id ? 'selected' : '' }}>

                    {{ $category->name }}

                </option>

                @endforeach

            </select>

            <select name="status" class="form-select mb-3">

                <option value="active"
                    {{ $product->status == 'active' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="inactive"
                    {{ $product->status == 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>

            </select>

            <input type="text"
                name="name"
                value="{{ $product->name }}"
                class="form-control mb-3">

            <input type="text"
                name="sku"
                value="{{ $product->sku }}"
                class="form-control mb-3">

            <input type="number"
                step="0.01"
                min="0"
                name="price"
                value="{{ old('price', $product->price) }}"
                class="form-control">

            <input type="number"
                min="0"
                name="quantity"
                value="{{ old('quantity', $product->quantity) }}"
                class="form-control">

            <button class="btn btn-primary">
                Update Product
            </button>

        </form>

    </div>
</div>

@endsection