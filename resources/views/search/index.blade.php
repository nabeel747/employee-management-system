
@extends('layouts.app')

@section('title', 'Search Results')

@push('styles')
<style>
    /* Search Results */

    .search-summary {
        color: var(--text-muted);
        margin-top: 6px;
    }

    .search-summary strong {
        color: var(--text-dark);
    }

    .search-total,
    .search-count {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 20px;
        background: var(--page-bg);
        color: var(--text-dark);
        font-size: 12px;
        font-weight: 600;
    }

    .search-section {
        margin-bottom: 22px;
    }

    .search-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .search-section-header h3 {
        margin: 0;
        color: var(--text-dark);
        font-size: 16px;
        font-weight: 700;
    }

    .search-result {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 15px 0;
        border-bottom: 1px solid rgba(120, 130, 150, 0.18);
    }

    .search-result:last-child {
        border-bottom: none;
    }

    .search-result-info {
        min-width: 0;
    }

    .search-result-info strong {
        display: block;
        color: var(--text-dark);
        font-size: 14px;
        margin-bottom: 5px;
    }

    .search-result-info p {
        margin: 0;
        color: var(--text-muted);
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .search-result a {
        color: var(--blue);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .search-result a:hover {
        text-decoration: underline;
    }

    .search-empty {
        padding: 18px 0;
        color: var(--text-muted);
        font-size: 13px;
    }

    .search-no-results {
        padding: 45px 20px;
        text-align: center;
    }

    .search-no-results h3 {
        color: var(--text-dark);
        margin: 12px 0 6px;
    }

    .search-no-results p {
        color: var(--text-muted);
        font-size: 13px;
    }

    .search-empty-icon {
        font-size: 32px;
        color: var(--text-muted);
    }


    /* Dark Mode */

    html.dark-mode .search-summary,
    html.dark-mode .search-result-info p,
    html.dark-mode .search-empty,
    html.dark-mode .search-no-results p {
        color: #AAB6C8;
    }

    html.dark-mode .search-summary strong,
    html.dark-mode .search-result-info strong,
    html.dark-mode .search-section-header h3,
    html.dark-mode .search-no-results h3 {
        color: #F1F5F9;
    }

    html.dark-mode .search-total,
    html.dark-mode .search-count {
        background: transparent;
        color: #AAB6C8;
        border: 1px solid #354052;
    }

    /* Remove blue backgrounds from search cards */
    html.dark-mode .search-section,
    html.dark-mode .search-no-results {
        background: transparent;
        border-color: #354052;
        box-shadow: none;
    }

    html.dark-mode .search-result {
        border-bottom-color: #354052;
    }

    html.dark-mode .search-result a {
        color: #7EA7FF;
    }

    html.dark-mode .search-result a:hover {
        color: #A9C4FF;
    }


    /* Responsive */

    @media (max-width: 600px) {
        .search-result {
            align-items: flex-start;
            flex-direction: column;
            gap: 10px;
        }
    }
</style>
@endpush


@section('content')

@php
    $totalResults = $employees->count()
        + $departments->count()
        + $users->count();
@endphp

<div class="page-header">
    <div>
        <h1>Search Results</h1>
        <p class="search-summary">
            Results for: <strong>"{{ $search }}"</strong>
        </p>
    </div>

    @if($search !== '')
        <div class="search-total">
            {{ $totalResults }} Results Found
        </div>
    @endif
</div>


@if($search === '')

    <div class="content-card search-no-results">
        <div class="search-empty-icon">⌕</div>
        <h3>Start Searching</h3>
        <p>Enter a keyword in the header search box to find records.</p>
    </div>

@elseif($totalResults === 0)

    <div class="content-card search-no-results">
        <div class="search-empty-icon">⌕</div>
        <h3>No Results Found</h3>
        <p>
            We couldn't find anything matching
            <strong>"{{ $search }}"</strong>.
        </p>
        <p>Try another name, email, employee code or department.</p>
    </div>

@else

    {{-- Employees --}}
    @if($employees->isNotEmpty())
        <div class="content-card search-section">

            <div class="search-section-header">
                <h3>Employees</h3>
                <span class="search-count">
                    {{ $employees->count() }} Found
                </span>
            </div>

            @foreach($employees as $employee)
                <div class="search-result">

                    <div class="search-result-info">
                        <strong>
                            {{ $employee->first_name }}
                            {{ $employee->last_name }}
                        </strong>

                        <p>
                            {{ $employee->employee_code }}
                            &nbsp;|&nbsp;
                            {{ $employee->email }}
                            &nbsp;|&nbsp;
                            {{ $employee->designation }}
                        </p>
                    </div>

                    <a href="{{ route('employees.show', $employee->id) }}">
                        View Employee →
                    </a>

                </div>
            @endforeach

        </div>
    @endif


    {{-- Departments --}}
    @if($departments->isNotEmpty())
        <div class="content-card search-section">

            <div class="search-section-header">
                <h3>Departments</h3>
                <span class="search-count">
                    {{ $departments->count() }} Found
                </span>
            </div>

            @foreach($departments as $department)
                <div class="search-result">

                    <div class="search-result-info">
                        <strong>{{ $department->name }}</strong>
                        <p>Department</p>
                    </div>

                    <a href="{{ route('departments.index') }}">
                        View Departments →
                    </a>

                </div>
            @endforeach

        </div>
    @endif


    {{-- System Users - Admin Only --}}
    @if(auth()->user()->role === 'admin' && $users->isNotEmpty())
        <div class="content-card search-section">

            <div class="search-section-header">
                <h3>System Users</h3>
                <span class="search-count">
                    {{ $users->count() }} Found
                </span>
            </div>

            @foreach($users as $user)
                <div class="search-result">

                    <div class="search-result-info">
                        <strong>{{ $user->name }}</strong>

                        <p>
                            {{ $user->email }}
                            &nbsp;|&nbsp;
                            {{ strtoupper($user->role) }}
                        </p>
                    </div>

                    <a href="{{ route('users.edit', $user->id) }}">
                        View User →
                    </a>

                </div>
            @endforeach

        </div>
    @endif

@endif

@endsection
