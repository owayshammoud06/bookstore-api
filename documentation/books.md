# List & Search Books

`GET /api/books`

Returns a paginated list of books (12 per page) along with each book's author name.

## Query Parameters

| Parameter | Type    | Required | Description                              |
| --------- | ------- | -------- | ---------------------------------------- |
| `search`  | string  | No       | Filter by book title.                    |
| `page`    | integer | No       | Page number for pagination. Example: `1` |

## Example Response (`200 OK`)

```json
{
  "data": [
    {
      "id": 1,
      "name": "Nobis tempora maxime ipsa.",
      "description": "Book description...",
      "author": "Kale Ward"
    }
  ],
  "links": { "..." },
  "meta": { "..." }
}
```
