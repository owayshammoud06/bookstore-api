## Quick Start

Base URL (Local): `http://127.0.0.1:8000/api`

### Required Headers

Include this header with every request to receive JSON responses:

- `Accept: application/json`

### Authentication

Protected endpoints use **Laravel Sanctum** Bearer tokens:

- `Authorization: Bearer <your_token>`

### Pagination & Search

- List endpoints return **12 items per page** along with `links` and `meta` objects.
- Navigate pages using `?page=2`.
- Search parameters accept Arabic and English letters only (no special symbols).

### Common Status Codes

| Code  | Meaning                                       |
| ----- | --------------------------------------------- |
| `200` | Request succeeded                             |
| `401` | Unauthenticated (missing or invalid token)    |
| `404` | Resource not found                            |
| `422` | Validation error (check `errors` in response) |
