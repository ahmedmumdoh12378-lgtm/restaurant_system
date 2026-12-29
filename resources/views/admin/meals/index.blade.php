@extends('layouts.admin')

@section('title', 'Meals')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Meals</h1>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Manage Categories</a>
    </div>

    <div class="row g-4">
        {{-- Form: add new meal --}}
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header fw-semibold">Add New Meal</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('meals.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category</label>
                            <select id="category_id" name="category_id"
                                    class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Select category --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        @selected(old('category_id') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if ($categories->isEmpty())
                                <div class="form-text text-danger">
                                    Add a category first, then come back here.
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Meal Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="e.g. Margherita Pizza" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">Price (EGP)</label>
                            <input type="number" step="0.01" min="0" id="price" name="price"
                                   value="{{ old('price') }}"
                                   class="form-control @error('price') is-invalid @enderror"
                                   placeholder="e.g. 120.00" required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Save Meal</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Table: all meals with their categories --}}
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header fw-semibold">All Meals</div>
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Meal</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($meals as $meal)
                                <tr>
                                    <td>{{ $meal->id }}</td>
                                    <td>{{ $meal->name }}</td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $meal->category->name }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($meal->price, 2) }} EGP</td>
                                    <td class="text-end">
                                        <form method="POST"
                                              action="{{ route('meals.destroy', $meal) }}"
                                              onsubmit="return confirm('Delete this meal?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">No meals yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
