# MVC Responsibilities - US-01

## Responsibilities

### Model

- `App\Models\Article`
- Reads article records and relationships with the database.
- Defines the `Published` scope.
- Defines the reading-time calculation.

### View

- `resources/views/articles/index.blade.php`
- `resources/views/articles/show.blade.php`
- Displays the article card and complete article page in HTML.

### Controller

- `App\Http\Controllers\ArticleController`
- Receives `/` and `/articles/{slug}` requests.
- Requests published articles from the Model.
- Returns the appropriate View or Laravel 404 response.

## US-01 Business Rules

The controller does not decide whether an article is public. This is enforced in `Article::scopePublished()` so that the public list and public detail page use the same rule.

- Only articles with status `Published` and a publication date are public.
- Draft, Pending, and Archived articles are excluded.
- A missing or non-published article returns 404.
- Reading time is derived from the article content.
