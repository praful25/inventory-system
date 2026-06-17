@extends('layouts.app')

@section('content')

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

@if(session('error'))

<div class="alert alert-danger">
    {{ session('error') }}
</div>

@endif
<div class="container">

    <h2 class="mb-4">Stock Management</h2>

    <div class="row">

        <!-- Stock In -->
        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header bg-success text-white">
                    Stock In
                </div>

                <div class="card-body">

                    <form action="{{ route('stock.in') }}"
                        method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Product
                            </label>

                            <select
                                name="product_id"
                                class="form-select">

                                @foreach($products as $product)

                                <option
                                    value="{{ $product->id }}">

                                    {{ $product->name }}
                                    (Qty: {{ $product->quantity }})

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Quantity
                            </label>

                            <input
                                type="number"
                                name="quantity"
                                class="form-control"
                                required>

                        </div>

                        <button
                            class="btn btn-success">

                            Stock In

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- Stock Out -->
        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header bg-danger text-white">
                    Stock Out
                </div>

                <div class="card-body">

                    <form action="{{ route('stock.out') }}"
                        method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Product
                            </label>

                            <select
                                name="product_id"
                                class="form-select">

                                @foreach($products as $product)

                                <option
                                    value="{{ $product->id }}">

                                    {{ $product->name }}
                                    (Qty: {{ $product->quantity }})

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Quantity
                            </label>

                            <input
                                type="number"
                                name="quantity"
                                class="form-control"
                                required>

                        </div>

                        <button
                            class="btn btn-danger">

                            Stock Out

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <hr>

    <h3>Stock History</h3>

    <table class="table table-bordered">

        <thead>

            <tr>

                <th>Product</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Date</th>

            </tr>

        </thead>

        <tbody>

            @foreach($movements as $movement)

            <tr>

                <td>
                    {{ $movement->product->name }}
                </td>

                <td>
                    {{ strtoupper($movement->type) }}
                </td>

                <td>
                    {{ $movement->quantity }}
                </td>

                <td>
                    {{ $movement->created_at }}
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>
</div>

@endsection