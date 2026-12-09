
@extends('layouts.app')

@section('title', 'Departments')

@section('content')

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

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h1>Department Management</h1>
            <p>Manage and organize company departments here.</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('departments.create') }}" class="btn btn-primary">
                + Add Department
            </a>
        </div>
    </div>

{{-- Department Search and Filter --}}
<div class="filter-bar">
    <form action="{{ route('departments.index') }}" method="GET" class="filter-form">

        {{-- Status Filter --}}
        <select
            name="status"
            class="filter-status"
            onchange="this.form.submit()"
        >
            <option value="">All Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                Active
            </option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                Inactive
            </option>
        </select>

        {{-- Search Input and Button --}}
        <div class="search-input-wrapper">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search department name..."
            >

            <button type="submit" class="btn btn-primary">
                Search
            </button>
        </div>

        {{-- Clear Filters --}}
        @if(request('search') || request('status'))
            <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                Clear
            </a>
        @endif

    </form>
</div>
    {{-- Department Table --}}
    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>Department Name</th>
                    <th>Description</th>
                    <th>Total Employees</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($departments as $department)

                    <tr>
                        {{-- Department Name --}}
                        <td>
                            <strong>{{ $department->name }}</strong>
                        </td>

                        {{-- Description --}}
                        <td>
                            {{ $department->description ?: 'No description' }}
                        </td>

                        {{-- Employee Count --}}
                        <td>
                            {{ $department->employees_count }}
                        </td>

                        {{-- Status --}}
                        <td>
                            <span class="status-badge {{ $department->status === 'active' ? 'status-active' : 'status-inactive' }}">
                                {{ ucfirst($department->status) }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td>
                            <div class="department-actions">

                                <a href="{{ route('departments.edit', $department->id) }}"
                                   class="btn btn-primary">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('departments.destroy', $department->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this department?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5">
                            No departments found.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

@endsection
