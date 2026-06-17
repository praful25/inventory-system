@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">
        Edit Category
    </div>

    <div class="card-body">

        @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

        @endif

        <form
            action="{{ route('categories.update', $category->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <input
                type="text"
                name="name"
                value="{{ old('name', $category->name) }}"
                class="form-control mb-3">

            <button
                class="btn btn-primary">

                Update

            </button>

        </form>

    </div>

</div>

@endsection