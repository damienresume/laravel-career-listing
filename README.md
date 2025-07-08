# 🚀 Career Board - Modern Recruitment Platform

<p align="center">
    <img src="https://img.shields.io/badge/Laravel-12.x-red?style=for-the-badge&logo=laravel" alt="Laravel">
    <img src="https://img.shields.io/badge/PHP-8.2+-blue?style=for-the-badge&logo=php" alt="PHP">
    <img src="https://img.shields.io/badge/TailwindCSS-4.x-38bdf8?style=for-the-badge&logo=tailwindcss" alt="Tailwind CSS">
    <img src="https://img.shields.io/badge/Docker-Available-2496ed?style=for-the-badge&logo=docker" alt="Docker">
    <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License">
</p>

A modern, elegant recruitment platform built with Laravel 12 and powered by Laravel Sail. This application empowers companies to streamline their hiring process, manage job postings, and connect with exceptional talent through a beautiful, responsive interface.

## ✨ Features

### 🎯 **Core Functionality**
- **Modern Recruitment Dashboard** - Clean, intuitive dashboard with key hiring metrics
- **Job Posting Management** - Create, edit, and manage job listings with ease
- **User Authentication** - Secure login/registration system with Laravel's built-in auth
- **Contact Management** - Integrated contact forms for candidate inquiries
- **Responsive Design** - Mobile-first design that works on all devices

### 🎨 **Design & UI**
- **Purple-Indigo Gradient Theme** - Consistent, modern design language
- **Tailwind CSS 4** - Utility-first CSS framework for rapid development
- **Component-Based Architecture** - Reusable Blade components
- **Soft Form Inputs** - Enhanced form experience with purple focus states
- **Modern Typography** - Clean, readable fonts and spacing

### 🔧 **Technical Features**
- **Laravel 12** - Latest Laravel framework with modern PHP 8.2+ features
- **SQLite Database** - Lightweight, file-based database (easily switchable)
- **Laravel Sail** - Docker-based development environment
- **Vite Integration** - Modern frontend build tool
- **Real-time Updates** - Dynamic content loading
- **Security Best Practices** - CSRF protection, input validation, XSS prevention

## 🏗️ **Technology Stack**

- **Backend**: Laravel 12, PHP 8.2+
- **Frontend**: Blade Templates, Tailwind CSS 4, Vite
- **Database**: SQLite (configurable to MySQL/PostgreSQL)
- **Development**: Laravel Sail (Docker), Composer, NPM
- **Additional**: Redis, Meilisearch, Mailpit, Selenium (via Sail)

## 🚀 Quick Start with Laravel Sail

### Prerequisites

