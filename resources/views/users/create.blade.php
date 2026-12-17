
@extends('layouts.app')

@section('title', 'Add User')

@section('content')

    <h1>Add New User</h1>

    <p>Enter the user account information below.</p>

    <form action="{{ route('users.store') }}" method="POST" class="employee-form">

        @csrf

        {{-- Full Name --}}
        <div class="form-group">
            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Enter full name"
                required
            >

            @error('name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div class="form-group">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="user@example.com"
                required
            >

            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter password (minimum 8 characters)"
                required
            >

            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- User Role --}}
        <div class="form-group">
            <label for="role">User Role</label>

            <select id="role" name="role" required>
                <option value="">Select Role</option>

                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                    Admin
                </option>

                <option value="hr" {{ old('role') == 'hr' ? 'selected' : '' }}>
                    HR
                </option>
            </select>

            @error('role')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Buttons --}}
        <div class="form-actions">
            <button type="submit" class="employee-form-submit">
                Create User
            </button>

            <a href="{{ route('users.index') }}" class="form-cancel-link">
                Cancel
            </a>
        </div>

    </form>

@endsection
