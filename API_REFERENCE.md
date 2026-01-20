# API Reference & Documentation

Complete API endpoint documentation with examples, parameters, and responses.

## 📚 Overview

**Base URL**: `http://localhost:8080`  
**API Version**: 1.0.0  
**Authentication**: JWT Bearer Token  
**Content-Type**: `application/json`

### Authentication Header Format

```
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
```

---

## 🔐 Authentication Endpoints

### 1. Register New User

**Endpoint:** `POST /api/auth/register`

**Public Access:** Yes ✓  
**Authentication:** Not required

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirm": "password123"
}
```

**Field Requirements:**
| Field | Type | Rules |
|-------|------|-------|
| name | string | Required, max 100 chars |
| email | string | Required, valid email, unique |
| password | string | Required, minimum 6 chars |
| password_confirm | string | Required, must match password |

**Success Response (201 Created):**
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

**Error Responses:**

401 Bad Request - Validation Error:
```json
{
  "error": "Passwords do not match"
}
```

Possible errors:
- `Name is required`
- `Name must not exceed 100 characters`
- `Valid email is required`
- `Password must be at least 6 characters`
- `Passwords do not match`
- `Email already exists`

**cURL Example:**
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

---

### 2. Login User

**Endpoint:** `POST /api/auth/login`

**Public Access:** Yes ✓  
**Authentication:** Not required

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Field Requirements:**
| Field | Type | Rules |
|-------|------|-------|
| email | string | Required, valid email |
| password | string | Required |

**Success Response (200 OK):**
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

**Error Response (401 Unauthorized):**
```json
{
  "error": "Invalid credentials"
}
```

**cURL Example:**
```bash
curl -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

---

## 📦 Products Endpoints

### 3. Get All Products

**Endpoint:** `GET /api/products`

**Public Access:** Yes ✓  
**Authentication:** Not required

**Query Parameters:**
| Parameter | Type | Default | Options |
|-----------|------|---------|---------|
| page | integer | 1 | 1-999 |
| per_page | integer | 10 | 1-100 |
| sort | string | id | id, name, price |
| order | string | ASC | ASC, DESC |

**Example URL:**
```
GET /api/products?page=1&per_page=10&sort=price&order=DESC
```

**Success Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Coke",
      "price": 3.99,
      "quantity_available": 50
    },
    {
      "id": 2,
      "name": "Pepsi",
      "price": 6.89,
      "quantity_available": 50
    },
    {
      "id": 3,
      "name": "Water",
      "price": 0.50,
      "quantity_available": 100
    }
  ],
  "pagination": {
    "page": 1,
    "per_page": 10,
    "total": 3,
    "total_pages": 1
  }
}
```

**cURL Example:**
```bash
curl "http://localhost:8080/api/products?page=1&per_page=10&sort=price&order=DESC"
```

---

### 4. Get Single Product

**Endpoint:** `GET /api/products/{productId}`

**Public Access:** Yes ✓  
**Authentication:** Not required

**URL Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| productId | integer | Yes | Product ID (1, 2, 3...) |

**Example URL:**
```
GET /api/products/1
```

**Success Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Coke",
    "price": 3.99,
    "quantity_available": 50
  }
}
```

**Error Response (404 Not Found):**
```json
{
  "error": "Product not found"
}
```

**cURL Example:**
```bash
curl http://localhost:8080/api/products/1
```

---

### 5. Create Product

**Endpoint:** `POST /api/products`

**Public Access:** No ✗  
**Authentication:** Required ✓  
**Required Role:** ADMIN

**Request Body:**
```json
{
  "name": "Sprite",
  "price": 3.99,
  "quantity_available": 75
}
```

**Field Requirements:**
| Field | Type | Rules |
|-------|------|-------|
| name | string | Required, max 100 chars |
| price | number | Required, > 0 |
| quantity_available | integer | Required, >= 0 |

**Success Response (201 Created):**
```json
{
  "success": true,
  "message": "Product created successfully",
  "data": {
    "id": 4,
    "name": "Sprite",
    "price": 3.99,
    "quantity_available": 75
  }
}
```

