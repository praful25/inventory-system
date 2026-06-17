@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}

    <button
        type="button"
        class="btn-close"
        data-bs-dismiss="alert">
    </button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach($errors->all() as $error)

        <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>
@endif

<div class="d-flex justify-content-between mb-3">

    <h2>Categories</h2>

    <a href="{{ route('categories.create') }}"
        class="btn btn-primary">

        Add Category

    </a>

</div>

<table class="table table-bordered">

    <thead>

        <tr>

            <th>ID</th>
            <th>Name</th>
            <th>Actions</th>

        </tr>

    </thead>

    <tbody>

        @forelse($categories as $category)

        <tr>

            <td>{{ $category->id }}</td>

            <td>{{ $category->name }}</td>

            <td>

                <a href="{{ route('categories.edit', $category->id) }}"
                    class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form
                    action="{{ route('categories.destroy', $category->id) }}"
                    method="POST"
                    class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete category?')">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="3" class="text-center">

                No Categories Found

            </td>

        </tr>

        @endforelse

    </tbody>

</table>

{{ $categories->links() }}

@endsection