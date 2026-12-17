
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | Employee Management System</title>

    {{-- Inter Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Global CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    {{-- Page-specific CSS --}}
    @stack('styles')

<script>
    if (localStorage.getItem('ems-theme') === 'dark') {
        document.documentElement.classList.add('dark-mode');
    }
</script>

</head>


<body>

<div class="app-frame">

    {{-- SIDEBAR --}}

    <aside class="sidebar">

        {{-- Brand --}}

        <div class="sidebar-brand">

            <div class="brand-logo">
                EMS
            </div>

            <div>
                <div class="brand-title">
                    Employee MS
                </div>

                <span class="brand-caption">
                    MANAGEMENT SYSTEM
                </span>
            </div>

        </div>


        {{-- Workspace Selector --}}
{{-- 
        <div class="workspace-card">

            <div class="workspace-logo">
                ✦
            </div>

            <div class="workspace-info">

                <div class="workspace-name">
                    Company Workspace
                </div>

                <div class="workspace-caption">
                    HR Management
                </div>

            </div>

            <span class="workspace-arrow">⌄</span>

        </div> --}}


        {{-- Main Navigation --}}

        <div class="sidebar-label">
            
        </div>

        <nav class="sidebar-nav">

            {{-- Dashboard --}}

            <a
    href="{{ route('dashboard') }}"
    class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
>
    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7">
        <path d="M3 3h8v8H3zM13 3h8v5h-8zM13 10h8v11h-8zM3 13h8v8H3z"/>
    </svg>

    <span>Dashboard</span>
</a>


            {{-- Employees --}}

            <a
                href="{{ route('employees.index') }}"
                class="sidebar-link {{ request()->routeIs('employees.*') ? 'active' : '' }}"
            >

                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7">
                    <circle cx="9" cy="8" r="3"/>
                    <path d="M3 20v-1a6 6 0 0 1 12 0v1z"/>
                    <path d="M17 5a3 3 0 0 1 0 6M19 15a5 5 0 0 1 2 4v1h-3"/>
                </svg>

                <span>Employees</span>

            </a>


            {{-- Departments --}}

            <a
                href="{{ route('departments.index') }}"
                class="sidebar-link {{ request()->routeIs('departments.*') ? 'active' : '' }}"
            >

                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7">
                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                    <path d="M3 9h18M8 4v16M16 4v16"/>
                </svg>

                <span>Departments</span>

            </a>


{{-- Manage Users (Admin Only) --}}
@if(auth()->user()->role === 'admin')

    <a
        href="{{ route('users.index') }}"
        class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
    >

        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7">
            <circle cx="9" cy="8" r="3"/>
            <path d="M3 20v-1a6 6 0 0 1 12 0v1z"/>
            <path d="M17 5a3 3 0 0 1 0 6M19 15a5 5 0 0 1 2 4v1h-3"/>
        </svg>

        <span>Manage Users</span>

    </a>

@endif



            {{-- Future Features --}}

            <div class="sidebar-link disabled">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="M3 10h18M8 15h3"/>
                </svg>
                <span>Payroll</span>
                <span class="sidebar-soon">SOON</span>
            </div>


            <div class="sidebar-link disabled">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="M7 9h10M7 13h5"/>
                </svg>
                <span>Hiring</span>
                <span class="sidebar-soon">SOON</span>
            </div>


            <div class="sidebar-link disabled">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7">
                    <path d="M4 19V5M4 19h17"/>
                    <path d="m7 15 4-5 4 3 5-7"/>
                </svg>
                <span>Performance</span>
                <span class="sidebar-soon">SOON</span>
            </div>


            <div class="sidebar-link disabled">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 9h18"/>
                </svg>
                <span>Schedule</span>
                <span class="sidebar-soon">SOON</span>
            </div>

        </nav>


        {{-- Sidebar Bottom --}}

        <div class="sidebar-bottom">

            <div class="sidebar-label">
                Other
            </div>

            <div class="sidebar-link disabled">
                <span class="nav-icon">⚙</span>
                Settings
                <span class="sidebar-soon">SOON</span>
            </div>

            <div class="sidebar-link disabled">
                <span class="nav-icon">ⓘ</span>
                Help Center
                <span class="sidebar-soon">SOON</span>
            </div>

        </div>

    </aside>


    {{-- Mobile Backdrop --}}

    <div class="sidebar-backdrop" id="sidebar-backdrop"></div>


    {{-- MAIN APPLICATION --}}

    <div class="app-main">


        {{-- TOP HEADER --}}

        <header class="topbar">

            <div class="topbar-heading">

                <button
                    type="button"
                    class="menu-toggle"
                    id="sidebar-toggle"
                    aria-label="Open navigation"
                    aria-expanded="false"
                >
                    ☰
                </button>


<div class="welcome-message">

    @php
        $hour = now()->hour;

        if ($hour >= 5 && $hour < 12) {
            $greeting = 'Good Morning';
        } elseif ($hour >= 12 && $hour < 17) {
            $greeting = 'Good Afternoon';
        } else {
            $greeting = 'Good Evening';
        }
    @endphp

    {{ $greeting }}, {{ auth()->user()->name }}!

</div>


            </div>


            <div class="topbar-right">
            
                
{{-- Theme Toggle --}}

<button
    type="button"
    class="theme-toggle"
    id="theme-toggle"
    aria-label="Switch to dark mode"
    title="Switch theme"
>
    <span id="theme-icon">☾</span>
</button>


                {{-- Search --}}

<div class="topbar-search">

    <svg class="search-icon" viewBox="0 0 24 24"
         fill="none" stroke="currentColor"
         stroke-width="2" aria-hidden="true">
        <circle cx="11" cy="11" r="7"></circle>
        <path d="m16 16 4 4"></path>
    </svg>

    <input
        type="search"
        placeholder="Search keywords..."
        aria-label="Search"
    >

</div>




                {{-- Profile --}}

               <div class="profile-dropdown">

    <button type="button" class="user-avatar" id="profile-toggle">
        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
    </button>

    <div class="profile-menu" id="profile-menu">

        <div class="profile-info">
            <strong>{{ auth()->user()->name }}</strong>
            <small>{{ auth()->user()->email }}</small>
        </div>

        <div class="profile-divider"></div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="profile-logout">
                <span>↪</span>
                Logout
            </button>
        </form>

    </div>

</div>
                

            </div>

        </header>


        {{-- PAGE TOOLBAR --}}

        @if(request()->routeIs('employees.index'))

            <div class="page-toolbar">

                <div class="date-range">

                    <span>▣</span>

                    <span>
                        {{ now()->startOfYear()->format('j M Y') }}
                        -
                        {{ now()->format('j M Y') }}
                    </span>

                    <span>⌄</span>

                </div>


<div class="toolbar-actions">

    {{-- Import Employees (we will implement this later) --}}

      <a href="{{ route('employees.import') }}" class="toolbar-button">
       ↓ Import
    </a>


    {{-- Export Employees --}}
    <a href="{{ route('employees.export') }}" class="toolbar-button">
        ↑ Export
    </a>

    {{-- Add Employee --}}
    <a href="{{ route('employees.create') }}" class="toolbar-button toolbar-primary">
        + Add Employee
    </a>

</div>

            </div>

        @endif


        {{-- PAGE CONTENT --}}

        <main class="page-main">

            <div class="page-content">

                @yield('content')

            </div>

        </main>


        {{-- FOOTER --}}

        <footer class="app-footer">

            <p>
                Employee Management System
                &copy; {{ date('Y') }}. All rights reserved.
            </p>

        </footer>

    </div>

</div>


{{-- MOBILE SIDEBAR SCRIPT --}}

<script>

    const sidebarToggle = document.getElementById('sidebar-toggle');

    const sidebarBackdrop = document.getElementById('sidebar-backdrop');


    function closeSidebar() {

        document.body.classList.remove('sidebar-open');

        sidebarToggle.setAttribute('aria-expanded', 'false');

    }


    sidebarToggle.addEventListener('click', function () {

        document.body.classList.toggle('sidebar-open');

        const isOpen = document.body.classList.contains('sidebar-open');

        sidebarToggle.setAttribute('aria-expanded', isOpen);

    });


    sidebarBackdrop.addEventListener('click', closeSidebar);


    document.querySelectorAll('.sidebar a').forEach(function (link) {

        link.addEventListener('click', closeSidebar);

    });


    
// Dark Mode Toggle

const themeToggle = document.getElementById('theme-toggle');
const themeIcon = document.getElementById('theme-icon');

function updateThemeButton() {
    const isDark = document.documentElement.classList.contains('dark-mode');

    themeIcon.textContent = isDark ? '☀' : '☾';

    themeToggle.setAttribute(
        'aria-label',
        isDark ? 'Switch to light mode' : 'Switch to dark mode'
    );
}

updateThemeButton();

themeToggle.addEventListener('click', function () {

    const isDark = document.documentElement.classList.toggle('dark-mode');

    localStorage.setItem('ems-theme', isDark ? 'dark' : 'light');

    updateThemeButton();

});



document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('profile-toggle');
    const menu = document.getElementById('profile-menu');

    if (!toggle || !menu) return;

    // Toggle dropdown when avatar is clicked
    toggle.addEventListener('click', function (event) {
        event.stopPropagation();
        menu.classList.toggle('show');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.profile-dropdown')) {
            menu.classList.remove('show');
        }
    });

    // Close dropdown with Escape key
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            menu.classList.remove('show');
        }
    });
});



</script>

</body>
</html>
