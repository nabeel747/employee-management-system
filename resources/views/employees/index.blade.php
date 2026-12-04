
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
                        {{ $employee->first_name }}
                        {{ $employee->last_name }}
                    </td>

                    <td>{{ $employee->email }}</td>

                    <td>
                        {{ $employee->department?->name ?? 'No department' }}
                    </td>

                    <td>{{ $employee->designation }}</td>

                    <td>{{ $employee->status }}</td>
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
                    <td colspan="6">No employees found.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

@endsection
