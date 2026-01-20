# eCommerce Backend API

This is a **backend API for an eCommerce application**, built with **Laravel** and **MySQL**. It supports user authentication, role-based access, product management, cart and order processing, and category-wise product listing.

---

## Table of Contents

* [Features](#features)
* [Tech Stack](#tech-stack)
* [Installation](#installation)
* [Configuration](#configuration)
* [API Endpoints](#api-endpoints)

  * [Authentication](#authentication)
  * [Products](#products)
  * [Cart](#cart)
  * [Orders](#orders)
  * [Categories](#categories)
  * [Search](#search)
* [Usage](#usage)
* [License](#license)

---

## Features

### Authentication & User Management

* User registration and login
* Role-based access control (`admin` and `user`)

### Product Management (Admin)

* CRUD operations on products
* Products can be assigned to categories

### Shopping & Orders (User)

* Add items to cart
* Checkout to place orders
* View order history

### Categories

* List all categories
* Create new categories (Admin only)
* List products by category
* Search products within a category

### Other Features

* JSON API responses
* Secure authentication with Laravel Sanctum
* Input validation

---

## Tech Stack

* **Backend:** Laravel
* **Database:** MySQL
* **Authentication:** Laravel Sanctum
* **PHP Version:** >= 8.x

---

## Installation

1. Clone the repository:

   ```bash
   git clone <repository-url>
   cd ecommerce-backend
   ```

2. Install dependencies:

   ```bash
   composer install
   ```

3. Copy `.env.example` to `.env` and configure your database:

   ```bash
   cp .env.example .env
   ```

4. Generate application key:

   ```bash
   php artisan key:generate
   ```

5. Run migrations:

   ```bash
   php artisan migrate
   ```

6. Start the server:

   ```bash
   php artisan serve
   ```

---

## Configuration

Edit the `.env` file to configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_db
DB_USERNAME=root
DB_PASSWORD=secret
```

---

## API Endpoints

### Authentication

| Method | Endpoint        | Description         |
| ------ | --------------- | ------------------- |
| POST   | `/api/register` | Register a new user |
| POST   | `/api/login`    | Login for users     |

---

### Products

| Method | Endpoint             | Description                     |
| ------ | -------------------- | ------------------------------- |
| GET    | `/api/products`      | List all products               |
| GET    | `/api/products/{id}` | View single product             |
| POST   | `/api/products`      | Create new product (Admin only) |
| PUT    | `/api/products/{id}` | Update product (Admin only)     |
| DELETE | `/api/products/{id}` | Delete product (Admin only)     |

---

### Cart

| Method | Endpoint             | Description                  |
| ------ | -------------------- | ---------------------------- |
| GET    | `/api/cart`          | View user cart               |
| POST   | `/api/cart`          | Add item to cart             |
| POST   | `/api/cart/checkout` | Checkout cart to place order |

---

### Orders

| Method | Endpoint           | Description         |
| ------ | ------------------ | ------------------- |
| GET    | `/api/orders`      | List user orders    |
| GET    | `/api/orders/{id}` | View specific order |

---

### Categories

| Method | Endpoint                                           | Description                      |
| ------ | -------------------------------------------------- | -------------------------------- |
| GET    | `/api/categories`                                  | Get all categories               |
| POST   | `/api/categories`                                  | Create new category (Admin only) |
| GET    | `/api/categories/{slug}/products`                  | Get products by category         |
| GET    | `/api/categories/{slug}/products/search?q=keyword` | Search products in a category    |

**Example URLs:**

* Get products in Electronics:

  ```
  http://127.0.0.1:8000/api/categories/electronics/products
  ```
* Search products in Electronics:

  ```
  http://127.0.0.1:8000/api/categories/electronics/products/search?q=iPhone
  ```

---

### Search

| Method | Endpoint                               | Description              |
| ------ | -------------------------------------- | ------------------------ |
| GET    | `/api/products/search?query=<keyword>` | Search products globally |

---

## Usage

1. Use Postman, Insomnia, or any API client to interact with the endpoints.
2. Include authentication token in the `Authorization` header for protected routes:

```http
Authorization: Bearer <token>
```

---