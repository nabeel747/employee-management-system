
@extends('layouts.app')

@section('title', 'Employee Details')

@section('content')

    <div class="page-header">
        <div>
            <h1>Employee Details</h1>
            <p>View employee information and employment details.</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                Back to Employees
            </a>

            <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-primary">
                Edit Employee
            </a>
        </div>
    </div>

    {{-- Employee Profile Card --}}
    <div class="card employee-profile-card">

        <div class="employee-profile-header">

            <div class="employee-profile-avatar">
                @if ($employee->profile_image)
                    <img
                        src="{{ asset('storage/' . $employee->profile_image) }}"
                        alt="{{ $employee->first_name }} {{ $employee->last_name }}"
                    >
                @else
                    <span>
                        {{ strtoupper(substr($employee->first_name, 0, 1) . substr($employee->last_name, 0, 1)) }}
                    </span>
                @endif
            </div>

            <div class="employee-profile-info">
                <h2>{{ $employee->first_name }} {{ $employee->last_name }}</h2>

                <p>{{ $employee->designation }}</p>

                <span class="employee-code">
                    {{ $employee->employee_code }}
                </span>
            </div>

            <div class="employee-profile-status">
                <span class="status-badge {{ $employee->status === 'active' ? 'status-active' : 'status-inactive' }}">
                    {{ ucfirst($employee->status) }}
                </span>
            </div>

        </div>

        <div class="employee-details-section">

            <h3>Personal Information</h3>

            <div class="employee-details-grid">

                <div class="detail-item">
                    <span class="detail-label">First Name</span>
                    <strong>{{ $employee->first_name }}</strong>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Last Name</span>
                    <strong>{{ $employee->last_name }}</strong>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Email Address</span>
                    <strong>{{ $employee->email }}</strong>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Phone Number</span>
                    <strong>{{ $employee->phone ?: 'Not provided' }}</strong>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Gender</span>
                    <strong>{{ $employee->gender ?: 'Not provided' }}</strong>
                </div>

            </div>

        </div>

        <div class="employee-details-section">

            <h3>Employment Information</h3>

            <div class="employee-details-grid">

                <div class="detail-item">
                    <span class="detail-label">Employee Code</span>
                    <strong>{{ $employee->employee_code }}</strong>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Designation</span>
                    <strong>{{ $employee->designation }}</strong>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Department</span>
                    <strong>{{ $employee->department?->name ?? 'Not assigned' }}</strong>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Joining Date</span>
                    <strong>{{ \Carbon\Carbon::parse($employee->joining_date)->format('d M Y') }}</strong>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Employment Status</span>
                    <strong>{{ ucfirst($employee->status) }}</strong>
                </div>

            </div>

        </div>

    </div>

@endsection
