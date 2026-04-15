@extends('layouts.app')

@section('content')
<section class="section-spacing">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Admin</span>
                <h1>Manage dishes</h1>
            </div>
            <a class="button-primary" href="{{ route('admin.dishes.create') }}">Add Dish</a>
        </div>

        <div class="panel table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dishes as $dish)
                        <tr>
                            <td>{{ $dish->name }}</td>
                            <td>{{ $dish->category }}</td>
                            <td>€{{ number_format($dish->price, 2) }}</td>
                            <td>{{ $dish->is_featured ? 'Yes' : 'No' }}</td>
                            <td class="action-row">
                                <a class="text-link" href="{{ route('admin.dishes.edit', $dish) }}">Edit</a>
                                <form action="{{ route('admin.dishes.destroy', $dish) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-button" onclick="return confirm('Delete this dish?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No dishes found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
