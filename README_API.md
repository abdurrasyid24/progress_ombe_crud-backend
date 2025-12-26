# Ombe Backend API

Backend API untuk aplikasi Ombe Coffee menggunakan Laravel 11 dengan autentikasi Sanctum.

## Setup

### Requirements
- PHP >= 8.2
- MySQL
- Composer

### Installation

1. Install dependencies:
```bash
composer install
```

2. Copy environment file:
```bash
cp .env.example .env
```

3. Generate application key:
```bash
php artisan key:generate
```

4. Setup database di `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ombe_db
DB_USERNAME=root
DB_PASSWORD=
```

5. Create database:
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS ombe_db"
```

6. Run migrations:
```bash
php artisan migrate
```

7. Create storage link:
```bash
php artisan storage:link
```

8. Start server:
```bash
php artisan serve
```

Server akan berjalan di: `http://127.0.0.1:8000`

## API Endpoints

### Authentication

#### Register
```http
POST /api/register
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

#### Login
```http
POST /api/login
Content-Type: application/json

{
    "email": "john@example.com",
    "password": "password123"
}
```

Response:
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "bio": null,
            "profile_image": null
        },
        "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
    }
}
```

#### Logout
```http
POST /api/logout
Authorization: Bearer {token}
```

#### Get Profile
```http
GET /api/profile
Authorization: Bearer {token}
```

### User Management

#### Update Profile
```http
POST /api/profile/update
Authorization: Bearer {token}
Content-Type: multipart/form-data

name: John Doe Updated
email: john.updated@example.com
bio: My bio text
profile_image: (file)
```

#### Delete Profile Image
```http
DELETE /api/profile/image
Authorization: Bearer {token}
```

#### Delete Bio
```http
DELETE /api/profile/bio
Authorization: Bearer {token}
```

### Products

#### Get All Products (Public)
```http
GET /api/products
```

#### Get My Products (Protected)
```http
GET /api/my-products
Authorization: Bearer {token}
```

#### Get Product Detail
```http
GET /api/products/{id}
```

#### Create Product (Protected)
```http
POST /api/products
Authorization: Bearer {token}
Content-Type: multipart/form-data

name: Product Name
description: Product description
price: 99.99
stock: 100
category: Category Name
image: (file)
```

#### Update Product (Protected)
```http
POST /api/products/{id}
Authorization: Bearer {token}
Content-Type: multipart/form-data

name: Updated Product Name
description: Updated description
price: 89.99
stock: 150
category: Updated Category
image: (file) [optional]
```

#### Delete Product (Protected)
```http
DELETE /api/products/{id}
Authorization: Bearer {token}
```

## Database Structure

### Users Table
- id
- name
- email (unique)
- email_verified_at
- password
- bio (nullable)
- profile_image (nullable)
- remember_token
- timestamps

### Products Table
- id
- user_id (foreign key -> users.id)
- name
- description (nullable)
- price (decimal)
- image (nullable)
- stock (integer)
- category (nullable)
- timestamps

## Relations
- User hasMany Products
- Product belongsTo User (One-to-Many relationship)

## Security
- All product CUD (Create, Update, Delete) operations require authentication
- Users can only update/delete their own products
- Passwords are hashed using bcrypt
- API uses Laravel Sanctum for token-based authentication

## File Uploads
Images are stored in `storage/app/public/`:
- Profile images: `storage/app/public/profiles/`
- Product images: `storage/app/public/products/`

Access via: `http://127.0.0.1:8000/storage/{path}`
