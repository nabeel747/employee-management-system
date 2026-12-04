
@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')

    <h1>Edit Employee</h1>

    <p>Update the employee information below.</p>

    {{-- Edit Employee Form --}}

    <form action="{{ route('employees.update', $employee->id) }}" method="POST">

        @csrf
        @method('PUT')

        {{-- Employee Code --}}
        <div>
            <label for="employee_code">Employee Code</label>

            <input
                type="text"
                id="employee_code"
                name="employee_code"
                value="{{ old('employee_code', $employee->employee_code) }}"
                required
            >

            @error('employee_code')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- First Name --}}
        <div>
            <label for="first_name">First Name</label>

            <input
                type="text"
                id="first_name"
                name="first_name"
                value="{{ old('first_name', $employee->first_name) }}"
                required
            >

            @error('first_name')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Last Name --}}
        <div>
            <label for="last_name">Last Name</label>

            <input
                type="text"
                id="last_name"
                name="last_name"
                value="{{ old('last_name', $employee->last_name) }}"
                required
            >

            @error('last_name')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Email --}}
        <div>
            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $employee->email) }}"
                required
            >

            @error('email')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Phone --}}
        <div>
            <label for="phone">Phone Number</label>

            <input
                type="text"
                id="phone"
                name="phone"
                value="{{ old('phone', $employee->phone) }}"
            >

            @error('phone')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Gender --}}
        <div>
            <label for="gender">Gender</label>

            <select id="gender" name="gender">

                <option value="">Select Gender</option>

                <option value="Male"
                    {{ old('gender', $employee->gender) == 'Male' ? 'selected' : '' }}>
                    Male
                </option>

                <option value="Female"
                    {{ old('gender', $employee->gender) == 'Female' ? 'selected' : '' }}>
                    Female
                </option>

                <option value="Other"
                    {{ old('gender', $employee->gender) == 'Other' ? 'selected' : '' }}>
                    Other
                </option>

            </select>

            @error('gender')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Designation --}}
        <div>
            <label for="designation">Designation</label>

            <input
                type="text"
                id="designation"
                name="designation"
                value="{{ old('designation', $employee->designation) }}"
                required
            >

            @error('designation')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Department --}}
        <div>
            <label for="department_id">Department</label>

            <select id="department_id" name="department_id" required>

                <option value="">Select Department</option>

                @foreach($departments as $department)

                    <option
                        value="{{ $department->id }}"
                        {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}
                    >
                        {{ $department->name }}
                    </option>

                @endforeach

            </select>

            @error('department_id')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Joining Date --}}
        <div>
            <label for="joining_date">Joining Date</label>

            <input
                type="date"
                id="joining_date"
                name="joining_date"
                value="{{ old('joining_date', $employee->joining_date) }}"
                required
            >

            @error('joining_date')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Status --}}
        <div>
            <label for="status">Employment Status</label>

            <select id="status" name="status" required>

                <option value="active"
                    {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="inactive"
                    {{ old('status', $employee->status) == 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>

            </select>

            @error('status')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Buttons --}}
        <button type="submit">Update Employee</button>

        <a href="{{ route('employees.index') }}">Cancel</a>

    </form>

@endsection
