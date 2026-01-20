# Installation & Setup Guide

Complete step-by-step guide to install, configure, and run the Vending Machine API.

## 📋 System Requirements

| Requirement | Minimum Version |
|-------------|-----------------|
| PHP | 8.0 |
| MySQL | 5.7 |
| Composer | Latest |
| Git | Latest |

## 🚀 Step-by-Step Installation

### Step 1: Clone Repository

```bash
git clone <repository-url>
cd vending-machine
```

### Step 2: Install Dependencies

```bash
composer install
```

This installs:
- `firebase/php-jwt` - JWT token handling
- `phpunit/phpunit` - Testing framework
- `zircote/swagger-php` - OpenAPI documentation

### Step 3: Configure Environment Variables

The `.env` file comes pre-configured. Edit it with your database credentials:

```bash
nano .env
```

**Configuration template:**

```env
# Database Configuration
DB_HOST=localhost          # MySQL host
DB_USER=root              # MySQL user
DB_PASS=                  # MySQL password (empty by default)
DB_NAME=vending_machine   # Database name
DB_PORT=3306              # MySQL port

# JWT Configuration
JWT_SECRET=your_secret_key_here
JWT_ALGORITHM=HS256
JWT_EXPIRY=86400

# Server Configuration
SERVER_HOST=localhost
SERVER_PORT=8080
APP_ENV=development
APP_DEBUG=true

# API Configuration
API_BASE_URL=http://localhost:8080
API_VERSION=1.0.0

# CORS Configuration
CORS_ALLOWED_ORIGINS=http://localhost:8080,http://localhost:3000
CORS_ALLOWED_METHODS=GET,POST,PUT,DELETE,OPTIONS
CORS_ALLOWED_HEADERS=Content-Type,Authorization
```

**Security Note**: Generate a secure JWT_SECRET:

```bash
openssl rand -base64 32
# Copy the output and paste in .env JWT_SECRET=<output>
```

### Step 4: Setup Database

#### Option A: Using MySQL Command Line

```bash
mysql -u root -p < database/database.sql
```

Enter your MySQL password when prompted.

#### Option B: Manual SQL Import

```bash
mysql -u root -p
mysql> CREATE DATABASE vending_machine;
mysql> USE vending_machine;
mysql> source /path/to/vending-machine/database/database.sql;
mysql> EXIT;
```

#### Option C: Using phpMyAdmin

1. Create database: `vending_machine`
2. Import file: `database/database.sql`

#### Verify Database Creation

```bash
mysql -u root -p -e "USE vending_machine; SHOW TABLES;"
```

You should see:
- `users` table
- `products` table (with 3 sample products)
- `transactions` table

### Step 5: Verify Configuration

Test that database connection works:

```bash
php -r "require 'vendor/autoload.php'; \
use App\Core\Database; \
\$db = Database::connect(); \
echo 'Database connected successfully!';"
```

## 🏃 Running the Application

### Development Server (Recommended)

Start the built-in PHP server:

```bash
php -S localhost:8080 -t public
```

Access the application:
- **Website**: http://localhost:8080
- **Swagger UI**: http://localhost:8080/swagger
- **API**: http://localhost:8080/api

### Alternative Port

If port 8080 is busy, use a different port:

```bash
php -S localhost:8081 -t public
```

### Production Setup with Apache

Create virtual host config:

```apache
<VirtualHost *:80>
    ServerName vending-machine.local
    DocumentRoot /path/to/vending-machine/public
    
    <Directory /path/to/vending-machine/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/vending-machine-error.log
    CustomLog ${APACHE_LOG_DIR}/vending-machine-access.log combined
</VirtualHost>
```

Enable the site:
```bash
sudo a2ensite vending-machine
sudo systemctl restart apache2
```

### Production Setup with Nginx

Create server config:

```nginx
server {
    listen 80;
    server_name vending-machine.local;
    root /path/to/vending-machine/public;
    
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

Enable the site:
```bash
sudo ln -s /etc/nginx/sites-available/vending-machine /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

## 🧪 Running Tests

The project includes PHPUnit tests for quality assurance.

### Run All Tests

```bash
vendor/bin/phpunit
```

Output:
```
PHPUnit 10.5.0 by Sebastian Bergmann
...
OK (5 tests, 10 assertions)
```

