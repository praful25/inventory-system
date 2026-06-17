@extends('layouts.app')

@section('content')

@if($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach

    </ul>

</div>

@endif
<div class="card">

    <div class="card-header">
        Add Category
    </div>

    <div class="card-body">

        <form
            action="{{ route('categories.store') }}"
            method="POST">

            @csrf

            <input
                type="text"
                name="name"
                class="form-control mb-3"
                placeholder="Category Name"
                value="{{ old('name') }}">
            <button
                class="btn btn-primary">

                Save

            </button>

        </form>

    </div>

</div>

@endsection