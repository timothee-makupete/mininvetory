# Mini Inventory SaaS — REST API Documentation

Base URL: `http://localhost:8080`

All protected endpoints require:

```
Authorization: Bearer <jwt_token>
```

Never send `company_id` in request bodies for inventory operations — it is derived from the JWT/session automatically.

---

## Authentication

### POST /api/register

**Body (JSON):**
```json
{
  "name": "Jane Doe",
  "email": "jane@acme.com",
  "password": "password123",
  "company_id": 1
}
```

**Success (201):**
```json
{
  "status": "success",
  "message": "Registration successful",
  "data": {
    "user": {
      "id": "3",
      "company_id": "1",
      "name": "Jane Doe",
      "email": "jane@acme.com",
      "created_at": "2024-06-01 12:00:00",
      "updated_at": "2024-06-01 12:00:00"
    },
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  }
}
```

### POST /api/login

**Body (JSON):**
```json
{
  "email": "alice@acme.com",
  "password": "password123"
}
```

**Success (200):**
```json
{
  "status": "success",
  "message": "Login successful",
  "data": {
    "user": { "id": "1", "company_id": "1", "name": "Alice Admin", "email": "alice@acme.com" },
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  }
}
```

JWT payload:
```json
{
  "user_id": 1,
  "company_id": 1,
  "email": "alice@acme.com"
}
```

### POST /api/logout

Requires authentication.

### GET /api/profile

Requires authentication.

---

## Companies

Tenant-scoped: users only access their own `company_id`.

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/companies | List own company |
| POST | /api/companies | Create company |
| PUT | /api/companies/{id} | Update own company |
| DELETE | /api/companies/{id} | Delete own company |

### PUT /api/companies/1

**Body:**
```json
{ "company_name": "Acme Corp Updated" }
```

---

## Inventory

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/items | List tenant items |
| POST | /api/items | Create item |
| PUT | /api/items/{id} | Update item |
| DELETE | /api/items/{id} | Delete item |

### POST /api/items

**Body:**
```json
{
  "item_name": "New Widget",
  "quantity": 42
}
```

**Success (201):**
```json
{
  "status": "success",
  "message": "Item created",
  "data": {
    "item": {
      "id": "4",
      "company_id": "1",
      "item_name": "New Widget",
      "quantity": "42",
      "created_at": "2024-06-01 12:00:00",
      "updated_at": "2024-06-01 12:00:00"
    }
  }
}
```

### Error responses

```json
{
  "status": "error",
  "message": "Validation failed",
  "errors": { "email": "The email field must contain a valid email address." }
}
```

HTTP codes: `401` Unauthorized, `403` Forbidden, `404` Not Found, `422` Validation Error.
