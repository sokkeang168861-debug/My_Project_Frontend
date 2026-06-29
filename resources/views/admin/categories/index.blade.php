@extends('admin.layouts.app')

@section('content')

<h1>Categories</h1>

<a href="{{ route('categories.create') }}" class="btn btn-primary">
    Add Category
</a>

<table border="1" width="100%">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Action</th>
    </tr>

    @foreach($categories as $category)
    <tr>
        <td>{{ $category->id }}</td>
        <td>{{ $category->name }}</td>
        <td>{{ $category->description }}</td>
        <td>
            <a href="{{ route('categories.edit',$category) }}" class="btn btn-sm btn-primary">
                Edit
            </a>

            <form action="{{ route('categories.destroy',$category) }}"
                method="POST" style="display:inline;">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this category?')">
                    Delete
                </button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

@endsection
