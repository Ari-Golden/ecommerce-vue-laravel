# E-commerce Application

This is a full-stack e-commerce application built with Vue.js for the frontend and Laravel for the backend.

## Features

- User authentication (registration, login, logout)
- Product listing and details
- Shopping cart functionality
- Order management
- Admin panel for product and user management (planned)

## Technologies Used

### Frontend

- Vue.js 3
- Vuetify 3.9.3
- Vue Router
- Pinia (for state management)

### Backend

- Laravel (PHP Framework)
- MySQL (Database)
- Laravel Sanctum (API Authentication)

## Setup Instructions

### 1. Clone the repository

```bash
git clone <repository_url>
cd eCommerce-App
```

### 2. Backend Setup

Navigate to the `backend-ecommerce` directory:

```bash
cd backend-ecommerce
```

- Install Composer dependencies:

```bash
composer install
```

- Copy the `.env.example` file to `.env` and configure your database settings:

```bash
cp .env.example .env
```

- Generate application key:

```bash
php artisan key:generate
```

- Run database migrations and seeders:

```bash
php artisan migrate --seed
```

- Start the Laravel development server:

```bash
php artisan serve
```

### 3. Frontend Setup

Navigate to the `ecommerce-frondend` directory:

```bash
cd ../ecommerce-frondend
```

- Install Node.js dependencies:

```bash
npm install
```

- Start the Vue development server:

```bash
npm run dev
```

## Usage

After setting up both the frontend and backend, you can access the application in your web browser at `http://localhost:5173` (or whatever port the Vue development server is running on).