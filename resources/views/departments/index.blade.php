
@extends('layouts.app')

@section('title', 'Departments')

@section('content')

    <h1>Department Management</h1>

   
<x-button variant="primary">
    Add Department
</x-button>

<x-button variant="success">
    Save Department
</x-button>

    <p>Manage all company departments here.</p>

    <ul>
        <li>Development</li>
        <li>Marketing</li>
        <li>Human Resources</li>
        <li>Accounts</li>
    </ul>

    
<x-card>

    <x-slot:title>
        Department Information
    </x-slot:title>

    <h2>Development</h2>

    <p>Total employees: 10</p>

</x-card>

    <x-alert type="warning">
    Please check employee information.
</x-alert>

@endsection
