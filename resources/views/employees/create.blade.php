
@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')

    <h1>Add New Employee</h1>

    <p>Enter the employee information below.</p>

    <form action="{{ route('employees.store') }}" method="POST"
    class="employee-form" enctype="multipart/form-data">

        @csrf

        {{-- Profile Image --}}
<div class="form-group">
    <label for="profile_image">Profile Photo</label>
    <input type="file" id="profile_image" name="profile_image"
        accept="image/png,image/jpeg,image/jpg,image/webp">

    @error('profile_image')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

        {{-- Employee Code --}}
        <div class="form-group">
            <label for="employee_code">Employee Code</label>
            <input type="text" id="employee_code" name="employee_code"
                value="{{ old('employee_code') }}" placeholder="EMP-001" required>

            @error('employee_code')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- First Name --}}
        <div class="form-group">
            <label for="first_name">First Name</label>
            <input type="text" id="first_name" name="first_name"
                value="{{ old('first_name') }}" placeholder="Enter first name" required>

            @error('first_name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Last Name --}}
        <div class="form-group">
            <label for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name"
                value="{{ old('last_name') }}" placeholder="Enter last name" required>

            @error('last_name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                value="{{ old('email') }}" placeholder="employee@example.com" required>

            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Phone --}}
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone"
                value="{{ old('phone') }}" placeholder="03001234567">

            @error('phone')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Gender --}}
        <div class="form-group">
            <label for="gender">Gender</label>
            <select id="gender" name="gender">
                <option value="">Select Gender</option>
                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
            </select>

            @error('gender')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Designation --}}
        <div class="form-group">
            <label for="designation">Designation</label>
            <input type="text" id="designation" name="designation"
                value="{{ old('designation') }}" placeholder="PHP Developer" required>

            @error('designation')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Department --}}
        <div class="form-group">
            <label for="department_id">Department</label>
            <select id="department_id" name="department_id" required>
                <option value="">Select Department</option>

                @foreach($departments as $department)
                    <option value="{{ $department->id }}"
                        {{ old('department_id') == $department->id ? 'selected' : '' }}>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>

            @error('department_id')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Joining Date --}}
        <div class="form-group">
            <label for="joining_date">Joining Date</label>
            <input type="date" id="joining_date" name="joining_date"
                value="{{ old('joining_date') }}" required>

            @error('joining_date')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Status --}}
        <div class="form-group">
            <label for="status">Employment Status</label>
            <select id="status" name="status" required>
                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                    Active
                </option>
                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>

            @error('status')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Buttons --}}
        <div class="form-actions">
            <button type="submit" class="employee-form-submit">Save Employee</button>
            <a href="{{ route('employees.index') }}" class="form-cancel-link">Cancel</a>
        </div>

    </form>

@endsection
