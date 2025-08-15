# Student Management System

A simple Laravel-based Student Management System with CRUD operations.

## Prerequisites

- PHP 8.1 or higher
- Composer
- MySQL/SQLite database
- Web server (Apache/Nginx) or use Laravel's built-in server

## Installation

### 1. Clone the repository
```bash
git clone <repository-url>
cd HTTP-5225-PHP
```

### 2. Install PHP dependencies
```bash
composer install
```

### 3. Environment setup
```bash
cp .env.example .env
```

### 4. Generate application key
```bash
php artisan key:generate
```

### 5. Database setup
```bash
php artisan migrate
```

### 6. Seed the database with sample data
```bash
php artisan db:seed
```

### 7. Start the development server
```bash
php artisan serve
```

## Access the application

Open your browser and navigate to: `http://localhost:8000`

## Features

- **Student Management**: Add, view, edit, and delete students
- **Simple Interface**: Clean and user-friendly design
- **Responsive Design**: Works on desktop and mobile devices
- **Database Operations**: Full CRUD functionality

## Database Structure

The system includes:
- Users table (for future authentication)
- Students table (fname, lname, email)
- Cache and jobs tables

## File Structure

```
HTTP-5225-PHP/
├── app/
│   ├── Http/Controllers/
│   │   └── StudentController.php
│   ├── Models/
│   │   └── Student.php
│   └── Policies/
│       └── StudentPolicy.php
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── resources/views/
│   ├── students/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   └── layouts/
│       └── app.blade.php
├── routes/
│   └── web.php
└── public/css/
    └── styles.css
```

## Troubleshooting

### Common Issues:

1. **Composer install fails**: Make sure you have PHP 8.1+ and Composer installed
2. **Database connection error**: Check your `.env` file database configuration
3. **Permission denied**: Make sure storage and bootstrap/cache directories are writable
4. **Page not found**: Run `php artisan route:clear` and `php artisan view:clear`

### Commands to run if you encounter issues:
```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

## Development

This is a basic Laravel project suitable for learning and small-scale applications. Feel free to modify and extend the functionality as needed.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

