@extends('layouts.app')

@section('title', 'Employees')

@section('content')

    <h1>Employee List</h1>

    <p>Manage your company employees here.</p>

{{-- Button Excercise --}}

    <x-button variant="primary" id="add-employee">
        <strong>+Add Employee</strong>
    </x-button>

    <x-button variant="success" class="large-button">
        Save Employee
    </x-button>

    <x-button variant="danger" disabled>
        Delete Employee
    </x-button>

    <x-button variant="success" type="submit">
        Submit Form
    </x-button>

    <x-button variant="primary" title="View Data">
        View Employee
    </x-button>

    {{-- New card component practice --}}
    <x-card>

        <x-slot:title>
            Employee Information
        </x-slot:title>

        <x-slot:header>
            <x-button variant="primary">
                View All
            </x-button>
        </x-slot:header>

        <h2>Ali Ahmed</h2>
        <p>Email: ali@example.com</p>
        <p>Designation: PHP Developer</p>

        <x-slot:footer>
            Employee registered successfully.
        </x-slot:footer>

    </x-card>

    {{-- Your previous employee table --}}
    
         <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Designation</th>
            </tr>
        </thead>

        <tbody>

            @foreach($employees as $employee)

                <tr>
                    <td>{{ $employee['name'] }}</td>
                    <td>{{ $employee['email'] }}</td>
                    <td>{{ $employee['department'] }}</td>
                    <td>{{ $employee['designation'] }}</td>
                </tr>

            @endforeach

        </tbody>

    </table>
    @if(session('success'))

    <x-alert type="success">
        {{ session('success') }}
    </x-alert>

@endif


@if(session('error'))

    <x-alert type="danger">
        {{ session('error') }}
    </x-alert>

@endif

@endsection