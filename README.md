# TaskForge - Task Management with Bulk Import

TaskForge is a modern Laravel 12 + Vue 3 application for task management, featuring real-time bulk CSV imports using Laravel Reverb (WebSockets).

## Features

- **OTP Authentication**: Secure login via email and One-Time Password.
- **Password Setup**: Forced password setup for new users after OTP verification.
- **Task Management**: CRUD operations with search, status/priority filters, and infinite scroll.
- **Bulk CSV Import**: High-performance import supporting 10,000+ rows.
- **Real-time Progress**: Live progress bars using WebSockets (Reverb).
- **Demo Mode**: Throttled import processing to visualize progress.

---

## Setup Instructions

### 1. Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL

### 2. Backend Setup
```bash
# Install PHP dependencies
composer install

# Create environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure your database in .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=taskforge
# DB_USERNAME=root
# DB_PASSWORD=

# Run migrations
php artisan migrate
```

### 3. Frontend Setup
```bash
# Install JS dependencies
npm install

# Compile assets
npm run dev
```

### 4. Running the Application
You will need **four** terminal tabs running simultaneously:

1. **Laravel Server**:
   ```bash
   php artisan serve
   ```
2. **Vite (Frontend)**:
   ```bash
   npm run dev
   ```
3. **Reverb (WebSockets)**:
   ```bash
   php artisan reverb:start
   ```
4. **Queue Worker (For Imports)**:
   ```bash
   php artisan queue:work
   ```

---

## Configuration

### Bulk Import Demo Mode
To see the progress bar move slowly during a bulk import (useful for testing), add this to your `.env`:
```env
IMPORT_DEMO_MODE=true
```

---

## How to Test Bulk Import
1. Log in to the application.
2. Navigate to the **Bulk Import** tab.
3. Use the generated sample CSV located at `storage/app/tasks_import_10k.csv` (or upload your own).
4. Watch the real-time progress bar as the queue processes the tasks.
5. Once completed, switch back to the **Tasks** tab to see your imported data.

## Tech Stack
- **Framework**: Laravel 12
- **Frontend**: Vue.js 3 (Vite, Pinia)
- **Styling**: Bootstrap 5
- **Real-time**: Laravel Reverb + Laravel Echo
- **Auth**: Laravel Sanctum
