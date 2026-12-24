import json
import re
import time
import urllib.parse
import urllib.request
from pathlib import Path

CLASSIC_BOOKS = [
    ("The Pragmatic Programmer", "Andrew Hunt", "Software Engineering"),
    ("Designing Data-Intensive Applications", "Martin Kleppmann", "Databases"),
    ("Clean Code", "Robert C. Martin", "Software Engineering"),
    ("The Mythical Man-Month", "Frederick P. Brooks Jr.", "Software Engineering"),
    ("Refactoring", "Martin Fowler", "Software Engineering"),
    ("Working Effectively with Legacy Code", "Michael C. Feathers", "Software Engineering"),
    ("Software Architecture: The Hard Parts", "Neal Ford", "Software Engineering"),
    ("Database Internals", "Alex Petrov", "Databases"),
    ("Staff Engineer", "Will Larson", "Software Engineering"),
    ("Extreme Ownership", "Jocko Willink", "Leadership & Management"),
    ("A Philosophy of Software Design", "John Ousterhout", "Software Engineering"),
    ("Why Programs Fail", "Andreas Zeller", "Software Engineering"),
    ("Code Complete", "Steve McConnell", "Software Engineering"),
    ("Introduction to Algorithms", "Thomas H. Cormen", "Algorithms"),
    ("The C Programming Language", "Brian W. Kernighan", "Programming Languages"),
    ("The Art of Computer Programming", "Donald E. Knuth", "Algorithms"),
    ("Building Microservices", "Sam Newman", "Software Engineering"),
    ("Structure and Interpretation of Computer Programs", "Harold Abelson", "Algorithms"),
    ("Peopleware", "Tom DeMarco", "Leadership & Management"),
    ("Design Patterns", "Erich Gamma", "Software Engineering"),
]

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


def normalize_title(title: str) -> str:
    return re.sub(r"\s+", " ", title.strip().lower())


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


def next_book_counter(existing_books: list[dict]) -> int:
    max_num = 0
    for b in existing_books:
        match = re.search(r"book_(\d+)\.", b.get("cover_path", ""))
        if match:
            max_num = max(max_num, int(match.group(1)))
    return max(max_num, len(existing_books)) + 1


def main():
    COVERS_DIR.mkdir(parents=True, exist_ok=True)
    OUTPUT_JSON.parent.mkdir(parents=True, exist_ok=True)

    existing_books = []
    if OUTPUT_JSON.exists():
        existing_books = json.loads(OUTPUT_JSON.read_text(encoding="utf-8"))

    seen_titles = {normalize_title(b.get("title", "")) for b in existing_books}
    counter = next_book_counter(existing_books)
    added_count = 0

    print(f"Loaded {len(existing_books)} existing books. Starting cover numbering at book_{counter}.jpg\n")

    for title, author, category in CLASSIC_BOOKS:
        norm = normalize_title(title)
        if norm in seen_titles:
            print(f"[SKIP - already exists] {title}")
            continue

        print(f"==> Searching: {title} — {author}")
        query = urllib.parse.urlencode({
            "title": title,
            "author": author,
            "limit": 5,
            "fields": "key,title,author_name,cover_i",
        })
        result = fetch_json(f"https://openlibrary.org/search.json?{query}")
        time.sleep(DELAY_SECONDS)

        doc = None
        if result and result.get("docs"):
            # فضّل أول نتيجة إلها صورة غلاف
            doc = next((d for d in result["docs"] if d.get("cover_i")), result["docs"][0])

        work_key = doc.get("key") if doc else None
        cover_id = doc.get("cover_i") if doc else None

        description = (
            get_description(work_key, title, category)
            if work_key
            else f"A practical and comprehensive reference book on {category}: {title}."
        )

        cover_path = "books/default.jpg"
        if cover_id:
            cover_url = f"https://covers.openlibrary.org/b/id/{cover_id}-M.jpg?default=false"
            img_bytes = fetch_bytes(cover_url)
            time.sleep(DELAY_SECONDS)
            if img_bytes and len(img_bytes) > 1000:
                filename = f"book_{counter}.jpg"
                (COVERS_DIR / filename).write_bytes(img_bytes)
                cover_path = f"books/{filename}"

        existing_books.append({
            "title": title,
            "author": author,
            "category": category,
            "description": description,
            "cover_path": cover_path,
        })
        seen_titles.add(norm)
        print(f"  [ADDED #{counter}] cover={cover_path}")
        counter += 1
        added_count += 1

    OUTPUT_JSON.write_text(
        json.dumps(existing_books, ensure_ascii=False, indent=2),
        encoding="utf-8",
    )
    print(f"\nDone! Added {added_count} new books (total: {len(existing_books)}) to {OUTPUT_JSON}")


if __name__ == "__main__":
    main()