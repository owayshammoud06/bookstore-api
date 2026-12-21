import json
import time
import urllib.parse
import urllib.request
from pathlib import Path

CATEGORIES = {
    "Software Engineering": "software_engineering",
    "Databases": "databases",
    "Algorithms": "algorithms",
    "Networks": "computer_networks",
    "AI & Data": "artificial_intelligence",
    "Cybersecurity": "computer_security",
}

BOOKS_PER_CATEGORY = 5
DELAY_SECONDS = 0.8
HEADERS = {"User-Agent": "UniversityBookstoreProject/1.0 (student-seeder)"}

COVERS_DIR = Path("storage/app/public/books")
OUTPUT_JSON = Path("database/seeders/data/books.json")


def fetch_bytes(url: str, timeout: int = 15) -> bytes | None:
    req = urllib.request.Request(url, headers=HEADERS)
    try:
        with urllib.request.urlopen(req, timeout=timeout) as resp:
            return resp.read()
    except Exception as e:
        print(f"  [!] Failed to fetch URL ({e}) — skipped safely.")
        return None


def fetch_json(url: str) -> dict | None:
    raw = fetch_bytes(url)
    if not raw:
        return None
    try:
        return json.loads(raw.decode("utf-8"))
    except Exception:
        return None


def get_description(work_key: str, fallback_title: str, category: str) -> str:
    url = f"https://openlibrary.org{work_key}.json"
    data = fetch_json(url)
    time.sleep(DELAY_SECONDS)

    if data and "description" in data:
        desc = data["description"]
        if isinstance(desc, dict):
            desc = desc.get("value", "")
        if isinstance(desc, str) and desc.strip():
            return desc.strip()[:1000]

    return f"A practical and comprehensive reference book on {category}: {fallback_title}."


def main():
    COVERS_DIR.mkdir(parents=True, exist_ok=True)
    OUTPUT_JSON.parent.mkdir(parents=True, exist_ok=True)

    books_data = []
    seen_pairs = set()
    counter = 1

    for category_name, subject_slug in CATEGORIES.items():
        print(f"\n==> Fetching category: {category_name} ...")
        query = urllib.parse.urlencode({
            "subject": subject_slug,
            "limit": BOOKS_PER_CATEGORY + 5,
            "fields": "key,title,author_name,cover_i",
        })
        search_url = f"https://openlibrary.org/search.json?{query}"
        result = fetch_json(search_url)
        time.sleep(DELAY_SECONDS)

        if not result or not result.get("docs"):
            print(f"  [!] No results found for category: {category_name}")
            continue

        added_for_cat = 0
        for doc in result["docs"]:
            if added_for_cat >= BOOKS_PER_CATEGORY:
                break

            title = (doc.get("title") or "").strip()
            authors = doc.get("author_name") or []
            author = authors[0].strip() if authors else "Unknown Author"
            work_key = doc.get("key")
            cover_id = doc.get("cover_i")

            if not title or not work_key:
                continue

            pair = (title.lower(), author.lower())
            if pair in seen_pairs:
                continue
            seen_pairs.add(pair)

            print(f"  [{counter}] {title} — {author}")
            description = get_description(work_key, title, category_name)

            cover_path = "books/default.jpg"
            if cover_id:
                cover_url = f"https://covers.openlibrary.org/b/id/{cover_id}-M.jpg?default=false"
                img_bytes = fetch_bytes(cover_url)
                time.sleep(DELAY_SECONDS)
                if img_bytes and len(img_bytes) > 1000:
                    filename = f"book_{counter}.jpg"
                    (COVERS_DIR / filename).write_bytes(img_bytes)
                    cover_path = f"books/{filename}"

            books_data.append({
                "title": title,
                "author": author,
                "category": category_name,
                "description": description,
                "cover_path": cover_path,
            })

            added_for_cat += 1
            counter += 1

    OUTPUT_JSON.write_text(
        json.dumps(books_data, ensure_ascii=False, indent=2),
        encoding="utf-8",
    )
    print(f"\nDone! Saved {len(books_data)} books to: {OUTPUT_JSON}")


if __name__ == "__main__":
    main()