- **Docker & Docker Compose** - [Install Docker](https://docs.docker.com/get-docker/)
- **Git** - For cloning the repository

### 🐳 Installation (Recommended - Docker/Sail)

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd career-board
   ```

2. **Install Composer dependencies** (without Docker first)
   ```bash
   docker run --rm \
       -u "$(id -u):$(id -g)" \
       -v "$(pwd):/var/www/html" \
       -w /var/www/html \
       laravelsail/php84-composer:latest \
       composer install --ignore-platform-reqs
   ```

3. **Set up environment**
   ```bash
   cp .env.example .env
   ```

4. **Start Laravel Sail**
   ```bash
   ./vendor/bin/sail up -d
   ```

5. **Generate application key**
   ```bash
   ./vendor/bin/sail artisan key:generate
   ```

6. **Run database migrations**
   ```bash
   ./vendor/bin/sail artisan migrate
   ```

7. **Seed the database** (optional)
   ```bash
   ./vendor/bin/sail artisan db:seed
   ```

8. **Install and build frontend assets**
   ```bash
   ./vendor/bin/sail npm install
   ./vendor/bin/sail npm run dev
   ```

9. **Create storage link**
   ```bash
   ./vendor/bin/sail artisan storage:link
   ```

**🎉 Your application is now running at:** `http://localhost`

### 🖥️ Alternative: Local Installation

If you prefer to run without Docker:

```bash
# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate
php artisan db:seed

# Build assets
npm run dev

# Start development server
php artisan serve
```

## 🎛️ **Sail Commands Reference**

```bash
# Start all services
./vendor/bin/sail up -d

# Stop all services
./vendor/bin/sail down

# View logs
./vendor/bin/sail logs

# Run artisan commands
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan tinker

# Run npm commands
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
./vendor/bin/sail npm run build

# Run tests
./vendor/bin/sail test

# Access container shell
./vendor/bin/sail shell

# MySQL access
./vendor/bin/sail mysql
```

## 📁 **Project Structure**

```
career-board/
├── app/
│   ├── Http/Controllers/          # Application controllers
│   │   ├── CareerController.php   # Job listing management
│   │   ├── HomeController.php     # Homepage logic
│   │   ├── SessionController.php  # Authentication
│   │   └── RegisterUserController.php
│   ├── Models/                    # Eloquent models
│   │   ├── Career.php            # Job listing model
│   │   ├── Employer.php          # Employer model
│   │   ├── User.php              # User model
│   │   └── Tag.php               # Job tags model
│   └── Policies/                  # Authorization policies
├── database/
│   ├── migrations/               # Database schema
│   ├── seeders/                  # Sample data
│   └── database.sqlite           # SQLite database file
├── resources/
│   ├── views/                    # Blade templates
│   │   ├── components/           # Reusable components
│   │   │   ├── dashboard-action-card.blade.php
│   │   │   ├── metric-card.blade.php
│   │   │   ├── feature-card.blade.php
│   │   │   ├── activity-feed.blade.php
│   │   │   └── form-*.blade.php  # Form components
│   │   ├── auth/                 # Authentication views
│   │   ├── dashboard.blade.php   # Main dashboard
│   │   ├── home.blade.php        # Landing page
│   │   └── contact.blade.php     # Contact form
│   └── css/                      # Styling files
├── routes/
│   └── web.php                   # Application routes
├── docker-compose.yml            # Sail configuration
└── public/                       # Public assets
```

## 🎨 **Application Pages**

### Public Pages
- **🏠 Home** (`/`) - Modern recruitment platform landing page
- **📞 Contact** (`/contact`) - Contact form for inquiries
- **ℹ️ About** (`/about`) - Company information

### Authentication
- **🔐 Login** (`/login`) - User authentication with modern form design
- **📝 Register** (`/register`) - New user registration

### Protected Pages (Requires Authentication)
- **📊 Dashboard** (`/dashboard`) - Main recruitment dashboard with metrics
- **💼 Careers** (`/careers`) - Job listings management
- **➕ Create Job** (`/careers/create`) - Post new job opportunities
- **✏️ Edit Job** (`/careers/{id}/edit`) - Edit existing jobs
- **👁️ View Job** (`/careers/{id}`) - Individual job details

## 🔒 **Security Features**

- **CSRF Protection** - All forms include CSRF tokens
- **Authentication & Authorization** - Laravel's built-in auth system
- **Input Validation** - Server-side validation for all forms
- **SQL Injection Prevention** - Eloquent ORM with parameterized queries
- **XSS Protection** - Blade templating automatically escapes output
- **Password Hashing** - Bcrypt hashing for user passwords
- **Rate Limiting** - Built-in rate limiting for routes

## 🎯 **Key Features Breakdown**

### Dashboard Components
- **📈 Key Metrics Cards** - Active jobs, candidates, time-to-hire, success rate
- **⚡ Quick Actions** - Fast access to common tasks
- **📋 Recent Activity Feed** - Latest platform activities
- **🎨 Feature Highlights** - Platform capabilities showcase

### Form Components
- **🎨 Soft Input Borders** - Light gray borders with purple focus states
- **📱 Responsive Design** - Works on all screen sizes
- **✅ Real-time Validation** - Immediate feedback on form inputs
- **🎭 Consistent Styling** - Unified design language

## 🛠️ **Development**

### Running Tests
```bash
./vendor/bin/sail test
```

### Code Quality
```bash
# Format code with Laravel Pint
./vendor/bin/sail pint

# Run static analysis (if PHPStan is installed)
./vendor/bin/sail exec laravel.test vendor/bin/phpstan analyse
```

### Database Operations
```bash
# Fresh migration with seeding
./vendor/bin/sail artisan migrate:fresh --seed

# Create new migration
./vendor/bin/sail artisan make:migration create_example_table

# Create new model
./vendor/bin/sail artisan make:model Example
```

### Frontend Development
```bash
# Watch for changes (development)
./vendor/bin/sail npm run dev

# Build for production
./vendor/bin/sail npm run build
```

## 🌐 **Environment Configuration**

### Database Options

**SQLite (Default)**
```env
DB_CONNECTION=sqlite
# No additional configuration needed
```

**MySQL (via Sail)**
```env
DB_CONNECTION=mysql
DB_HOST=your_database_host
DB_PORT=your_database_port
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

### Available Services (via Sail)
- **MySQL** - `localhost:3306`
- **Redis** - `localhost:6379`
- **Mailpit** - `localhost:8025` (Email testing)
- **Meilisearch** - `localhost:7700` (Search engine)

## 🚀 **Production Deployment**

### Optimization Commands
```bash
# Install production dependencies
composer install --no-dev --optimize-autoloader

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Build production assets
npm run build
```

### Environment Variables
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

## 🤝 **Contributing**

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Development Guidelines
- Follow PSR-12 coding standards
- Write tests for new features
- Update documentation as needed
- Use conventional commit messages

## 📜 **License**

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🆘 **Support & Troubleshooting**

### Common Issues

**Port conflicts:**
```bash
# Check which ports Sail will use
cat docker-compose.yml | grep ports

# Customize ports in .env
APP_PORT=8080
FORWARD_DB_PORT=3307
```

**Permission issues:**
```bash
# Fix file permissions
sudo chown -R $USER:$USER .
sudo chmod -R 755 storage bootstrap/cache
```

**Clear application cache:**
```bash
./vendor/bin/sail artisan cache:clear
./vendor/bin/sail artisan config:clear
./vendor/bin/sail artisan view:clear
```

### Getting Help

1. Check the [Laravel Documentation](https://laravel.com/docs)
2. Review the [Laravel Sail Documentation](https://laravel.com/docs/sail)
3. Search existing issues in the repository
4. Create a new issue with detailed information
