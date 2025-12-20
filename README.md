# 📚 Library Management System

A modern, full-featured library management system built with Laravel 12, featuring Keycloak authentication, real-time UI with Livewire, and a beautiful interface powered by Mary UI and Tailwind CSS.

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

## ✨ Features

- 🔐 **Keycloak SSO Authentication** - Secure single sign-on integration
- 📖 **Book Management** - Complete CRUD operations for library books
- 👥 **User Management** - Manage students and library staff with role-based access
- 📋 **Loan System** - Track book loans and returns with date management
- ⚡ **Real-time UI** - Powered by Livewire for dynamic interactions
- 🎨 **Modern Design** - Beautiful UI with Mary UI components and Tailwind CSS
- 🌓 **Dark Mode Support** - Theme toggle for user preference
- 📱 **Responsive Layout** - Works seamlessly on all devices
- 🎭 **Role-based Access** - Different permissions for admins and students

## 🛠️ Tech Stack

- **Backend**: Laravel 12.x (PHP 8.2+)
- **Frontend**: Livewire, Volt, Alpine.js
- **UI Framework**: Tailwind CSS 4.x, DaisyUI, Mary UI
- **Database**: SQLite (configurable for MySQL/PostgreSQL)
- **Authentication**: Laravel Socialite + Keycloak
- **Build Tools**: Vite
- **Animation**: Lottie Web

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- PHP 8.2 or higher
- Composer
- Node.js (v18 or higher) & npm
- SQLite (or MySQL/PostgreSQL if preferred)
- Keycloak server (for authentication)

## 🚀 Quick Start

### 1. Clone the Repository

```bash
git clone <repository-url>
cd library-management-system
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Environment Setup

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create SQLite database (if using SQLite)
touch database/database.sqlite
```

### 4. Configure Environment Variables

Edit your `.env` file and configure the following:

```env
APP_NAME="Library Management System"
APP_URL=http://localhost:8000

# Database (SQLite default)
DB_CONNECTION=sqlite

# Keycloak Configuration
KEYCLOAK_CLIENT_ID=your-client-id
KEYCLOAK_CLIENT_SECRET=your-client-secret
KEYCLOAK_REALM=your-realm-name
KEYCLOAK_REDIRECT_URI=http://127.0.0.1:8000/login/keycloak/callback
KEYCLOAK_BASE_URL=http://localhost:8080
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Build Assets

```bash
npm run build
```

### 7. Start Development Server

```bash
# Using the convenient dev script (runs server, queue, logs, and vite)
composer dev

# Or manually
php artisan serve
npm run dev
```

Visit `http://localhost:8000` in your browser.

## 🎯 Quick Setup (One Command)

For a fresh setup, use the setup script:

```bash
composer setup
```

This will:
- Install PHP dependencies
- Create `.env` file from example
- Generate application key
- Run database migrations
- Install Node.js dependencies
- Build frontend assets

## 📚 Usage

### Authentication

1. Navigate to the home page
2. Click "Login" to authenticate via Keycloak
3. You'll be redirected to Keycloak login page
4. After successful authentication, you'll be redirected to the dashboard

### Managing Books

- **View Books**: Navigate to Dashboard → Books
- **Add Book**: Click "Add New Book" button
- **Edit Book**: Click edit icon on any book
- **Delete Book**: Click delete icon (only for available books)

### Managing Loans

- **Create Loan**: Dashboard → Loans → Create New Loan
- **View Active Loans**: Dashboard → Loans
- **Return Book**: Click "Return" button on an active loan

### User Management

- **View Users**: Dashboard → Users
- **Add User**: Click "Add New User" button
- **Edit User**: Click edit icon on any user
- **Roles**: Assign 'admin' or 'student' roles

## 🗂️ Project Structure

```
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   └── LoginController.php
│   │   │   ├── BookController.php
│   │   │   ├── LoanController.php
│   │   │   └── UserController.php
│   │   └── Middleware/
│   │       └── Authenticate.php
│   ├── Models/
│   │   ├── Book.php
│   │   ├── Loan.php
│   │   └── User.php
│   ├── Providers/
│   │   ├── KeycloakProvider.php
│   │   └── VoltServiceProvider.php
│   └── Services/
│       └── KeycloakProviderService.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── Accueil/          # Landing page
│   │   ├── dashboard/         # Dashboard views
│   │   │   ├── books/
│   │   │   ├── loans/
│   │   │   └── users/
│   │   └── components/
│   ├── css/
│   └── js/
├── routes/
│   └── web.php
└── public/
```

## 🔧 Configuration

### Keycloak Setup
Add the secret key and SMTP email credentials to the configuration file.

Configure the Google settings (Client ID, Client Secret, Redirect URI).

Import / upload these configurations into Keycloak.

Verify that the SMTP and Google configurations are working correctly in Keycloak.
### Database Configuration

The project uses SQLite by default. To use MySQL/PostgreSQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_db
DB_USERNAME=root
DB_PASSWORD=
```

## 🧪 Testing

Run the test suite:

```bash
composer test

# Or directly with PHPUnit
php artisan test
```

## 📝 Available Scripts

| Script | Description |
|--------|-------------|
| `composer setup` | Complete project setup from scratch |
| `composer dev` | Start all development services (server, queue, logs, vite) |
| `composer test` | Run PHPUnit tests |
| `npm run dev` | Start Vite development server |
| `npm run build` | Build production assets |

## 🌐 API Routes

| Method | URI | Description |
|--------|-----|-------------|
| GET | `/` | Home page |
| GET | `/login/keycloak` | Redirect to Keycloak login |
| GET | `/login/keycloak/callback` | Keycloak callback handler |
| POST | `/logout` | Logout user |
| GET/POST | `/dashboard/books` | List/Create books |
| GET/PUT/DELETE | `/dashboard/books/{id}` | Show/Update/Delete book |
| GET/POST | `/dashboard/users` | List/Create users |
| GET/PUT/DELETE | `/dashboard/users/{id}` | Show/Update/Delete user |
| GET/POST | `/dashboard/loans` | List/Create loans |
| PUT | `/dashboard/loans/{id}/return` | Return a book |

