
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

    <style>

        /* ==========================================
           1. DESIGN VARIABLES
        ========================================== */

        :root {
            --navy: #07182F;
            --navy-light: #142B49;
            --blue: #2463EB;
            --blue-hover: #1D4ED8;

            --page-bg: #E9EDF2;
            --white: #FFFFFF;

            --text-dark: #172033;
            --text-muted: #7B8798;

            --border: #E8ECF2;

            --green: #16B981;
            --red: #EF4444;

            --sidebar-width: 220px;
        }


        /* ==========================================
           2. GLOBAL STYLING
        ========================================== */

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 32px 24px;

            background: var(--page-bg);
            color: var(--text-dark);

            font-family: 'Inter', Arial, sans-serif;
            font-size: 13px;
            line-height: 1.5;
        }

        button,
        input,
        select,
        textarea {
            font-family: inherit;
        }

        a {
            text-decoration: none;
        }


        /* ==========================================
           3. APPLICATION FRAME
        ========================================== */

        .app-frame {
            width: 100%;
            max-width: 1440px;

            min-height: calc(100vh - 64px);

            margin: 0 auto;

            display: grid;
            grid-template-columns: var(--sidebar-width) minmax(0, 1fr);

            background: var(--white);

            border-radius: 8px;
            overflow: hidden;

            box-shadow: 0 4px 25px rgba(15, 23, 42, 0.06);
        }

        .app-main {
            min-width: 0;

            display: flex;
            flex-direction: column;

            background: var(--white);
        }


        /* ==========================================
           4. SIDEBAR
        ========================================== */

        .sidebar {
            background: var(--navy);
            color: white;

            padding: 22px 15px 18px;

            display: flex;
            flex-direction: column;

            min-height: 100%;
        }


        /* Brand */

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;

            padding: 0 8px 22px;

            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .brand-logo {
            width: 34px;
            height: 34px;

            border-radius: 9px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: var(--blue);
            color: white;

            font-size: 11px;
            font-weight: 800;
        }

        .brand-title {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .brand-caption {
            display: block;
            margin-top: 2px;

            font-size: 9px;
            color: #8FA2BA;

            letter-spacing: 0.7px;
        }


        /* Company Selector */

        .workspace-card {
            display: flex;
            align-items: center;
            gap: 9px;

            margin: 13px 0 22px;
            padding: 10px;

            background: rgba(255,255,255,0.055);
            border: 1px solid rgba(255,255,255,0.07);

            border-radius: 7px;
        }

        .workspace-logo {
            width: 29px;
            height: 29px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #4338CA;
            border-radius: 6px;

            font-size: 14px;
            font-weight: bold;
        }

        .workspace-info {
            min-width: 0;
            flex: 1;
        }

        .workspace-name {
            font-size: 10px;
            font-weight: 600;
            color: white;
        }

        .workspace-caption {
            margin-top: 3px;
            font-size: 9px;
            color: #91A1B6;
        }

        .workspace-arrow {
            color: #AAB6C7;
            font-size: 14px;
        }


        /* Sidebar Section Labels */

        .sidebar-label {
            padding: 0 9px;
            margin-bottom: 10px;

            color: #8496AC;

            font-size: 9px;
            font-weight: 600;

            letter-spacing: 0.7px;
            text-transform: uppercase;
        }


        /* Sidebar Links */

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-link {
            min-height: 34px;

            padding: 9px 10px;

            display: flex;
            align-items: center;
            gap: 10px;

            border-radius: 5px;

            color: #AEBBD0;

            font-size: 11px;
            font-weight: 500;

            transition: all 0.2s ease;
        }

        .sidebar-link svg {
            width: 14px;
            height: 14px;

            flex-shrink: 0;

            stroke: currentColor;
        }

        .sidebar-link:hover:not(.disabled) {
            background: var(--navy-light);
            color: white;
        }

        .sidebar-link.active {
            background: #1258B8;
            color: white;
        }

        .sidebar-link.disabled {
            color: #64758C;
            cursor: default;
        }

        .sidebar-soon {
            margin-left: auto;

            font-size: 8px;
            color: #8192A9;
        }


        /* Sidebar Bottom */

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 18px;

        }

        .sidebar-bottom .sidebar-label {
            margin-bottom: 9px;
        }


        /* ==========================================
           5. TOP HEADER
        ========================================== */

        .topbar {
            height: 66px;
            min-height: 66px;

            padding: 0 25px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 20px;

            background: white;
            border-bottom: 1px solid var(--border);
        }

        .welcome-message {
            font-size: 13px;
            font-weight: 600;
            color: #172033;
            white-space: nowrap;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 9px;
        }


        /* Search */

        .topbar-search {
            width: 210px;
            position: relative;
        }

        .topbar-search input {
            width: 100%;
            height: 30px;

            padding: 0 12px 0 30px;

            border: 1px solid #E7EAF0;
            border-radius: 5px;

            background: white;

            font-size: 10px;
            outline: none;
        }

        .search-icon {
            position: absolute;
            left: 10px;
            top: 8px;

            color: #8C98A8;
            font-size: 12px;
        }


        /* Header Icon Buttons */

        .topbar-icon {
            width: 29px;
            height: 29px;

            display: flex;
            align-items: center;
            justify-content: center;

            border: 1px solid #E7EAF0;
            border-radius: 5px;

            background: white;
            color: #6B7789;

            font-size: 13px;
        }

        .user-avatar {
            width: 29px;
            height: 29px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #E8B6B4;
            color: #5C3434;

            font-size: 11px;
            font-weight: 700;
        }


        /* Mobile Toggle */

        .menu-toggle {
            display: none;

            background: none;
            border: none;

            color: var(--navy);
            font-size: 20px;

            padding: 5px;
            cursor: pointer;
        }


        /* ==========================================
           6. PAGE TOOLBAR
        ========================================== */

        .page-toolbar {
            min-height: 63px;

            padding: 0 25px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 12px;

            background: white;
        }

        .date-range {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            padding: 8px 10px;

            border: 1px solid var(--border);
            border-radius: 5px;

            font-size: 10px;
            color: #536175;
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .toolbar-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;

            padding: 8px 12px;

            border: 1px solid #E5E9F0;
            border-radius: 5px;

            background: white;
            color: #4B5667;

            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
        }

        .toolbar-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .toolbar-primary {
            background: #1684E8;
            border-color: #1684E8;
            color: white;
        }

        .toolbar-primary:hover {
            background: #086FCB;
            color: white;
        }


        /* ==========================================
           7. MAIN PAGE CONTENT
        ========================================== */

        .page-main {
            flex: 1;

            padding: 22px 25px;

            background: #FFFFFF;
        }

        .page-content {
            width: 100%;
        }

        h1 {
            margin: 0 0 6px;

            font-size: 24px;
            font-weight: 700;

            letter-spacing: -0.7px;

            color: var(--text-dark);
        }

        h2 {
            color: var(--text-dark);
        }

        p {
            color: var(--text-muted);
            line-height: 1.5;
        }


        /* ==========================================
           8. BUTTONS
        ========================================== */

        .btn,
        button {
            font-family: inherit;
        }

        .btn {
            display: inline-block;

            padding: 9px 15px;

            border: none;
            border-radius: 6px;

            color: white;

            font-size: 12px;
            font-weight: 600;

            cursor: pointer;
        }

        .btn-primary {
            background: var(--blue);
        }

        .btn-success {
            background: var(--green);
        }

        .btn-danger {
            background: var(--red);
        }


        /* ==========================================
           9. TABLES
        ========================================== */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: none;

            background: white;
        }

        th {
            background: #F8FAFC;

            color: #5A6677;

            font-size: 10px;
            font-weight: 600;

            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        th,
        td {
            padding: 13px 12px;
            text-align: left;

            border: none;
            border-bottom: 1px solid #E9EDF2;

            font-size: 11px;
        }

        td {
            color: #536174;
        }

        tbody tr:hover {
            background: #FAFBFD;
        }


        /* ==========================================
           10. FORMS
        ========================================== */

        label {
            display: block;
            margin-bottom: 7px;

            color: #374151;
            font-weight: 600;
            font-size: 12px;
        }

        input:not([type="checkbox"]):not([type="radio"]),
        select,
        textarea {
            width: 100%;

            padding: 10px 12px;

            border: 1px solid #DCE2EA;
            border-radius: 6px;

            background: white;
            color: #374151;

            font-family: inherit;
            font-size: 12px;

            outline: none;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.09);
        }


        /* ==========================================
           11. ALERTS AND CARDS
        ========================================== */

        .alert {
            padding: 12px 15px;
            margin: 15px 0;
            border-radius: 6px;
        }

        .alert-success {
            background: #DCFCE7;
            color: #166534;
        }

        .alert-danger {
            background: #FEE2E2;
            color: #991B1B;
        }

        .alert-warning {
            background: #FEF3C7;
            color: #92400E;
        }

        .card {
            padding: 18px;

            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
        }


        /* ==========================================
           12. FOOTER
        ========================================== */

        .app-footer {
            padding: 13px 25px;

            border-top: 1px solid var(--border);

            color: #8994A5;
            font-size: 10px;
        }

        .app-footer p {
            margin: 0;
        }


        /* ==========================================
           13. RESPONSIVE DESIGN
        ========================================== */

        .sidebar-backdrop {
            display: none;
        }

        @media (max-width: 900px) {

            :root {
                --sidebar-width: 200px;
            }

            .topbar {
                padding: 0 17px;
            }

            .page-main,
            .page-toolbar {
                padding-left: 17px;
                padding-right: 17px;
            }

            .topbar-search {
                width: 150px;
            }
        }


        @media (max-width: 700px) {

            body {
                padding: 0;
            }

            .app-frame {
                width: 100%;
                min-height: 100vh;

                margin: 0;

                display: block;

                border-radius: 0;
                overflow: visible;
            }

            .sidebar {
                position: fixed;
                z-index: 1001;

                top: 0;
                left: 0;

                width: 240px;
                height: 100vh;

                transform: translateX(-100%);
                transition: transform 0.25s ease;
            }

            body.sidebar-open .sidebar {
                transform: translateX(0);
            }

            .sidebar-backdrop {
                position: fixed;
                inset: 0;

                z-index: 1000;

                background: rgba(7, 24, 47, 0.55);
            }

            body.sidebar-open .sidebar-backdrop {
                display: block;
            }

            .menu-toggle {
                display: inline-flex;
            }

            .topbar {
                height: 59px;
                min-height: 59px;
            }

            .welcome-message {
                font-size: 11px;
            }

            .topbar-search {
                display: none;
            }

            .page-toolbar {
                flex-wrap: wrap;
                padding-top: 12px;
                padding-bottom: 12px;
            }

            .page-main {
                padding: 18px;
            }

            .toolbar-actions {
                flex-wrap: wrap;
            }
        }

    </style>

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

        </div>


        {{-- Main Navigation --}}

        <div class="sidebar-label">
            Main Menu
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
                    Good Morning, Administrator!
                </div>

            </div>


            <div class="topbar-right">

                {{-- Search --}}

                <div class="topbar-search">

                    <span class="search-icon">⌕</span>

                    <input
                        type="search"
                        placeholder="Search keywords..."
                        aria-label="Search"
                    >

                </div>


                {{-- Notification --}}

                <span class="topbar-icon" title="Notifications">
                    ♧
                </span>


                {{-- Share --}}

                <span class="topbar-icon" title="Share">
                    ↗
                </span>


                {{-- Profile --}}

                <div class="user-avatar" title="Administrator">
                    A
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

                    <button type="button" class="toolbar-button" disabled>
                        ↓ Import
                    </button>

                    <button type="button" class="toolbar-button" disabled>
                        ↑ Export
                    </button>

                    <a
                        href="{{ route('employees.create') }}"
                        class="toolbar-button toolbar-primary"
                    >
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

</script>

</body>
</html>
