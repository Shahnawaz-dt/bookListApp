@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
<div class="hero">
    <h1>Welcome to My Laravel App</h1>
    <p class="lead">Built with Laravel & Bootstrap</p>
    <a href="{{ route('books.index') }}" class="btn btn-dark btn-lg mt-3">View Books</a>
</div>

<div class="container my-5">
    <h2 class="text-center mb-4">Our Features</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5 class="card-title text-success">Fast & Secure</h5>
                    <p class="card-text">Laravel makes your app lightning fast and safe.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body bg-primary text-center">
                    <h5 class="card-title text-info">Responsive Design</h5>
                    <p class="card-text">Bootstrap ensures your app looks perfect on all devices.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5 class="card-title text-info">Easy to Extend</h5>
                    <p class="card-text">Add new features quickly with Laravel’s modular structure.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
