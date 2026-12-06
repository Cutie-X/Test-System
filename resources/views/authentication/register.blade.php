@extends('authentication.layout')

@section('title', 'Create account')
@section('heading', 'Create your account')
@section('subtitle', 'Join the student and employee portal.')

@section('content')
    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="name" class="form-label">First name</label>
                <input
                    id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    autocomplete="given-name"
                    required
                >
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="lastname" class="form-label">Last name</label>
                <input
                    id="lastname"
                    class="form-control @error('lastname') is-invalid @enderror"
                    type="text"
                    name="lastname"
                    value="{{ old('lastname') }}"
                    autocomplete="family-name"
                    required
                >
                @error('lastname')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="middlename" class="form-label">Middle name <span class="text-muted fw-normal">(optional)</span></label>
            <input
                id="middlename"
                class="form-control @error('middlename') is-invalid @enderror"
                type="text"
                name="middlename"
                value="{{ old('middlename') }}"
                autocomplete="additional-name"
            >
            @error('middlename')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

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
                required
            >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="department_id" class="form-label">Department</label>
            <select
                id="department_id"
                class="form-select @error('department_id') is-invalid @enderror"
                name="department_id"
                required
            >
                <option value="">Select your department</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected((string) old('department_id') === (string) $department->id)>
                        {{ $department->collegename }}
                    </option>
                @endforeach
            </select>
            @error('department_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input
                        id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        type="password"
                        name="password"
                        autocomplete="new-password"
                        minlength="8"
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
                <div class="form-text">Use at least 8 characters.</div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="password_confirmation" class="form-label">Confirm password</label>
                <div class="input-group">
                    <input
                        id="password_confirmation"
                        class="form-control"
                        type="password"
                        name="password_confirmation"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    >
                    <button
                        class="btn btn-outline-secondary auth-password-toggle"
                        type="button"
                        data-password-toggle
                        data-password-target="password_confirmation"
                        aria-label="Show confirmation password"
                        aria-pressed="false"
                    >Show</button>
                </div>
            </div>
        </div>

        <button class="btn btn-primary w-100 mt-2" type="submit">Create account</button>
    </form>
@endsection

@section('footer')
    <p class="mb-0">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
@endsection
