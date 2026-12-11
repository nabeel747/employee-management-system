
@extends('layouts.app')

@section('title', 'Import Employees')

@section('content')

    <h1>Import Employees</h1>

    <p>Upload a CSV file to import employee records into your system.</p>
    <p>
    <a href="{{ route('employees.import.template') }}">
        Download CSV Template
    </a>
</p>

    <div class="form-card">

        <h2>Upload Employee CSV</h2>

        <form action="{{ route('employees.import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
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

{{-- Validation Errors --}}
@if($errors->any())
    <x-alert type="danger">
        {{ $errors->first() }}
    </x-alert>
@endif
            <div class="form-group">
                <label for="file">Select CSV File</label>

                <input
                    type="file"
                    id="file"
                    name="file"
                    accept=".csv,text/csv"
                    required
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="employee-form-submit" >
                    Import Employees
                </button>

                <a href="{{ route('employees.index') }}" class="form-cancel-link">
                    Cancel
                </a>
            </div>

        </form>

    </div>

@endsection