**Error Response (401 Unauthorized):**
```json
{
  "error": "Unauthorized"
}
```

**Error Response (403 Forbidden):**
```json
{
  "error": "Admin access required"
}
```

**Error Response (400 Bad Request):**
```json
{
  "error": "Product name is required"
}
```

**cURL Example:**
```bash
curl -X POST http://localhost:8080/api/products \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer your_token_here" \
  -d '{
    "name": "Sprite",
    "price": 3.99,
    "quantity_available": 75
  }'
```

---

### 6. Update Product

**Endpoint:** `PUT /api/products/{productId}`

**Public Access:** No ✗  
**Authentication:** Required ✓  
**Required Role:** ADMIN

**URL Parameters:**
| Parameter | Type | Required |
|-----------|------|----------|
| productId | integer | Yes |

**Request Body:**
```json
{
  "name": "Sprite Updated",
  "price": 4.49,
  "quantity_available": 60
}
```

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Product updated successfully",
  "data": {
    "id": 4,
    "name": "Sprite Updated",
    "price": 4.49,
    "quantity_available": 60
  }
}
```

**Error Response (404 Not Found):**
```json
{
  "error": "Product not found"
}
```

**cURL Example:**
```bash
curl -X PUT http://localhost:8080/api/products/4 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer your_token_here" \
  -d '{
    "name": "Sprite Updated",
    "price": 4.49,
    "quantity_available": 60
  }'
```

---

### 7. Delete Product

**Endpoint:** `DELETE /api/products/{productId}`

**Public Access:** No ✗  
**Authentication:** Required ✓  
**Required Role:** ADMIN

**URL Parameters:**
| Parameter | Type | Required |
|-----------|------|----------|
| productId | integer | Yes |

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Product deleted successfully"
}
```

**Error Response (404 Not Found):**
```json
{
  "error": "Product not found"
}
```

**cURL Example:**
```bash
curl -X DELETE http://localhost:8080/api/products/4 \
  -H "Authorization: Bearer your_token_here"
```

---

### 8. Purchase Product

**Endpoint:** `POST /api/products/{productId}/purchase`

**Public Access:** No ✗  
**Authentication:** Required ✓  
**Required Role:** USER or ADMIN

**URL Parameters:**
| Parameter | Type | Required |
|-----------|------|----------|
| productId | integer | Yes |

**Request Body:**
```json
{
  "quantity": 2
}
```

**Field Requirements:**
| Field | Type | Rules |
|-------|------|-------|
| quantity | integer | Required, >= 1 |

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Purchase successful",
  "transaction": {
    "id": 1,
    "user_id": 1,
    "product_id": 1,
    "quantity": 2,
    "total_price": 7.98,
    "created_at": "2026-01-20T05:15:28+00:00"
  }
}
```

**Error Response (400 Bad Request):**
```json
{
  "error": "Insufficient quantity available"
}
```

**Error Response (404 Not Found):**
```json
{
  "error": "Product not found"
}
```

**cURL Example:**
```bash
curl -X POST http://localhost:8080/api/products/1/purchase \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer your_token_here" \
  -d '{"quantity": 2}'
```

---

## 💳 Transactions Endpoints

### 9. Get User Transactions

**Endpoint:** `GET /api/transactions`

**Public Access:** No ✗  
**Authentication:** Required ✓  
**Required Role:** USER or ADMIN (sees own transactions)

**Query Parameters:**
| Parameter | Type | Default |
|-----------|------|---------|
| page | integer | 1 |
| per_page | integer | 10 |

**Success Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "product_id": 1,
      "product_name": "Coke",
      "quantity": 2,
      "total_price": 7.98,
      "created_at": "2026-01-20T05:15:28+00:00"
    },
    {
      "id": 2,
      "user_id": 1,
      "product_id": 3,
      "product_name": "Water",
      "quantity": 1,
      "total_price": 0.50,
      "created_at": "2026-01-20T06:20:15+00:00"
    }
  ],
  "pagination": {
    "page": 1,
    "per_page": 10,
    "total": 2,
    "total_pages": 1
  }
}
```

