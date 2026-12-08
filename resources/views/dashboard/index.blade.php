@extends('layouts.app')

@section('title', 'Dashboard')

{{-- Load Dashboard CSS --}}
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')

@php


    $activePercent = $totalEmployees > 0
        ? round(($activeEmployees / $totalEmployees) * 100)
        : 0;

    $inactivePercent = $totalEmployees > 0
        ? 100 - $activePercent
        : 0;

    $maxDepartmentCount = max(
        1,
        (int) $departmentStats->max('employees_count')
    );
@endphp




{{-- Dashboard Heading --}}

<div class="dashboard-heading">

    <div>
        <h1>Dashboard Overview</h1>
        <p>Here's what's happening in your organization.</p>
    </div>

    <a href="{{ route('employees.create') }}" class="dashboard-action">
        + Add Employee
    </a>

</div>


{{-- Statistics Cards --}}

<div class="stats-grid">

    {{-- Total Employees --}}

    <div class="stat-card">

        <div class="stat-top">
            <span class="stat-label">Total Employees</span>
            <span class="stat-icon icon-blue">♙</span>
        </div>

        <span class="stat-number">{{ $totalEmployees }}</span>

        <div class="stat-description">
            All registered employees
        </div>

    </div>


    {{-- Active Employees --}}

    <div class="stat-card">

        <div class="stat-top">
            <span class="stat-label">Active Employees</span>
            <span class="stat-icon icon-green">✓</span>
        </div>

        <span class="stat-number">{{ $activeEmployees }}</span>

        <div class="stat-description">
            {{ $activePercent }}% of total employees
        </div>

    </div>


    {{-- Inactive Employees --}}

    <div class="stat-card">

        <div class="stat-top">
            <span class="stat-label">Inactive Employees</span>
            <span class="stat-icon icon-red">◷</span>
        </div>

        <span class="stat-number">{{ $inactiveEmployees }}</span>

        <div class="stat-description">
            {{ $inactivePercent }}% of total employees
        </div>

    </div>


    {{-- Departments --}}

    <div class="stat-card">

        <div class="stat-top">
            <span class="stat-label">Departments</span>
            <span class="stat-icon icon-purple">▤</span>
        </div>

        <span class="stat-number">{{ $totalDepartments }}</span>

        <div class="stat-description">
            Registered company departments
        </div>

    </div>

</div>


{{-- Dashboard Analytics --}}

<div class="dashboard-panels">


    {{-- Employee Status Overview --}}

    <div class="dashboard-panel">

        <div class="panel-heading">

            <div>
                <h2>Employee Status Overview</h2>
                <span class="panel-subtitle">
                    Active and inactive employees
                </span>
            </div>

        </div>

        @if($totalEmployees > 0)

            <div class="status-chart">

                <div
                    class="status-donut"
                    style="background: conic-gradient(
                        #16A34A 0% {{ $activePercent }}%,
                        #F59E0B {{ $activePercent }}% 100%
                    );"
                >

                    <div class="donut-center">
                        <strong>{{ $totalEmployees }}</strong>
                        <span>Employees</span>
                    </div>

                </div>


                <div class="status-legend">

                    <div>

                        <div class="legend-item">
                            <span
                                class="legend-dot"
                                style="background: #16A34A;"
                            ></span>
                            Active
                        </div>

                        <span class="legend-value">
                            {{ $activeEmployees }}
                        </span>

                    </div>


                    <div>

                        <div class="legend-item">
                            <span
                                class="legend-dot"
                                style="background: #F59E0B;"
                            ></span>
                            Inactive
                        </div>

                        <span class="legend-value">
                            {{ $inactiveEmployees }}
                        </span>

                    </div>

                </div>

            </div>

        @else

            <div class="dashboard-empty">
                No employee records available.
            </div>

        @endif

    </div>


    {{-- Department Distribution --}}

    <div class="dashboard-panel">

        <div class="panel-heading">

            <div>
                <h2>Department Distribution</h2>
                <span class="panel-subtitle">
                    Employees by department
                </span>
            </div>

            <a
                href="{{ route('departments.index') }}"
                class="view-all"
            >
                View all
            </a>

        </div>


        @if($departmentStats->isNotEmpty())

            <div class="department-list">

                @foreach($departmentStats->take(5) as $department)

                    <div>

                        <div class="department-top">

                            <span class="department-name">
                                {{ $department->name }}
                            </span>

                            <span class="department-count">
                                {{ $department->employees_count }}
                                employees
                            </span>

                        </div>

                        <div class="progress-track">

                            <div
                                class="progress-fill"
                                style="width: {{ ($department->employees_count / $maxDepartmentCount) * 100 }}%;"
                            ></div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="dashboard-empty">
                No departments available.
            </div>

        @endif

    </div>

</div>


{{-- Recent Employees --}}

<div class="recent-section">

    <div class="panel-heading">

        <div>
            <h2>Recent Employees</h2>

            <span class="panel-subtitle">
                Recently added employees
            </span>
        </div>

        <a
            href="{{ route('employees.index') }}"
            class="view-all"
        >
            View all employees →
        </a>

    </div>


    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>Employee</th>
                    <th>Employee Code</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th>Status</th>
                </tr>

            </thead>


            <tbody>

                @forelse($recentEmployees as $employee)

                    <tr>

                        <td>

                            <span class="employee-name">
                                {{ $employee->first_name }}
                                {{ $employee->last_name }}
                            </span>

                            <span class="employee-email">
                                {{ $employee->email }}
                            </span>

                        </td>

                        <td>
                            {{ $employee->employee_code }}
                        </td>

                        <td>
                            {{ $employee->department?->name ?? 'No department' }}
                        </td>

                        <td>
                            {{ $employee->designation }}
                        </td>

                        <td>

                            <span class="status-badge status-{{ $employee->status }}">
                                {{ $employee->status }}
                            </span>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="dashboard-empty">
                            No employees found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