### Run Tests with Verbose Output

```bash
vendor/bin/phpunit --verbose
```

Shows:
- Test names
- Execution time
- Memory usage

### Run Specific Test File

```bash
vendor/bin/phpunit tests/ProductsControllerTest.php
```

### Run Specific Test Method

```bash
vendor/bin/phpunit --filter testGetProducts
```

### Generate Code Coverage Report

```bash
vendor/bin/phpunit --coverage-html coverage/
```

Open `coverage/index.html` in browser to view detailed coverage.

### Stop on First Failure

```bash
vendor/bin/phpunit --stop-on-failure
```

### Test Commands Reference

| Command | Purpose |
|---------|---------|
| `vendor/bin/phpunit` | Run all tests |
| `vendor/bin/phpunit --verbose` | Show detailed output |
| `vendor/bin/phpunit tests/File.php` | Run specific file |
| `vendor/bin/phpunit --filter method` | Run specific method |
| `vendor/bin/phpunit --coverage-html coverage/` | Generate coverage report |
| `vendor/bin/phpunit --stop-on-failure` | Stop on first failure |
| `vendor/bin/phpunit -c phpunit.xml` | Use config file |

## 🌐 Accessing the API

### Interactive API Documentation (Swagger UI)

1. Ensure server is running: `php -S localhost:8080 -t public`
2. Open browser: http://localhost:8080/swagger
3. Click "🔐 Set Token" button (top right)
4. Get token from `/api/auth/login` or `/api/auth/register`
5. Paste token in the prompt
6. Test endpoints directly in UI

### Using cURL

```bash
# Get all products (public)
curl http://localhost:8080/api/products

# Register user
curl -X POST http://localhost:8080/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirm": "password123"
  }'

# Login
TOKEN=$(curl -s -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"john@example.com","password":"password123"}' \
  | grep -o '"token":"[^"]*' | cut -d'"' -f4)

echo "Your token: $TOKEN"

# Use token in request
curl http://localhost:8080/api/products/1/purchase \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"quantity": 1}'
```

## 📁 Project Structure

```
vending-machine/
├── .env                      # Environment variables (EDIT THIS)
├── README.md                 # Quick overview
├── INSTALL_AND_RUN.md        # This file
├── API_REFERENCE.md          # API documentation
├── composer.json             # PHP dependencies
├── composer.lock             # Locked dependency versions
│
├── public/                   # Web root (document root)
│   ├── index.php            # Entry point
│   └── swagger-spec.json    # OpenAPI specification
│
├── app/                      # Application code
│   ├── Controllers/
│   │   ├── APIController.php       # API endpoints
│   │   ├── AuthController.php      # Authentication
│   │   ├── ProductsController.php  # Products
│   │   └── SwaggerController.php   # Swagger UI
│   │
│   ├── Core/
│   │   ├── Database.php      # Database connection
│   │   ├── Router.php        # URL routing
│   │   ├── Auth.php          # Authentication
│   │   ├── Validator.php     # Input validation
│   │   └── JWTHandler.php    # JWT tokens
│   │
│   ├── Models/
│   │   ├── ProductRepository.php     # Product queries
│   │   ├── UserRepository.php        # User queries
│   │   └── TransactionRepository.php # Transaction queries
│   │
│   └── Views/
│       ├── auth/              # Auth pages
│       ├── products/          # Product pages
│       └── swagger/           # Swagger UI
│
├── database/
│   ├── database.sql          # Schema and seed data
│   ├── migrate.php           # Migration script
│   └── refresh.php           # Refresh database
│
├── tests/
│   └── ProductsControllerTest.php  # PHUnit tests
│
└── vendor/                   # Composer packages
```

## 🔐 Authentication Quick Start

### Register New User

```bash
curl -X POST http://localhost:8080/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirm": "password123"
  }'
```

Response:
```json
{
  "success": true,
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "USER"
  }
}
```

### Login

```bash
curl -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

### Use Token in Requests

```bash
curl http://localhost:8080/api/products \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
```

## 🐛 Troubleshooting

### MySQL Connection Error

**Error**: `PDOException: SQLSTATE[HY000] [2002] Connection refused`

**Solutions**:
```bash
# Check if MySQL is running
sudo systemctl status mysql

# Start MySQL if not running
sudo systemctl start mysql

