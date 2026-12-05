# AI Builds My Website

Give it a business name, city, and any mix of links, notes, PDFs and photos. The app reads what it can, checks the facts, and builds a small website. When sources conflict or a fact can't be verified, it asks on a review page instead of guessing.

## Flow

1. Input form (name, city, links, notes, files)
2. Source ingest (links, PDFs, text, web search)
3. Review page (resolve conflicts, confirm missing facts)
4. Edit page (change text, regenerate sections)
5. Publish to a public URL

## Stack

Laravel 12, PHP 8.2, MySQL, Google Gemini API.

## Setup

1. `composer install`
2. Copy `.env.example` to `.env`
3. Set `GEMINI_API_KEY` and `GEMINI_MODEL` in `.env`
4. Create a MySQL database and set the `DB_*` values in `.env`
5. `php artisan key:generate`
6. `php artisan migrate`
7. `php artisan serve`, then open http://127.0.0.1:8000

## Notes and limitations

- Instagram pages block reading, so they are not used as a source.
- Web search needs Gemini quota that the free tier may not include. If it fails, the app asks for details to be pasted in.
- A build can take over a minute. `public/index.php` raises PHP's time limit to 180 seconds for this reason.
- Conflicting facts (for example two numbers for one shop) are never picked automatically. The review page asks.