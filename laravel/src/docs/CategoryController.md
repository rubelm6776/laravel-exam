# CategoryController API Documentation

**Controller:** `App\Http\Controllers\API\CategoryController`

**Base URL:** `/api/category`

**Authentication:** Bearer Token required for all endpoints

---


## Endpoint Summary

| Method | Endpoint | Description |
|--------|---------|------------|
| `GET` | `/api/category` | index CategoryController |
| `POST` | `/api/category` | store CategoryController |
| `GET` | `/api/category/{id}` | show CategoryController |
| `PUT/PATCH` | `/api/category/{id}` | update CategoryController |
| `DELETE` | `/api/category/{id}` | destroy CategoryController |

---

## index

**HTTP Method:** `GET`

**Endpoint:** `/api/category`

**Request Parameters:**

| Field | Type | Required | Description |
|-------|------|---------|-------------|
| - | - | - | No parameters |

**Request Example:**

```bash
curl --location --request GET '/api/category' \
--header 'Authorization: Bearer {token}'
```

**Response Example:**

```json
{
    "status": "success",
    "data": {
        "id": 1,
        "name": "John Doe"
    }
}
```

**HTTP Response Codes:**

| Code | Description |
|------|------------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request / Validation error |
| 401 | Unauthorized |
| 404 | Not Found |
| 500 | Server Error |

**Notes:**
- This endpoint is protected.
- Use correct Bearer token.

---

## store

**HTTP Method:** `POST`

**Endpoint:** `/api/category`

**Request Parameters:**

| Field | Type | Required | Description |
|-------|------|---------|-------------|
| name | string | yes | User name |
| email | string | yes | User email |
| password | string | yes | User password |

**Request Example:**

```bash
curl --location --request POST '/api/category' \
--header 'Authorization: Bearer {token}' \
--header 'Content-Type: application/json' \
--data-raw '{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "secret"
}'
```

**Response Example:**

```json
{
    "status": "success",
    "message": "Resource saved",
    "data": {
        "id": 1
    }
}
```

**HTTP Response Codes:**

| Code | Description |
|------|------------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request / Validation error |
| 401 | Unauthorized |
| 404 | Not Found |
| 500 | Server Error |

**Notes:**
- This endpoint is protected.
- Use correct Bearer token.

---

## show

**HTTP Method:** `GET`

**Endpoint:** `/api/category/{id}`

**Request Parameters:**

| Field | Type | Required | Description |
|-------|------|---------|-------------|
| - | - | - | No parameters |

**Request Example:**

```bash
curl --location --request GET '/api/category/{id}' \
--header 'Authorization: Bearer {token}'
```

**Response Example:**

```json
{
    "status": "success",
    "data": {
        "id": 1,
        "name": "John Doe"
    }
}
```

**HTTP Response Codes:**

| Code | Description |
|------|------------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request / Validation error |
| 401 | Unauthorized |
| 404 | Not Found |
| 500 | Server Error |

**Notes:**
- This endpoint is protected.
- Use correct Bearer token.

---

## update

**HTTP Method:** `PUT/PATCH`

**Endpoint:** `/api/category/{id}`

**Request Parameters:**

| Field | Type | Required | Description |
|-------|------|---------|-------------|
| name | string | yes | User name |
| email | string | yes | User email |
| password | string | yes | User password |

**Request Example:**

```bash
curl --location --request PUT/PATCH '/api/category/{id}' \
--header 'Authorization: Bearer {token}' \
--header 'Content-Type: application/json' \
--data-raw '{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "secret"
}'
```

**Response Example:**

```json
{
    "status": "success",
    "message": "Resource saved",
    "data": {
        "id": 1
    }
}
```

**HTTP Response Codes:**

| Code | Description |
|------|------------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request / Validation error |
| 401 | Unauthorized |
| 404 | Not Found |
| 500 | Server Error |

**Notes:**
- This endpoint is protected.
- Use correct Bearer token.

---

## destroy

**HTTP Method:** `DELETE`

**Endpoint:** `/api/category/{id}`

**Request Parameters:**

| Field | Type | Required | Description |
|-------|------|---------|-------------|
| - | - | - | No parameters |

**Request Example:**

```bash
curl --location --request DELETE '/api/category/{id}' \
--header 'Authorization: Bearer {token}'
```

**Response Example:**

```json
{
    "status": "success",
    "message": "Resource deleted"
}
```

**HTTP Response Codes:**

| Code | Description |
|------|------------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request / Validation error |
| 401 | Unauthorized |
| 404 | Not Found |
| 500 | Server Error |

**Notes:**
- This endpoint is protected.
- Use correct Bearer token.

---
