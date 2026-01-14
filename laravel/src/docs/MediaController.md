# MediaController API Documentation

**Controller:** `App\Http\Controllers\API\MediaController`

**Base URL:** `/api/media`

**Authentication:** Bearer Token required for all endpoints

---


## Endpoint Summary

| Method | Endpoint | Description |
|--------|---------|------------|
| `POST` | `/api/media` | store MediaController |
| `DELETE` | `/api/media/{id}` | destroy MediaController |

---

## store

**HTTP Method:** `POST`

**Endpoint:** `/api/media`

**Request Parameters:**

| Field | Type | Required | Description |
|-------|------|---------|-------------|
| name | string | yes | User name |
| email | string | yes | User email |
| password | string | yes | User password |

**Request Example:**

```bash
curl --location --request POST '/api/media' \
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

**Endpoint:** `/api/media/{id}`

**Request Parameters:**

| Field | Type | Required | Description |
|-------|------|---------|-------------|
| - | - | - | No parameters |

**Request Example:**

```bash
curl --location --request DELETE '/api/media/{id}' \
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
