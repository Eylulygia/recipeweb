# Turkish Recipes (PHP + MySQL)

Modern, authenticated recipe manager for Turkish classics. Features banner + slider, protected CRUD, pagination, search, breadcrumbs, local image uploads, and seeded.

## Stack
- PHP 8 (built-in server for local dev)
- MySQL (PDO, utf8mb4)
- Vanilla PHP templating (no framework), minimal CSS

## Features
- **Authentication**: Login page, session-based guard; only allowed users access the app.
- **Recipes CRUD**: Create, edit, delete; rich detail view.
- **Lists**: Card grid with images, meta data, and actions.
- **Menus**: Top navigation (Home/Banner/List/Search/Add).
- **Banner + Slider**: Hero section with rotating slides (local images).
- **Breadcrumbs**: Visible on detail, login, and form pages.
- **Pagination**: Page size = 2 on home; includes search query persistence.
- **Search**: Title/category filter with clear/reset.
- **Images**: URL or local upload (JPEG/PNG/WebP/HEIC/HEIF/GIF up to 6MB) to `/uploads/`.

## Project Structure
- `index.php` – Auth-guarded home, banner + slider, search, paginated list (2 per page).
- `recipe.php` – Recipe detail with ingredients/steps and image.
- `recipe_form.php` – Add/edit form, breadcrumbs, upload support.
- `delete.php` – Delete handler (auth-protected).
- `login.php`, `logout.php` – Auth flow.
- `auth.php` – Session helpers, guards.
- `db.php` – PDO bootstrap, CRUD, pagination, user lookup.
- `header.php`, `footer.php` – Layout shell, menu, breadcrumbs.
- `styles.css` – Light theme, cards, slider, buttons, pagination, forms.
- `schema.sql` – DB schema + seed data (recipes + admin user).
- `uploads/` 