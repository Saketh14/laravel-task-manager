# Laravel Task Manager

A simple Laravel 11 web application for managing tasks with drag-and-drop reordering and project-based filtering.  
Styled with Tailwind CSS (CDN) and jQuery UI for sorting.

---

## Features
- Create tasks with name, priority, and optional project.
- Edit and delete tasks.
- Drag & drop to reorder tasks; priorities update automatically.
- Project dropdown filter to view only tasks for a specific project.
- Bonus: Create projects directly from the UI.
- MySQL database with migrations & seeder for sample data.

---

## Requirements
- PHP 8.2+
- Composer
- MySQL 5.7+ / MariaDB
- Laravel 11

---

## 🛠 Setup Instructions

### 1️⃣ Create or Clone the Project

composer create-project laravel/laravel laravel-task-manager
cd laravel-task-manager

### 2️⃣ Configure .env
cp .env.example .env

Edit .env to match your MySQL credentials:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=your_password

### 3️⃣ Create Database
mysql -u root -p
CREATE DATABASE task_manager;
EXIT;

### 4️⃣ Install Dependencies
composer install
php artisan key:generate

### 5️⃣ Run Migrations & Seeder
php artisan migrate
php artisan migrate --seed
# This will create the projects and tasks tables and insert sample data.

### 6️⃣ Serve the Application
php artisan serve

# Open in your browser:
http://127.0.0.1:8000/tasks
