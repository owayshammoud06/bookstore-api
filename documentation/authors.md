# List & Search Authors

`GET /api/authors`

Returns a paginated list of authors (12 per page) along with their books.

## Query Parameters

| Parameter      | Type    | Required | Description                                                          |
| -------------- | ------- | -------- | -------------------------------------------------------------------- |
| `searchAuthor` | string  | No       | Filter by author name (Arabic/English letters only). Example: `Kale` |
| `page`         | integer | No       | Page number for pagination. Example: `1`                             |

## Example Response (`200 OK`)

```json
{
  "data": [
    {
      "id": 1,
      "name": "Kale Ward",
      "books": [
        {
          "id": 1,
          "name": "Nobis tempora maxime ipsa.",
          "description": "Book description..."
        }
      ]
    }
  ],
  "links": { "..." },
  "meta": { "..." }
}
```
