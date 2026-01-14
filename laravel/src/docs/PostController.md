# PostController API Documentation

**Controller:** `App\Http\Controllers\API\PostController`

**Base URL:** `/api/post`

**Authentication:** Bearer Token required for all endpoints

---


## Endpoint Summary

| Method | Endpoint | Description |
|--------|---------|------------|
| `GET` | `/api/post` | index PostController |
| `POST` | `/api/post` | store PostController |
| `GET` | `/api/post/{id}` | show PostController |
| `PUT/PATCH` | `/api/post/{id}` | update PostController |
| `DELETE` | `/api/post/{id}` | destroy PostController |

---

## index

**HTTP Method:** `GET`

**Endpoint:** `/api/post`

**Request Parameters:**

| Field | Type | Required | Description |
|-------|------|---------|-------------|
| - | - | - | No parameters |

**Request Example:**

```bash
curl --location --request GET '/api/post' \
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

**Endpoint:** `/api/post`

**Request Parameters:**

| Field | Type | Required | Description |
|-------|------|---------|-------------|
| name | string | yes | User name |
| email | string | yes | User email |
| password | string | yes | User password |

**Request Example:**

```bash
curl --location --request POST '/api/post' \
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

**Endpoint:** `/api/post/{id}`

**Request Parameters:**

| Field | Type | Required | Description |
|-------|------|---------|-------------|
| - | - | - | No parameters |

**Request Example:**

```bash
curl --location --request GET '/api/post/{id}' \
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

**Endpoint:** `/api/post/{id}`

**Request Parameters:**

| Field | Type | Required | Description |
|-------|------|---------|-------------|
| name | string | yes | User name |
| email | string | yes | User email |
| password | string | yes | User password |

**Request Example:**

```bash
curl --location --request PUT/PATCH '/api/post/{id}' \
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

**Endpoint:** `/api/post/{id}`

**Request Parameters:**

| Field | Type | Required | Description |
|-------|------|---------|-------------|
| - | - | - | No parameters |

**Request Example:**

```bash
curl --location --request DELETE '/api/post/{id}' \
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
