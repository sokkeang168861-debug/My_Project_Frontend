@extends('admin.layouts.app')

@section('content')

<h1>Categories</h1>

<a href="{{ route('categories.create') }}">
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
            <a href="{{ route('categories.edit',$category) }}">
                Edit
            </a>

            <form action="{{ route('categories.destroy',$category) }}"
                method="POST">

                @csrf
                @method('DELETE')

                <button type="submit">
                    Delete
                </button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

@endsection