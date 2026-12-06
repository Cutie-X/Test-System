@extends('authentication.layout')

@section('title', 'Sign in')
@section('heading', 'Welcome back')
@section('subtitle', 'Sign in to continue to your account.')

@section('content')
    <form action="{{ route('process_login') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input
                id="email"
                class="form-control @error('email') is-invalid @enderror"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="you@example.com"
                autocomplete="email"
                autofocus
                required
            >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
                <input
                    id="password"
                    class="form-control @error('password') is-invalid @enderror"
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
                <button
                    class="btn btn-outline-secondary auth-password-toggle"
                    type="button"
                    data-password-toggle
                    data-password-target="password"
                    aria-label="Show password"
                    aria-pressed="false"
                >Show</button>
            </div>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" id="remember" name="remember" value="1" class="form-check-input" @checked(old('remember'))>
            <label for="remember" class="form-check-label">Remember me</label>
        </div>

        <button class="btn btn-primary w-100" type="submit">Sign in</button>
    </form>
@endsection

@section('footer')
    <p class="mb-0">New to the portal? <a href="{{ route('register') }}">Create an account</a></p>
@endsection
