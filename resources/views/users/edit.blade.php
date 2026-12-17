
@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

    <h1>Edit User</h1>

    <p>Update the user account information below.</p>

    <form action="{{ route('users.update', $user->id) }}" method="POST" class="employee-form">

        @csrf
        @method('PUT')

        {{-- Full Name --}}
        <div class="form-group">
            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $user->name) }}"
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
                value="{{ old('email', $user->email) }}"
                placeholder="user@example.com"
                required
            >

            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- User Role --}}
        <div class="form-group">
            <label for="role">User Role</label>

            <select id="role" name="role" required>
                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                    Admin
                </option>

                <option value="hr" {{ old('role', $user->role) == 'hr' ? 'selected' : '' }}>
                    HR
                </option>
            </select>

            @error('role')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Optional Password --}}
        <div class="form-group">
            <label for="password">New Password (Optional)</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Leave blank to keep current password"
            >

            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Buttons --}}
        <div class="form-actions">
            <button type="submit" class="employee-form-submit">
                Update User
            </button>

            <a href="{{ route('users.index') }}" class="form-cancel-link">
                Cancel
            </a>
        </div>

    </form>

@endsection
