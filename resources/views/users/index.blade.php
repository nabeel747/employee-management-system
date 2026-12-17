
@extends('layouts.app')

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

<div class="page-header">
    <div>
        <h1>Manage Users</h1>
        <p>Manage system users and their assigned roles.</p>
    </div>

    <a href="{{ route('users.create') }}" class="btn btn-primary">
        + Add User
    </a>
</div>

<div class="content-card">

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>

                        <td>
                            <span class="status-badge">
                                {{ strtoupper($user->role) }}
                            </span>
                        </td>

                        <td>{{ $user->created_at->format('d M Y') }}</td>

                        <td>
                            {{-- Edit Button --}}
                            <a href="{{ route('users.edit', $user->id) }}"
                               class="btn btn-primary">
                                Edit
                            </a>

                            {{-- Delete Button --}}
                            <form action="{{ route('users.destroy', $user->id) }}"
                                  method="POST"
                                  style="display: inline;"
                                  onsubmit="return confirm('Are you sure you want to delete this user?')">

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
                        <td colspan="6">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $users->links() }}
    </div>

</div>

@endsection
