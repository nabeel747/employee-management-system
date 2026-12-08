
@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')

    <div class="page-header">
        <h1>Edit Employee</h1>
        <p>Update employee information and employment details.</p>
    </div>

    <div class="card">

        <form action="{{ route('employees.update', $employee->id) }}"
              method="POST"
              class="employee-form"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- Profile Image --}}
            <div class="form-group">
                <label for="profile_image">Profile Photo</label>

                @if ($employee->profile_image)
                    <div class="current-profile-image">
                        <img
                            src="{{ asset('storage/' . $employee->profile_image) }}"
                            alt="Current profile photo"
                            width="100"
                        >
                    </div>
                @endif

                <input
                    type="file"
                    id="profile_image"
                    name="profile_image"
                    accept="image/png,image/jpeg,image/jpg,image/webp"
                >

                @error('profile_image')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Employee Code --}}
            <div class="form-group">
                <label for="employee_code">Employee Code</label>
                <input
                    type="text"
                    id="employee_code"
                    name="employee_code"
                    value="{{ old('employee_code', $employee->employee_code) }}"
                    required
                >
                @error('employee_code')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- First Name --}}
            <div class="form-group">
                <label for="first_name">First Name</label>
                <input
                    type="text"
                    id="first_name"
                    name="first_name"
                    value="{{ old('first_name', $employee->first_name) }}"
                    required
                >
                @error('first_name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Last Name --}}
            <div class="form-group">
                <label for="last_name">Last Name</label>
                <input
                    type="text"
                    id="last_name"
                    name="last_name"
                    value="{{ old('last_name', $employee->last_name) }}"
                    required
                >
                @error('last_name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $employee->email) }}"
                    required
                >
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Phone --}}
            <div class="form-group">
                <label for="phone">Phone</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="{{ old('phone', $employee->phone) }}"
                >
                @error('phone')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Gender --}}
            <div class="form-group">
                <label for="gender">Gender</label>
                <select id="gender" name="gender">
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender', $employee->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $employee->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ old('gender', $employee->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('gender')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Designation --}}
            <div class="form-group">
                <label for="designation">Designation</label>
                <input
                    type="text"
                    id="designation"
                    name="designation"
                    value="{{ old('designation', $employee->designation) }}"
                    required
                >
                @error('designation')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Department --}}
            <div class="form-group">
                <label for="department_id">Department</label>
                <select id="department_id" name="department_id" required>
                    <option value="">Select Department</option>

                    @foreach ($departments as $department)
                        <option
                            value="{{ $department->id }}"
                            {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}
                        >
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
                <input
                    type="date"
                    id="joining_date"
                    name="joining_date"
                    value="{{ old('joining_date', $employee->joining_date) }}"
                    required
                >
                @error('joining_date')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="active" {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $employee->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Form Actions --}}
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Update Employee
                </button>

                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>

        </form>

    </div>

@endsection
