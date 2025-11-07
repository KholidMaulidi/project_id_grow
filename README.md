# Inventory Management System API

Laravel 11 REST API untuk sistem manajemen inventori dengan fitur mutasi stok

## Features
- ✅ Authentication dengan Laravel Sanctum (Bearer Token)
- ✅ CRUD Produk, Lokasi, User, Mutasi
- ✅ Relasi Many-to-Many Produk & Lokasi
- ✅ Sistem mutasi stok masuk dan keluar
- ✅ Auto update stok saat mutasi
- ✅ History mutasi per Produk dan per User
- ✅ Docker support
- ✅ Soft deletes
- ✅ API Documentation

## Tech Stack
- Laravel 11
- MySQL 8.0
- PHP 8.2
- Laravel Sanctum
- Docker & Docker Compose

## Installation

### Local Development
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

### Using Docker
```bash
docker-compose up -d --build
docker-compose exec app php artisan migrate
docker-compose exec app php artisan db:seed
```

## Default Credentials
- Email: admin@gmail.com
- Password: password

## API Documentation
📚 [Postman Documentation](https://babibubak.postman.co/workspace/Babibubak-Workspace~7e7d9b9a-4f39-4215-9c62-eee5f5febd73/collection/37298534-8b3cb370-dfa1-4c87-9901-593e593b80ff)

## API Endpoints

### Authentication
- POST `/api/login` - Login dan generate token
- POST `/api/logout` - Logout (protected)
- GET `/api/me` - Get current user (protected)

### Produk
- GET `/api/produk` - List all produk
- POST `/api/produk` - Create produk
- GET `/api/produk/{id}` - Get single produk
- PUT `/api/produk/{id}` - Update produk
- DELETE `/api/produk/{id}` - Delete produk
- GET `/api/produk/{id}/mutasi` - Get mutasi history

### Lokasi
- GET `/api/lokasi` - List all lokasi
- POST `/api/lokasi` - Create lokasi
- GET `/api/lokasi/{id}` - Get single lokasi
- PUT `/api/lokasi/{id}` - Update lokasi
- DELETE `/api/lokasi/{id}` - Delete lokasi

### Mutasi
- GET `/api/mutasi` - List all mutasi
- POST `/api/mutasi` - Create mutasi (auto update stok)
- GET `/api/mutasi/{id}` - Get single mutasi
- PUT `/api/mutasi/{id}` - Update mutasi
- DELETE `/api/mutasi/{id}` - Delete mutasi (reverse stok)

### User
- GET `/api/users` - List all users
- POST `/api/users` - Create user
- GET `/api/users/{id}` - Get single user
- PUT `/api/users/{id}` - Update user
- DELETE `/api/users/{id}` - Delete user
- GET `/api/users/{id}/mutasi` - Get user mutasi history

## Database Schema
- `users` - User management
- `produk` - Product master
- `lokasi` - Location/warehouse master
- `produk_lokasi` - Pivot table with stock
- `mutasi` - Stock mutation transactions