**cURL Example:**
```bash
curl "http://localhost:8080/api/transactions?page=1&per_page=10" \
  -H "Authorization: Bearer your_token_here"
```

---

### 10. Get Transaction Details

**Endpoint:** `GET /api/transactions/{transactionId}`

**Public Access:** No ✗  
**Authentication:** Required ✓  
**Required Role:** USER or ADMIN (sees own transaction)

**URL Parameters:**
| Parameter | Type | Required |
|-----------|------|----------|
| transactionId | integer | Yes |

**Success Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "user_id": 1,
    "product_id": 1,
    "product_name": "Coke",
    "quantity": 2,
    "total_price": 7.98,
    "created_at": "2026-01-20T05:15:28+00:00"
  }
}
```

**Error Response (404 Not Found):**
```json
{
  "error": "Transaction not found"
}
```

**cURL Example:**
```bash
curl http://localhost:8080/api/transactions/1 \
  -H "Authorization: Bearer your_token_here"
```

---

## 📊 HTTP Status Codes

| Code | Meaning | Example |
|------|---------|---------|
| 200 | OK | Request succeeded |
| 201 | Created | Resource created |
| 400 | Bad Request | Invalid data |
| 401 | Unauthorized | Missing/invalid token |
| 403 | Forbidden | Insufficient permissions |
| 404 | Not Found | Resource doesn't exist |
| 500 | Server Error | Internal error |

---

## 👥 User Roles

### USER Role
- ✓ View all products
- ✓ Purchase products
- ✓ View own transactions
- ✗ Cannot manage products
- ✗ Cannot create/update products

### ADMIN Role
- ✓ View all products
- ✓ Create products
- ✓ Update products
- ✓ Delete products
- ✓ Purchase products
- ✓ View all transactions
- ✓ Full API access

---

## 🔄 Complete Workflow Example

### Step 1: Register User

```bash
REGISTER=$(curl -s -X POST http://localhost:8080/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Alice Smith",
    "email": "alice@example.com",
    "password": "secure123",
    "password_confirm": "secure123"
  }')

echo $REGISTER | jq .
```

### Step 2: Extract Token

```bash
TOKEN=$(echo $REGISTER | jq -r '.token')
echo "Token: $TOKEN"
```

### Step 3: View Products

```bash
curl http://localhost:8080/api/products | jq .
```

### Step 4: Purchase Product

```bash
curl -X POST http://localhost:8080/api/products/1/purchase \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{"quantity": 2}' | jq .
```

### Step 5: View Transactions

```bash
curl http://localhost:8080/api/transactions \
  -H "Authorization: Bearer $TOKEN" | jq .
```

---

## 🔒 Security Notes

1. **Always use HTTPS in production**
2. **Never expose tokens in URLs**
3. **Store tokens securely (httpOnly cookies or localStorage)**
4. **Rotate secrets regularly**
5. **Validate all input on server side**
6. **Use CORS headers properly**
7. **Keep dependencies updated**

---

## 🛠️ Response Format

All responses follow this format:

**Success (2xx):**
```json
{
  "success": true,
  "data": {...},
  "message": "Optional message",
  "pagination": {...}
}
```

**Error (4xx, 5xx):**
```json
{
  "error": "Error message"
}
```

---

## 💾 Pagination

Paginated endpoints return:
```json
{
  "pagination": {
    "page": 1,
    "per_page": 10,
    "total": 25,
    "total_pages": 3
  }
}
```

**Calculate next page:**
```
nextPage = page + 1
hasMore = page < total_pages
```

---

## 📞 Need Help?

- **Interactive Docs**: http://localhost:8080/swagger
- **Installation Guide**: See [INSTALL_AND_RUN.md](INSTALL_AND_RUN.md)
- **Issues**: Open issue on repository
- **Support**: support@vendingmachine.com

---

**Last Updated:** January 2026  
**API Version:** 1.0.0
