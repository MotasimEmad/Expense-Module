# Expense Module - Laravel Assessment

A modular expense management system built with Laravel, featuring a clean architecture suitable for ERP systems.

## 📋 Table of Contents

- [Setup Instructions](#setup-instructions)
- [Overview](#overview)
- [Design Decisions](#design-decisions)
- [Assumptions](#assumptions)
- [API Documentation](#api-documentation)
- [Testing](#testing)
- [Time Spent](#time-spent)

## 🚀 Setup Instructions

### 1. Install dependencies

```bash
composer install
```

### 2. Create environment file

```bash
cp .env.example .env
```

### 3. Configure database

Update your `.env` file with database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Run migrations

```bash
php artisan migrate
```

### 5. Generate API documentation

```bash
php artisan scribe:generate
```

Visit `/docs` in your browser to view the API documentation.

### 6. Run the application

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## 📁 Overview

The Expense module follows a **modular architecture** for clean, scalable code suitable for ERP systems.

### Directory Structure

```
Modules/
└── Expense/
    ├── app/
        ├── Http/Controllers/  # API endpoints
        ├── Events/            # ExpenseCreated event
        ├── Listeners/         # SendExpenseNotification listener
        ├── Models/            # Expense model
        ├── Repositories/      # ExpenseRepository (CRUD abstraction)
        ├── Services/          # ExpenseService (business logic)
        ├── Http/Requests/     # Form requests for validation
        └── Transformers/      # ExpenseResource for API responses
```

## 🎯 Design Decisions

### Architecture Patterns

- **Repository Pattern**.
- **Service Layer**: Handles business logic, keeping controllers thin and focused
- **Form Requests**: Centralized validation for create/update endpoints
- **Resources/Transformers**: Ensures consistent API response formatting

### Features

- **Events & Listeners**: Fires `ExpenseCreated` event when a new expense is created. The listener inserts a record into the `notifications` table (no email or admin involved)
- **Filtering**: API supports filtering by category and date range using query parameters (`from`, `to`, `category`)
- **API Documentation**: Automatically generated via Scribe package
- **UUID Support**: UUIDs are used for both expenses and notifications

## 📝 Assumptions

- No user authentication is required
- `category` is a string; no separate category module is implemented
- Notifications are simple database inserts only; no real-time delivery or email

## 📚 API Documentation

API documentation is automatically generated using the Scribe package.

- **Access**: Visit `/docs` after running `php artisan scribe:generate`
- **Routes**: All API routes are registered in `api.php`
- **Status Codes**: 
  - `201` - Created (successful resource creation)
  - `200` - OK (successful operation)
  - `404` - Not Found (resource not found)

## 🧪 Testing

Run the test suite:

```bash
php artisan test
```

**Note**: Currently, only the **create feature** test is implemented.

All feature tests are located in the main `tests` directory:
```
tests/Feature/ExpenseModuleTest.php
```

## ⏱️ Time Spent

| Task                                  | Time Spent          |
|---------------------------------------|------------------|
| Planning & structure                   | 20–30 minutes     |
| CRUD & Repository/Service implementation | 1 hour            |
| Events & notifications                 | 15–20 minutes     |
| API Resource & validation              | 10 minutes        |
| Feature tests                          | 10 minutes        |
| API documentation (Scribe)             | 5 minutes         |
| **Total**                              | **~2–2.5 hours**  |
