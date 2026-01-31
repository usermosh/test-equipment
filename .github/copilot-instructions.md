# Copilot Instructions for Equipment Management System

## Project Overview

This is a beginner-friendly Equipment Management System built with simple PHP. The application tracks IT equipment across an organization (branches, departments, and statuses).

## Technology Stack

- **Backend**: Vanilla PHP (no frameworks)
- **Database**: MySQL (running on XAMPP)
- **Frontend**: HTML, CSS, JavaScript (vanilla)
- **Server**: Apache (XAMPP)

## Key Features

Based on requirements:
1. **Authentication**: Login system (form follows login)
2. **Equipment Management**: CRUD operations with search functionality
3. **Equipment Fields**: Asset Number, Serial Number, Type, Manufacturer, Year Model, Description, Branch, Department, Status, Created By, Date Created
4. **Equipment Types**: Monitor, CPU, Keyboard, Mouse, AVR, MAC, Printer, Projector
5. **Status Tracking**: Working, On-repair, Retired (new equipment defaults to "WORKING")
6. **Logging**: Audit logs for update and delete operations
7. **Validation**: Asset/Serial number uniqueness, numeric year (4 digits), required fields

## Development Setup

1. Place all files in `C:\xampp\htdocs\testhere\`
2. Start Apache and MySQL via XAMPP Control Panel
3. Access the application via `http://localhost/testhere/`

## Directory Structure

Suggested structure for beginners:
```
testhere/
├── .github/
│   └── copilot-instructions.md
├── index.php              (login page)
├── dashboard.php          (equipment list/search - form 2)
├── add_equipment.php      (form 3)
├── edit_equipment.php     (form 4)
├── delete_equipment.php   (delete operation)
├── db_connection.php      (database connection)
├── functions.php          (shared functions)
├── css/
│   └── style.css
├── js/
│   └── script.js
└── instructions.txt       (requirements reference)
```

## Database Schema

**Equipment Table** (equipment):
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `asset_number` (VARCHAR, UNIQUE, NOT NULL)
- `serial_number` (VARCHAR, UNIQUE, NOT NULL)
- `type` (VARCHAR, NOT NULL) - enum values: Monitor, CPU, Keyboard, Mouse, AVR, MAC, Printer, Projector
- `manufacturer` (VARCHAR, NOT NULL)
- `year_model` (INT, NOT NULL) - validation: 4 digits
- `description` (TEXT)
- `branch` (VARCHAR, NOT NULL)
- `department` (VARCHAR, NOT NULL)
- `status` (VARCHAR, NOT NULL) - enum values: WORKING, On-repair, Retired
- `created_by` (VARCHAR, NOT NULL)
- `date_created` (DATETIME, DEFAULT CURRENT_TIMESTAMP)

**Logs Table** (audit_logs):
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `equipment_id` (INT, FOREIGN KEY)
- `action` (VARCHAR) - UPDATE, DELETE
- `changed_by` (VARCHAR)
- `change_date` (DATETIME, DEFAULT CURRENT_TIMESTAMP)
- `details` (TEXT) - what changed

## Common Tasks

### Running the Application
- Start XAMPP (Apache + MySQL)
- Navigate to `http://localhost/testhere/`

### Testing Functionality
- Use browser DevTools (F12) to debug JavaScript and check network requests
- Check MySQL via phpMyAdmin: `http://localhost/phpmyadmin/`
- Use `var_dump()` for debugging PHP variables

### Adding Validation
- PHP-side (server): Check before database operations
- JavaScript-side (client): Quick feedback to user before form submission
- Ensure Asset Number and Serial Number uniqueness with database checks

## Key Conventions

1. **Form Validation**: Validate required fields and constraints (year = 4 digits, unique asset/serial) before database operations
2. **Security**: Always validate and sanitize user input using `mysqli_real_escape_string()` or prepared statements to prevent SQL injection
3. **Naming**: Use snake_case for database columns and files; camelCase for JavaScript variables
4. **Default Status**: When adding equipment, always set status to "WORKING"
5. **Logging**: Record all UPDATE and DELETE operations with timestamp and user info
6. **Error Handling**: Display user-friendly messages for errors while logging technical details

## Common Patterns

### Database Connection
```php
$conn = mysqli_connect("localhost", "root", "", "equipment_db");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
```

### Search Implementation
Search across: Asset Number, Serial Number, Type, Department

### Form Navigation
- Add → Save → Equipment List
- Equipment List → Update → Edit → Save → Equipment List
- Equipment List → Delete → Confirm → Equipment List (with logging)

## Notes for Beginners

- Start with basic CRUD before adding complexity
- Test each feature individually (add, view, edit, delete, search)
- Use simple CSS initially; enhance UI after functionality is working
- Keep JavaScript minimal; focus on form validation first
- Always test with sample data in the database
