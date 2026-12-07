
@extends('layouts.app')

@section('title', 'Dashboard')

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

<style>
    /* Dashboard Heading */

    .dashboard-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
    }

    .dashboard-heading h1 {
        font-size: 22px;
        margin-bottom: 5px;
    }

    .dashboard-heading p {
        margin: 0;
        font-size: 12px;
    }

    .dashboard-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 15px;
        border-radius: 6px;
        background: #2463EB;
        color: white;
        font-size: 11px;
        font-weight: 600;
    }

    /* Statistics Cards */

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .stat-card {
        padding: 17px;
        border: 1px solid #E8ECF2;
        border-radius: 8px;
        background: white;
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .stat-icon {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        font-size: 17px;
    }

    .icon-blue {
        background: #EFF6FF;
        color: #2563EB;
    }

    .icon-green {
        background: #ECFDF5;
        color: #059669;
    }

    .icon-red {
        background: #FEF2F2;
        color: #DC2626;
    }

    .icon-purple {
        background: #F5F3FF;
        color: #7C3AED;
    }

    .stat-label {
        color: #718096;
        font-size: 11px;
        font-weight: 500;
    }

    .stat-number {
        display: block;
        margin-top: 5px;
        color: #172033;
        font-size: 25px;
        font-weight: 700;
        letter-spacing: -0.8px;
    }

    .stat-description {
        margin-top: 9px;
        color: #94A3B8;
        font-size: 10px;
    }

    /* Dashboard Panels */

    .dashboard-panels {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 16px;
        margin-bottom: 20px;
    }

    .dashboard-panel {
        padding: 19px;
        border: 1px solid #E8ECF2;
        border-radius: 8px;
        background: white;
        min-width: 0;
    }

    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .panel-heading h2 {
        margin: 0;
        font-size: 13px;
        font-weight: 700;
    }

    .panel-subtitle {
        display: block;
        margin-top: 4px;
        color: #94A3B8;
        font-size: 10px;
    }

    /* Employee Status Chart */

    .status-chart {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 35px;
        padding: 12px 0;
    }

    .status-donut {
        width: 145px;
        height: 145px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: conic-gradient(
            #16A34A 0% {{ $activePercent }}%,
            #F59E0B {{ $activePercent }}% 100%
        );
        position: relative;
    }

    .donut-center {
        width: 103px;
        height: 103px;
        background: white;
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .donut-center strong {
        font-size: 23px;
        color: #172033;
    }

    .donut-center span {
        color: #94A3B8;
        font-size: 10px;
    }

    .status-legend {
        display: flex;
        flex-direction: column;
        gap: 17px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 11px;
        color: #64748B;
    }

    .legend-dot {
        width: 9px;
        height: 9px;
        flex-shrink: 0;
        border-radius: 50%;
    }

    .legend-value {
        display: block;
        margin-top: 4px;
        color: #172033;
        font-size: 16px;
        font-weight: 700;
    }

    /* Department Distribution */

    .department-list {
        display: flex;
        flex-direction: column;
        gap: 17px;
    }

    .department-top {
        display: flex;
        justify-content: space-between;
        margin-bottom: 7px;
        font-size: 11px;
    }

    .department-name {
        color: #475569;
        font-weight: 600;
    }

    .department-count {
        color: #64748B;
    }

    .progress-track {
        width: 100%;
        height: 7px;
        background: #F1F5F9;
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: #2563EB;
        border-radius: 10px;
    }

    /* Recent Employees */

    .recent-section {
        padding: 19px;
        border: 1px solid #E8ECF2;
        border-radius: 8px;
        background: white;
    }

    .recent-section table {
        margin-top: 10px;
    }

    .recent-section th {
        font-size: 9px;
    }

    .recent-section th,
    .recent-section td {
        padding: 13px 10px;
    }

    .employee-name {
        color: #172033;
        font-weight: 600;
    }

    .employee-email {
        display: block;
        margin-top: 3px;
        color: #94A3B8;
        font-size: 10px;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-active {
        background: #DCFCE7;
        color: #15803D;
    }

    .status-inactive {
        background: #FEE2E2;
        color: #DC2626;
    }

    .view-all {
        color: #2563EB;
        font-size: 10px;
        font-weight: 600;
    }

    .dashboard-empty {
        padding: 25px 10px;
        text-align: center;
        color: #94A3B8;
        font-size: 12px;
    }

    /* Responsive */

    @media (max-width: 1000px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .dashboard-panels {
            grid-template-columns: 1fr;
        }

        .status-chart {
            gap: 18px;
        }
    }

    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 9px;
        }

        .stat-card {
            padding: 12px;
        }

        .stat-number {
            font-size: 21px;
        }

        .status-chart {
            flex-direction: column;
        }

        .dashboard-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>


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
