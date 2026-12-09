
@extends('layouts.app')

@section('title', 'Edit Department')

@section('content')

    <div class="page-header">
        <div>
            <h1>Edit Department</h1>
            <p>Update department information and settings.</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                Back to Departments
            </a>
        </div>
    </div>

    <div class="form-card">

        <form action="{{ route('departments.update', $department->id) }}" method="POST">

            @csrf
            @method('PUT')

            {{-- Department Name --}}
            <div class="form-group">
                <label for="name">Department Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $department->name) }}"
                    placeholder="e.g. Development"
                    required
                >

                @error('name')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            {{-- Description --}}
            <div class="form-group">
                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Enter department description"
                >{{ old('description', $department->description) }}</textarea>

                @error('description')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            {{-- Status --}}
            <div class="form-group">
                <label for="status">Status</label>

                <select id="status" name="status" required>
                    <option value="active"
                        {{ old('status', $department->status) === 'active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="inactive"
                        {{ old('status', $department->status) === 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>

                @error('status')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            {{-- Form Actions --}}
            <div class="page-actions">
                <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Update Department
                </button>
            </div>

        </form>

    </div>

@endsection
