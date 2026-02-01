# API Documentation - Growup Agro

## Table of Contents

- [Introduction](#introduction)
- [Authentication](#authentication)
- [Base URL](#base-url)
- [Response Format](#response-format)
- [Error Handling](#error-handling)
- [Rate Limiting](#rate-limiting)
- [Endpoints](#endpoints)
  - [Authentication](#authentication-endpoints)
  - [Projects](#projects)
  - [Investments](#investments)
  - [Products](#products)
  - [Orders](#orders)
  - [Wallet](#wallet)

---

## Introduction

The Growup Agro API provides programmatic access to the platform's core functionality. This RESTful API uses standard HTTP methods and returns JSON responses.

### API Version

Current Version: `v1`

### API Status

All systems operational ✅

---

## Authentication

### API Token Authentication

The API uses Laravel Sanctum for authentication. Include your API token in the Authorization header:

```http
Authorization: Bearer YOUR_API_TOKEN
```

### Obtaining an API Token

**Endpoint:** `POST /api/login`

**Request:**
```json
{
    "email": "user@example.com",
    "password": "your_password"
}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "user@example.com"
        },
        "token": "1|abcdef123456..."
    },
    "message": "Login successful"
}
```

### Revoking Token

**Endpoint:** `POST /api/logout`

**Headers:**
```http
Authorization: Bearer YOUR_API_TOKEN
```

**Response:**
```json
{
    "success": true,
    "message": "Logged out successfully"
}
```

---

## Base URL

**Development:**
```
http://localhost:8000/api
```

**Production:**
```
https://api.growupagro.com/api
```

All API endpoints should be prefixed with `/api/v1`

---

## Response Format

### Success Response

```json
{
    "success": true,
    "data": {
        // Response data
    },
    "message": "Operation successful",
    "meta": {
        "current_page": 1,
        "last_page": 5,
        "per_page": 20,
        "total": 100
    }
}
```

### Error Response

```json
{
    "success": false,
    "message": "Error message",
    "errors": {
        "field_name": [
            "Validation error message"
        ]
    }
}
```

---

## Error Handling

### HTTP Status Codes

| Code | Description |
|------|-------------|
| 200  | OK - Request successful |
| 201  | Created - Resource created successfully |
| 400  | Bad Request - Invalid request |
| 401  | Unauthorized - Authentication required |
| 403  | Forbidden - Insufficient permissions |
| 404  | Not Found - Resource not found |
| 422  | Unprocessable Entity - Validation failed |
| 429  | Too Many Requests - Rate limit exceeded |
| 500  | Internal Server Error - Server error |

### Error Response Example

```json
{
    "success": false,
    "message": "Validation failed",
    "errors": {
        "email": [
            "The email field is required.",
            "The email must be a valid email address."
        ],
        "amount": [
            "The amount must be at least 100."
        ]
    }
}
```

---

## Rate Limiting

API requests are limited to:
- **Authenticated requests:** 60 requests per minute
- **Unauthenticated requests:** 30 requests per minute

Rate limit headers are included in all responses:

```http
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
X-RateLimit-Reset: 1640000000
```

When rate limit is exceeded:

```json
{
    "success": false,
    "message": "Too many requests. Please try again later.",
    "retry_after": 60
}
```

---

## Endpoints

---

## Authentication Endpoints

### Register User

Create a new user account.

**Endpoint:** `POST /api/register`

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "SecurePass123!",
    "password_confirmation": "SecurePass123!",
    "phone": "+8801712345678"
}
```

**Validation Rules:**
- `name`: required, string, max 255 characters
- `email`: required, valid email, unique
- `password`: required, min 8 characters, confirmed
- `phone`: required, valid phone number

**Response:** `201 Created`
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "phone": "+8801712345678",
            "created_at": "2026-02-01T10:30:00.000000Z"
        },
        "token": "1|abcdef123456..."
    },
    "message": "Registration successful"
}
```

### Login

Authenticate and receive API token.

**Endpoint:** `POST /api/login`

**Request Body:**
```json
{
    "email": "john@example.com",
    "password": "SecurePass123!"
}
```

**Response:** `200 OK`
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com"
        },
        "token": "1|abcdef123456..."
    },
    "message": "Login successful"
}
```

### Logout

Revoke current API token.

**Endpoint:** `POST /api/logout`

**Headers:** `Authorization: Bearer {token}`

**Response:** `200 OK`
```json
{
    "success": true,
    "message": "Logged out successfully"
}
```

### Forgot Password

Request password reset link.

**Endpoint:** `POST /api/password/forgot`

**Request Body:**
```json
{
    "email": "john@example.com"
}
```

**Response:** `200 OK`
```json
{
    "success": true,
    "message": "Password reset link sent to your email"
}
```

---

## Projects

### List All Projects

Get a paginated list of all active projects.

**Endpoint:** `GET /api/projects`

**Headers:** `Authorization: Bearer {token}`

**Query Parameters:**
- `page` (optional): Page number (default: 1)
- `per_page` (optional): Items per page (default: 20, max: 100)
- `category_id` (optional): Filter by category
- `status` (optional): Filter by status (active, completed, upcoming)
- `search` (optional): Search in project name/description

**Example Request:**
```http
GET /api/projects?page=1&per_page=10&status=active
```

**Response:** `200 OK`
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Organic Vegetable Farm Project",
            "slug": "organic-vegetable-farm-project",
            "description": "Investment in organic vegetable farming...",
            "target_amount": 1000000,
            "raised_amount": 750000,
            "minimum_investment": 10000,
            "expected_return": 15.5,
            "duration_months": 12,
            "status": "active",
            "category": {
                "id": 1,
                "name": "Agriculture"
            },
            "images": [
                "https://example.com/storage/projects/image1.jpg"
            ],
            "start_date": "2026-01-01",
            "end_date": "2026-12-31",
            "created_at": "2026-01-01T00:00:00.000000Z"
        }
    ],
    "meta": {
        "current_page": 1,
        "last_page": 5,
        "per_page": 10,
        "total": 50
    }
}
```

### Get Project Details

Get detailed information about a specific project.

**Endpoint:** `GET /api/projects/{id}`

**Headers:** `Authorization: Bearer {token}`

**Path Parameters:**
- `id`: Project ID or slug

**Response:** `200 OK`
```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Organic Vegetable Farm Project",
        "slug": "organic-vegetable-farm-project",
        "description": "Detailed description...",
        "target_amount": 1000000,
        "raised_amount": 750000,
        "minimum_investment": 10000,
        "maximum_investment": 100000,
        "expected_return": 15.5,
        "duration_months": 12,
        "status": "active",
        "category": {
            "id": 1,
            "name": "Agriculture",
            "slug": "agriculture"
        },
        "business_type": {
            "id": 1,
            "name": "Farming"
        },
        "images": [
            "https://example.com/storage/projects/image1.jpg",
            "https://example.com/storage/projects/image2.jpg"
        ],
        "documents": [
            {
                "name": "Project Proposal",
                "url": "https://example.com/storage/documents/proposal.pdf"
            }
        ],
        "investors_count": 75,
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "created_at": "2026-01-01T00:00:00.000000Z",
        "updated_at": "2026-01-15T00:00:00.000000Z"
    }
}
```

### Get Project Investors

Get list of investors for a specific project.

**Endpoint:** `GET /api/projects/{id}/investors`

**Headers:** `Authorization: Bearer {token}`

**Permissions:** Admin only

**Response:** `200 OK`
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "investment_amount": 50000,
            "investment_date": "2026-01-15T10:30:00.000000Z"
        }
    ]
}
```

---

## Investments

### Create Investment

Make an investment in a project.

**Endpoint:** `POST /api/investments`

**Headers:** `Authorization: Bearer {token}`

**Request Body:**
```json
{
    "project_id": 1,
    "amount": 50000,
    "payment_method": "wallet"
}
```

**Validation Rules:**
- `project_id`: required, exists in projects
- `amount`: required, numeric, min: project minimum, max: project maximum
- `payment_method`: required, in: wallet, bank_transfer, online

**Response:** `201 Created`
```json
{
    "success": true,
    "data": {
        "investment_id": 123,
        "project": {
            "id": 1,
            "name": "Organic Vegetable Farm Project"
        },
        "amount": 50000,
        "expected_return": 7750,
        "status": "pending",
        "payment_method": "wallet",
        "created_at": "2026-02-01T10:30:00.000000Z"
    },
    "message": "Investment created successfully. Awaiting confirmation."
}
```

### Get User Investments

Get all investments made by authenticated user.

**Endpoint:** `GET /api/investments`

**Headers:** `Authorization: Bearer {token}`

**Query Parameters:**
- `status` (optional): Filter by status (pending, approved, completed, cancelled)
- `page` (optional): Page number

**Response:** `200 OK`
```json
{
    "success": true,
    "data": [
        {
            "id": 123,
            "project": {
                "id": 1,
                "name": "Organic Vegetable Farm Project",
                "slug": "organic-vegetable-farm-project"
            },
            "amount": 50000,
            "expected_return": 7750,
            "status": "approved",
            "payment_method": "wallet",
            "certificate_url": "https://example.com/certificates/123",
            "invested_at": "2026-01-15T10:30:00.000000Z"
        }
    ],
    "meta": {
        "current_page": 1,
        "total": 5
    }
}
```

### Get Investment Details

Get details of a specific investment.

**Endpoint:** `GET /api/investments/{id}`

**Headers:** `Authorization: Bearer {token}`

**Response:** `200 OK`
```json
{
    "success": true,
    "data": {
        "id": 123,
        "project": {
            "id": 1,
            "name": "Organic Vegetable Farm Project"
        },
        "amount": 50000,
        "expected_return": 7750,
        "actual_return": null,
        "status": "approved",
        "payment_method": "wallet",
        "certificate": {
            "id": 456,
            "certificate_number": "CERT-2026-001",
            "url": "https://example.com/certificates/456",
            "issued_at": "2026-01-16T00:00:00.000000Z"
        },
        "invested_at": "2026-01-15T10:30:00.000000Z",
        "maturity_date": "2027-01-15"
    }
}
```

---

## Products

### List All Products

Get paginated list of products.

**Endpoint:** `GET /api/products`

**Query Parameters:**
- `page` (optional): Page number
- `per_page` (optional): Items per page
- `category_id` (optional): Filter by category
- `brand_id` (optional): Filter by brand
- `search` (optional): Search query
- `min_price` (optional): Minimum price
- `max_price` (optional): Maximum price

**Response:** `200 OK`
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Organic Fertilizer",
            "slug": "organic-fertilizer",
            "description": "Premium organic fertilizer...",
            "price": 500,
            "discount_price": 450,
            "stock_quantity": 100,
            "category": {
                "id": 1,
                "name": "Fertilizers"
            },
            "brand": {
                "id": 1,
                "name": "GrowUp"
            },
            "images": [
                "https://example.com/storage/products/product1.jpg"
            ],
            "rating": 4.5,
            "reviews_count": 25
        }
    ],
    "meta": {
        "current_page": 1,
        "total": 100
    }
}
```

### Get Product Details

**Endpoint:** `GET /api/products/{id}`

**Response:** `200 OK`
```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Organic Fertilizer",
        "slug": "organic-fertilizer",
        "description": "Detailed description...",
        "price": 500,
        "discount_price": 450,
        "stock_quantity": 100,
        "category": {
            "id": 1,
            "name": "Fertilizers",
            "slug": "fertilizers"
        },
        "brand": {
            "id": 1,
            "name": "GrowUp",
            "logo": "https://example.com/brands/logo.png"
        },
        "images": [
            "https://example.com/storage/products/product1.jpg",
            "https://example.com/storage/products/product2.jpg"
        ],
        "specifications": {
            "weight": "5kg",
            "organic": true,
            "npk_ratio": "10-10-10"
        },
        "rating": 4.5,
        "reviews_count": 25
    }
}
```

---

## Orders

### Create Order

Place a new product order.

**Endpoint:** `POST /api/orders`

**Headers:** `Authorization: Bearer {token}`

**Request Body:**
```json
{
    "items": [
        {
            "product_id": 1,
            "quantity": 2
        },
        {
            "product_id": 3,
            "quantity": 1
        }
    ],
    "shipping_address": {
        "name": "John Doe",
        "phone": "+8801712345678",
        "address": "123 Street Name",
        "city": "Dhaka",
        "district": "Dhaka",
        "postal_code": "1000"
    },
    "payment_method": "online"
}
```

**Response:** `201 Created`
```json
{
    "success": true,
    "data": {
        "order_id": 1001,
        "order_number": "ORD-2026-001001",
        "items": [
            {
                "product": "Organic Fertilizer",
                "quantity": 2,
                "price": 450,
                "subtotal": 900
            }
        ],
        "subtotal": 900,
        "shipping_cost": 100,
        "total": 1000,
        "status": "pending",
        "payment_method": "online",
        "payment_url": "https://payment.gateway.com/pay/xyz123",
        "created_at": "2026-02-01T10:30:00.000000Z"
    },
    "message": "Order placed successfully"
}
```

### Get User Orders

**Endpoint:** `GET /api/orders`

**Headers:** `Authorization: Bearer {token}`

**Query Parameters:**
- `status` (optional): Filter by status

**Response:** `200 OK`
```json
{
    "success": true,
    "data": [
        {
            "id": 1001,
            "order_number": "ORD-2026-001001",
            "total": 1000,
            "status": "completed",
            "items_count": 2,
            "ordered_at": "2026-02-01T10:30:00.000000Z"
        }
    ]
}
```

### Get Order Details

**Endpoint:** `GET /api/orders/{id}`

**Headers:** `Authorization: Bearer {token}`

**Response:** `200 OK`
```json
{
    "success": true,
    "data": {
        "id": 1001,
        "order_number": "ORD-2026-001001",
        "items": [
            {
                "product": {
                    "id": 1,
                    "name": "Organic Fertilizer",
                    "image": "https://example.com/products/1.jpg"
                },
                "quantity": 2,
                "price": 450,
                "subtotal": 900
            }
        ],
        "subtotal": 900,
        "shipping_cost": 100,
        "total": 1000,
        "status": "completed",
        "payment_method": "online",
        "payment_status": "paid",
        "shipping_address": {
            "name": "John Doe",
            "phone": "+8801712345678",
            "address": "123 Street Name",
            "city": "Dhaka"
        },
        "ordered_at": "2026-02-01T10:30:00.000000Z",
        "delivered_at": "2026-02-05T14:20:00.000000Z"
    }
}
```

---

## Wallet

### Get Wallet Balance

**Endpoint:** `GET /api/wallet`

**Headers:** `Authorization: Bearer {token}`

**Response:** `200 OK`
```json
{
    "success": true,
    "data": {
        "balance": 50000,
        "currency": "BDT",
        "last_transaction": {
            "type": "credit",
            "amount": 10000,
            "description": "Deposit",
            "date": "2026-01-30T10:00:00.000000Z"
        }
    }
}
```

### Request Deposit

**Endpoint:** `POST /api/wallet/deposit`

**Headers:** `Authorization: Bearer {token}`

**Request Body:**
```json
{
    "amount": 10000,
    "payment_method": "bank_transfer",
    "note": "Deposit for investment"
}
```

**Response:** `201 Created`
```json
{
    "success": true,
    "data": {
        "request_id": 123,
        "amount": 10000,
        "status": "pending",
        "payment_instructions": "Please transfer to account: 1234567890",
        "created_at": "2026-02-01T10:30:00.000000Z"
    },
    "message": "Deposit request created. Awaiting admin approval."
}
```

### Request Withdrawal

**Endpoint:** `POST /api/wallet/withdraw`

**Headers:** `Authorization: Bearer {token}`

**Request Body:**
```json
{
    "amount": 5000,
    "bank_account": {
        "bank_name": "ABC Bank",
        "account_number": "1234567890",
        "account_holder": "John Doe"
    }
}
```

**Response:** `201 Created`
```json
{
    "success": true,
    "data": {
        "request_id": 124,
        "amount": 5000,
        "status": "pending",
        "created_at": "2026-02-01T10:30:00.000000Z"
    },
    "message": "Withdrawal request submitted successfully."
}
```

### Get Transaction History

**Endpoint:** `GET /api/wallet/transactions`

**Headers:** `Authorization: Bearer {token}`

**Query Parameters:**
- `type` (optional): credit or debit
- `page` (optional): Page number

**Response:** `200 OK`
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "type": "credit",
            "amount": 10000,
            "description": "Deposit approved",
            "balance_after": 60000,
            "created_at": "2026-01-30T10:00:00.000000Z"
        },
        {
            "id": 2,
            "type": "debit",
            "amount": 50000,
            "description": "Investment in Project X",
            "balance_after": 10000,
            "created_at": "2026-01-28T15:30:00.000000Z"
        }
    ],
    "meta": {
        "current_page": 1,
        "total": 20
    }
}
```

---

## Webhooks

### Payment Webhook

Receive payment gateway notifications.

**Endpoint:** `POST /api/webhooks/payment`

**Headers:**
```http
X-Webhook-Signature: signature_from_gateway
```

**Request Body:**
```json
{
    "order_id": "ORD-2026-001001",
    "transaction_id": "TXN123456",
    "status": "success",
    "amount": 1000,
    "timestamp": "2026-02-01T10:30:00.000000Z"
}
```

---

## Testing

### Sandbox Environment

**Base URL:** `https://sandbox.growupagro.com/api`

### Test Credentials

**Test User:**
- Email: `test@growupagro.com`
- Password: `TestPassword123!`

**Test Cards:**
- Visa: `4111111111111111`
- MasterCard: `5555555555554444`

---

## Support

For API support:
- Email: api-support@growupagro.com
- Documentation: https://docs.growupagro.com
- Status Page: https://status.growupagro.com

---

## Changelog

### Version 1.0.0 (2026-02-01)
- Initial API release
- Authentication endpoints
- Projects CRUD
- Investment management
- E-commerce functionality
- Wallet system

---

**Last Updated:** February 1, 2026
