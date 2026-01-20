# Vending Machine API

A modern RESTful API for a vending machine system built with PHP 8+, JWT authentication, and comprehensive API documentation.

## 📋 Features

- ✅ **RESTful API** - Complete REST API with proper HTTP methods
- ✅ **JWT Authentication** - Secure token-based authentication
- ✅ **Product Management** - CRUD operations for products
- ✅ **Transaction Tracking** - Complete purchase history
- ✅ **Role-Based Access** - ADMIN and USER roles
- ✅ **Interactive API Docs** - Swagger/OpenAPI documentation
- ✅ **Test Suite** - PHPUnit tests included
- ✅ **Environment Configuration** - .env file support

## 🚀 Quick Start

### Prerequisites

- PHP 8.0+
- MySQL 5.7+
- Composer
- Git

### Installation

```bash
# 1. Clone repository
git clone <repository-url>
cd vending-machine

# 2. Install dependencies
composer install

# 3. Configure environment (comes with .env already)
nano .env  # Edit with your MySQL credentials

# 4. Create database
mysql -u root -p < database/database.sql

# 5. Start server
php -S localhost:8080 -t public

# 6. Open in browser
# http://localhost:8080/swagger
```

## 📖 Documentation

Two comprehensive documentation files are included:

1. **INSTALL_AND_RUN.md** - Complete installation, setup, running, and testing guide
2. **API_REFERENCE.md** - Complete API endpoint documentation with examples

## 🌐 Accessing the Application

Once running, access:

- **Main Site**: http://localhost:8080
- **Swagger UI**: http://localhost:8080/swagger
- **API Base**: http://localhost:8080/api

## 🔐 Quick Authentication Example

```bash
# Register
curl -X POST http://localhost:8080/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirm": "password123"
  }'

# Login
curl -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'

# Use token in requests
curl http://localhost:8080/api/products/1/purchase \
  -H "Authorization: Bearer <your_token_here>" \
  -H "Content-Type: application/json" \
  -d '{"quantity": 1}'
```

## 📁 Project Structure

```
vending-machine/
├── .env                    # Environment variables (EDIT THIS)
├── public/                 # Web root
│   ├── index.php
│   └── swagger-spec.json
├── app/
│   ├── Controllers/        # API handlers
│   ├── Core/              # Core framework
│   ├── Models/            # Database models
│   └── Views/             # HTML templates
├── database/
│   └── database.sql       # Database schema
├── tests/                 # PHUnit tests
├── vendor/                # Composer packages
├── README.md              # This file
├── INSTALL_AND_RUN.md     # Installation guide
└── API_REFERENCE.md       # API documentation
```

## 🧪 Running Tests

```bash
# Run all tests
vendor/bin/phpunit

# Run with verbose output
vendor/bin/phpunit --verbose

# Run with coverage
vendor/bin/phpunit --coverage-html coverage/
```

## 📝 .env Configuration

The `.env` file contains all configuration:

```env
# Database
DB_HOST=localhost
DB_USER=root
DB_PASS=your_password
DB_NAME=vending_machine
DB_PORT=3306

# JWT
JWT_SECRET=your_secret_key
JWT_ALGORITHM=HS256
JWT_EXPIRY=86400

# Server
SERVER_HOST=localhost
SERVER_PORT=8080
APP_ENV=development
APP_DEBUG=true

# API
API_BASE_URL=http://localhost:8080
API_VERSION=1.0.0
```

**⚠️ Important**: Update `JWT_SECRET` with a secure value before production!

```bash
openssl rand -base64 32
```

## 🔌 API Endpoints Overview

### Authentication (Public)
- `POST /api/auth/register` - Register new user
- `POST /api/auth/login` - Login user

### Products (Public - read only, authenticated for modifications)
- `GET /api/products` - List products
- `GET /api/products/{id}` - Get product
- `POST /api/products` - Create (admin)
- `PUT /api/products/{id}` - Update (admin)
- `DELETE /api/products/{id}` - Delete (admin)
- `POST /api/products/{id}/purchase` - Purchase (authenticated)

### Transactions (Authenticated)
- `GET /api/transactions` - List user transactions
- `GET /api/transactions/{id}` - Get transaction

## 🧠 Architecture

The application follows MVC pattern:

- **Controllers** (`app/Controllers/`) - HTTP request handlers
- **Models** (`app/Models/`) - Database access layer
- **Core** (`app/Core/`) - Framework utilities (Router, Database, Auth, Validator)
- **Views** (`app/Views/`) - HTML templates

## 🔒 Security Features

- ✅ JWT token-based authentication
- ✅ Password hashing with bcrypt
- ✅ Input validation on all endpoints
- ✅ Role-based access control (RBAC)
- ✅ CORS support
- ✅ Environment variable protection

## 🐛 Troubleshooting

**Database Connection Error?**
- Check MySQL is running
- Verify `.env` credentials
- Run `mysql -u root -p < database/database.sql`

**Port Already in Use?**
- Use different port: `php -S localhost:8081 -t public`
- Or kill process: `lsof -i :8080 | kill -9 <PID>`

**API Returns 401 Unauthorized?**
- Register/login first to get token
- Include token in `Authorization: Bearer <token>` header

For more help, see **INSTALL_AND_RUN.md** Troubleshooting section.

## 📚 Full Documentation

See the complete guides:
- [INSTALL_AND_RUN.md](INSTALL_AND_RUN.md) - Installation, setup, running, testing
- [API_REFERENCE.md](API_REFERENCE.md) - Full API documentation with all endpoints

## 🤝 Contributing

1. Create feature branch: `git checkout -b feature/name`
2. Commit changes: `git commit -am 'Add feature'`
3. Write tests for new features
4. Push to branch: `git push origin feature/name`
5. Submit pull request

## 📄 License

MIT License - See LICENSE file

## 📞 Support

- Open an issue in the repository
- Email: support@vendingmachine.com
- Check Swagger UI: http://localhost:8080/swagger

---

**Version**: 1.0.0  
**Last Updated**: January 2026  
**Built with**: PHP 8+, MySQL, JWT, Swagger/OpenAPI
