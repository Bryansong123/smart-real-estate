@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center bg-light">
    <div class="row shadow-lg rounded-4 overflow-hidden w-100" style="max-width: 900px;">
        
        {{-- Left image section --}}
        <div class="col-md-6 d-none d-md-block p-0">
            <img src="{{ asset('images/login-banner.jpg') }}" alt="Real Estate Login" class="img-fluid h-100 w-100 object-fit-cover">
        </div>

        {{-- Login form --}}
        <div class="col-md-6 bg-white p-5">
            <h3 class="mb-4 text-center text-primary">Welcome Back</h3>

            <!-- Session Status -->
            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}" required autofocus>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                           name="password" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Remember Me -->
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Remember Me</label>
                </div>

                <!-- Forgot Password -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route('password.request') }}" class="text-decoration-none">Forgot Password?</a>
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>

                <div class="text-center mt-3">
                    Don’t have an account? <a href="{{ route('register') }}" class="text-decoration-none">Register</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
