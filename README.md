# Employee Management System (EMS)

A Laravel-based Employee Management System for managing employee records, departments, and system users through a web interface.

## Screenshots

### Dashboard

The dashboard displays employee statistics, active and inactive employee distribution, department distribution, and recently added employees.

![EMS Dashboard](public/storage/screenshot/dashboard.png)


### Employee Management

The employee list provides employee search, department and employment status filters, pagination, and actions to edit or delete employee records. It also includes CSV import and export options.

![Employee List](public/storage/screenshot/employees-list.png)

## Features

### 1. Dashboard
- Total employee count.
- Active and inactive employee statistics.
- Employee status overview chart.
- Department-wise employee distribution.
- Recently added employees.

### 2. Employee Management
- Create, view, update, and delete employee records.
- Employee code and email validation.
- Employee profile image upload.
- Employee designation, department, joining date, and employment status.
- Search employees by name, email, employee code, or designation.
- Filter employees by department and employment status.
- Paginated employee records.

### 3. Department Management
- Create, view, update, and delete departments.
- Manage department descriptions and status.
- View employee counts for departments.
- Prevent deletion of departments that have employees assigned.

### 4. Authentication and User Roles
- Login and logout using Laravel Fortify.
- Admin and HR user roles.
- Role-based access control.
- Admin-only system user management.
- Create, edit, and delete system users.
- Password update and reset functionality.
- Login rate limiting.

### 5. CSV Import and Export
- Export employee records to CSV.
- Import employee records from CSV.
- Download an employee import template.
- Validate imported employee data.
- Detect duplicate employee codes and email addresses.
- Match imported employees with existing departments.

### 6. Global Search
- Search employee records.
- Search departments.
- Admin-only system user search.
- Display results according to user permissions.

### 7. Additional Features
- Light and dark mode.
- Reusable Blade components.
- Form Request validation.
- Employment history stored in the database.
- Database transactions for employee update and CSV import operations.
- Automated feature tests.

## User Roles

| Role | Permissions |
|---|---|
| Admin | Access dashboard, manage employees and departments, and manage system users. |
| HR | Access dashboard and manage employees and departments. |

System user management is restricted to Admin users.

## Technology Stack

- **Backend:** PHP 8.4, Laravel 13
- **Database:** MySQL
- **Frontend:** Blade, HTML, CSS, JavaScript
- **Authentication:** Laravel Fortify
- **Testing:** PHPUnit
- **Dependency Management:** Composer
- **Version Control:** Git and GitHub

## Installation

### Requirements

- PHP 8.4 or compatible Laravel-supported version
- Composer
- MySQL
- Node.js and npm

### 1. Clone the repository

```bash
git clone https://github.com/nabeel747/employee-management-system.git
```

### 2. Open the project directory

```bash
cd employee-management-system
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Install frontend dependencies

```bash
npm install
```

### 5. Configure environment

Copy the example environment file:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 6. Configure the database

Create a MySQL database and update the database settings in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_management_system
DB_USERNAME=root
DB_PASSWORD=
```

Update the database credentials according to your local MySQL configuration.

### 7. Run migrations

```bash
php artisan migrate
```

### 8. Create the storage link

```bash
php artisan storage:link
```

### 9. Build frontend assets

```bash
npm run build
```

### 10. Start the development server

```bash
php artisan serve
```

Open the application:

```text
http://127.0.0.1:8000
```

**Note:** Public registration is disabled. An Admin account must be provisioned before accessing the Admin features. No default login credentials are provided.

## Running Tests

Run the automated test suite:

```bash
php artisan test
```

## Project Structure

```text
app/
├── Actions/
│   └── Fortify/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   └── Requests/
├── Models/
└── Providers/

database/
├── migrations/
└── seeders/

resources/
└── views/

routes/
└── web.php

tests/
└── Feature/
```

## Developer

**Nabeel Javed**

Full Stack Developer | WordPress Developer | Laravel Developer

- **GitHub:** https://github.com/nabeel747
- **Project Repository:** https://github.com/nabeel747/employee-management-system