
@extends('layouts.admin')

@section('content')

<div class="container">

    <h2 class="mb-4">Manage Restaurant Meals</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Add Meal Form --}}
    <div class="card mb-4">

        <div class="card-header">
            Add New Meal
        </div>

        <div class="card-body">

            <form action="{{ route('meals.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Meal Name</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Enter meal name"
                    >

                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>

                    <select name="category_id" class="form-select">

                        <option value="">Select Category</option>

                        @foreach($categories as $category)

                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>

                        @endforeach

                    </select>

                    @error('category_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>

                    <input
                        type="number"
                        name="price"
                        step="0.01"
                        min="0"
                        class="form-control"
                        value="{{ old('price') }}"
                        placeholder="Enter meal price"
                    >

                    @error('price')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Add Meal
                </button>

            </form>

        </div>
    </div>

    {{-- Meals Table --}}
    <div class="card">

        <div class="card-header">
            All Meals
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Meal Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($meals as $meal)

                        <tr>
                            <td>{{ $meal->id }}</td>

                            <td>{{ $meal->name }}</td>

                            <td>{{ $meal->category->name }}</td>

                            <td>{{ number_format($meal->price, 2) }}</td>

                            <td>

                                <form
                                    action="{{ route('meals.destroy', $meal->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this meal?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">
                                        Delete
                                    </button>

                                </form>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center">
                                No meals found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection
    