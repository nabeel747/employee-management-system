
@extends('layouts.app')

@section('title', 'Add Department')

@section('content')
@if(session('error'))
    <x-alert type="success">
        {{ session('error') }}
    </x-alert>
@endif

    <div class="page-header">
        <div>
            <h1>Add Department</h1>
            <p>Create a new department for your company.</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                Back to Departments
            </a>
        </div>
    </div>

    <div class="form-card">

        <form action="{{ route('departments.store') }}" method="POST">

            @csrf

            <div class="form-group">
                <label for="name">Department Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="e.g. Development"
                    required
                >

                @error('name')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Enter department description"
                >{{ old('description') }}</textarea>

                @error('description')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>

                <select id="status" name="status" required>
                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>

                @error('status')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="page-actions">
                <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Save Department
                </button>
            </div>

        </form>

    </div>

@endsection
