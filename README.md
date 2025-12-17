# Meat Traceability System

A Laravel-based meat supply chain traceability system built with Filament 4. Track meat from import through cutting, storage, distribution, and retail sale to identify the exact stage responsible if spoiled meat reaches a customer.

## Features

- **Batch Management** - Track imported meat batches with supplier info and expiry dates
- **Cutting Process** - Record slices, minced, and cubes cutting operations
- **Manufacturing** - Track burger, sausage, and kofta production
- **Distribution** - Monitor deliveries to stores with vehicle tracking
- **Sales** - Record final sales to customers
- **Full Traceability** - Trace any batch through its complete journey
- **Activity Logs** - Complete audit trail of all operations

## Requirements

- PHP 8.2+
- Composer
- MySQL / PostgreSQL / SQLite
- Node.js & NPM (for assets)

## Installation

### 1. Clone the repository

```bash
git clone <repository-url>
cd meat_trace
```

### 2. Copy environment file

```bash
cp .env.example .env
```

### 3. Configure database

Edit `.env` file and set your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=meat_trace
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Install dependencies

```bash
composer install
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Run migrations and seed database

```bash
php artisan migrate --seed
```

### 7. Start the development server

```bash
php artisan serve
```

## Usage

### Access Admin Panel

Navigate to: `http://127.0.0.1:8000/admin`

### Default Login Credentials

- **Email:** `test@example.com`
- **Password:** `password`

## System Structure

### Master Data
- **Suppliers** - Meat suppliers with contact and country info
- **Stores** - Retail stores/shops locations

### Traceability Flow
1. **Import** - Batch arrives from supplier
2. **Cutting** - Batch is cut into slices/minced/cubes
3. **Manufacturing** - Cut meat is processed into products (burger/sausage/kofta)
4. **Distribution** - Products are shipped to stores
5. **Sale** - Products are sold to customers

### Batch Tracing

To trace a batch's complete journey:
1. Go to Batches list
2. Click on a batch to view details
3. Navigate to the Trace page to see full traceability

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
