
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Employee Management System')</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f5f7ff;
        }

        /* Header */
        header {
            background: #1e293b;
            color: white;
            padding: 20px;
        }

        header h2 {
            margin: 0;
        }

        /* Navigation */
        nav {
            background: white;
            padding: 15px 20px;
        }

        nav a {
            margin-right: 20px;
            text-decoration: none;
            color: #2563eb;
            font-weight: bold;
        }

        nav a:hover {
            color: #1e293b;
        }

        /* Main Content */
        main {
            padding: 30px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        /* Reusable Buttons */

.btn {
    display: inline-block;
    padding: 10px 16px;
    border: none;
    border-radius: 6px;
    color: white;
    cursor: pointer;
    font-weight: bold;
    font-size: 14px;
}

/* Primary Button */

.btn-primary {
    background: #2563eb;
}

/* Success Button */

.btn-success {
    background: #10b981;
}

/* Danger Button */

.btn-danger {
    background: #ef4444;
}

/* Hover Effect */

.btn:hover {
    opacity: 0.85;
}

.large-button {
    padding: 15px 25px;
    font-size: 16px;
}

.alert {
    padding: 15px;
    margin: 15px 0;
    border-radius: 6px;
}

.alert-success {
    background: #dcfce7;
    color: #166534;
}

.alert-danger {
    background: #fee2e2;
    color: #991b1b;
}

.alert-warning {
    background: #fef3c7;
    color: #92400e;
}

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }

    </style>
</head>

<body>

    <!-- Common Header -->
    <header>
        <h2>Employee Management System</h2>
    </header>

    <!-- Common Navigation -->
    <nav>
        
        <a href="{{ route('employees.index') }}">Employees</a>
<a href="{{ route('departments.index') }}">Departments</a>
    </nav>

    <!-- Page Specific Content -->
    <main>
        <div class="content">

            @yield('content')

        </div>
    </main>

    <!-- Common Footer -->
    <footer>
        <p>Employee Management System &copy; {{ date('Y') }}</p>
    </footer>

</body>
</html>
