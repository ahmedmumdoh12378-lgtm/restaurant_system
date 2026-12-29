@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <h1 class="h4 mb-1">Dashboard</h1>
        <p class="text-muted mb-0">
            Welcome back, {{ auth()->user()->name }}.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Categories</h2>
                    <p class="display-6 fw-bold mb-2">{{ \App\Models\Category::count() }}</p>
                    <a href="{{ route('categories.index') }}" class="btn btn-primary btn-sm">
                        Manage Categories
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Meals</h2>
                    <p class="display-6 fw-bold mb-2">{{ \App\Models\Meal::count() }}</p>
                    <a href="{{ route('meals.index') }}" class="btn btn-primary btn-sm">
                        Manage Meals
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary" target="_blank">
            Open Public Menu
        </a>
    </div>
@endsection
