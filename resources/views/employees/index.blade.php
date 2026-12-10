
@extends('layouts.app')

@section('title', 'Employees')

@section('content')

    <h1>Employee List</h1>

    <p>Manage your company employees here.</p>

    {{-- Success Message --}}
    @if(session('success'))
        <x-alert type="success">
            {{ session('success') }}
        </x-alert>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <x-alert type="danger">
            {{ session('error') }}
        </x-alert>
    @endif

    {{-- Employee Search and Filters --}}
    <form action="{{ route('employees.index') }}" method="GET" class="employee-filters">

        {{-- Search --}}
        <div class="form-group">
            <label for="search">Search Employees</label>

            <input
                type="text"
                id="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search name, email or employee code..."
            >
        </div>

        {{-- Department Filter --}}
        <div class="form-group">
            <label for="department">Department</label>

            <select id="department" name="department">
                <option value="">All Departments</option>

                @foreach($departments as $department)
                    <option
                        value="{{ $department->id }}"
                        {{ request('department') == $department->id ? 'selected' : '' }}
                    >
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Status Filter --}}
        <div class="form-group">
            <label for="status">Employment Status</label>

            <select id="status" name="status">
                <option value="">All Statuses</option>

                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

        {{-- Filter Buttons --}}
        <div class="filter-actions">
            <button type="submit" class="employee-form-submit">
                Apply Filters
            </button>

            <a href="{{ route('employees.index') }}" class="form-cancel-link">
                Clear
            </a>
        </div>

    </form>

    {{-- Employee Table --}}
    <h2>All Employees</h2>

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr>
                <th>Employee Code</th>
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($employees as $employee)

                <tr>
                    <td>{{ $employee->employee_code }}</td>

                    <td>
                        <a href="{{ route('employees.show', $employee->id) }}">
    {{ $employee->first_name }} {{ $employee->last_name }}
</a>
                    </td>

                    <td>{{ $employee->email }}</td>

                    <td>
                        {{ $employee->department?->name ?? 'No department' }}
                    </td>

                    <td>{{ $employee->designation }}</td>

<td>
    <span class="status-badge {{ $employee->status === 'active' ? 'status-active' : 'status-inactive' }}">
        {{ ucfirst($employee->status) }}
    </span>
</td>
                    <td>
                        {{-- Edit Button --}}
                        <a href="{{ route('employees.edit', $employee->id) }}"
                           class="btn btn-primary">
                            Edit
                        </a>

                        {{-- Delete Form --}}
                        <form
                            action="{{ route('employees.destroy', $employee->id) }}"
                            method="POST"
                            style="display: inline;"
                            onsubmit="return confirm('Are you sure you want to delete this employee?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7">No employees found.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

    {{-- Pagination --}}
    <div class="employee-pagination">
      {{ $employees->links('vendor.pagination.simple-hrms') }}
    </div>

@endsection