# Verify credentials in .env
cat .env | grep DB_

# Test connection
mysql -u root -p -h localhost
```

### Database Not Created

**Error**: `SQLSTATE[HY000]: General error: 1030 Got error`

**Solution**:
```bash
# Recreate database
mysql -u root -p < database/database.sql

# Or manually
mysql -u root -p
mysql> DROP DATABASE IF EXISTS vending_machine;
mysql> CREATE DATABASE vending_machine;
mysql> USE vending_machine;
mysql> source database/database.sql;
```

### Port 8080 Already in Use

**Error**: `Failed to listen on localhost:8080`

**Solutions**:
```bash
# Find process using port
lsof -i :8080

# Kill the process
kill -9 <PID>

# Or use different port
php -S localhost:8081 -t public
```

### 404 Not Found

**Causes**:
- Server not running
- Wrong URL path
- Document root not set to `public/` folder

**Solution**:
```bash
# Verify server is running on correct port
php -S localhost:8080 -t public

# Check URL format
# Correct: http://localhost:8080/api/products
# Wrong: http://localhost:8080/vending-machine/api/products
```

### JWT Token Invalid or Expired

**Error**: `{"error": "Unauthorized - Invalid token"}`

**Solutions**:
1. Get new token: POST to `/api/auth/login`
2. Include in header: `Authorization: Bearer <token>`
3. Check token format (no extra quotes or spaces)
4. Check JWT_EXPIRY in .env (default 86400 seconds = 24 hours)

### Composer Error

**Error**: `Call to undefined function`

**Solution**:
```bash
# Regenerate autoloader
composer dump-autoload

# Update packages
composer update
```

### Permission Denied

**Error**: `Permission denied` when accessing files

**Solution**:
```bash
# Fix file permissions
chmod -R 755 app/
chmod -R 755 database/
chmod -R 755 public/
chmod 644 .env
```

### White Page / Blank Response

**Solutions**:
```bash
# Check error log
tail -f /var/log/apache2/error.log

# Enable debug in .env
APP_DEBUG=true
APP_ENV=development

# Check PHP errors
php -l public/index.php
```

### CORS Error in Browser Console

**Error**: `Cross-Origin Request Blocked`

**Solution**:
Update `public/swagger-spec.json` servers URL:
```json
"servers": [
  {
    "url": "http://localhost:8080",
    "description": "Development Server"
  }
]
```

Or update `.env`:
```env
CORS_ALLOWED_ORIGINS=http://localhost:8080,http://your-domain.com
```

## 📚 Complete Workflow Example

### 1. Start Server
```bash
php -S localhost:8080 -t public
```

### 2. Register User
```bash
curl -X POST http://localhost:8080/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Alice Smith",
    "email": "alice@example.com",
    "password": "secure123",
    "password_confirm": "secure123"
  }'
```

Save the returned `token`.

### 3. View Products
```bash
curl http://localhost:8080/api/products
```

### 4. Purchase Product
```bash
curl -X POST http://localhost:8080/api/products/1/purchase \
  -H "Authorization: Bearer <your_token>" \
  -H "Content-Type: application/json" \
  -d '{"quantity": 2}'
```

### 5. View Purchases
```bash
curl http://localhost:8080/api/transactions \
  -H "Authorization: Bearer <your_token>"
```

## 🔗 Quick Links

- **Main README**: See [README.md](README.md)
- **API Documentation**: See [API_REFERENCE.md](API_REFERENCE.md)
- **Interactive API Docs**: http://localhost:8080/swagger
- **Database Schema**: [database/database.sql](database/database.sql)

## 💡 Tips & Best Practices

1. **Always use HTTPS in production** - Update `API_BASE_URL` in .env
2. **Change JWT_SECRET before production** - Use `openssl rand -base64 32`
3. **Use environment-specific configs** - Create `.env.production`
4. **Regular database backups** - Backup `vending_machine` database
5. **Monitor logs** - Check application and server logs regularly
6. **Update packages** - Run `composer update` periodically

## 📞 Support

- **Issues**: Open issue on repository
- **Questions**: Email support@vendingmachine.com
- **API Help**: Check Swagger UI at http://localhost:8080/swagger
- **Database Issues**: See Troubleshooting section above

---

**Happy Coding!** 🚀
