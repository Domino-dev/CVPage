# CV Page

My personal CV and portfolio website: profile, skills, projects and work experience, all editable in a small admin. The site itself is in Czech.

## Features

- **Public site**: a one-page homepage (about me, skills, projects, experience), plus detail pages for projects and experience.
- **Project detail**: links to a live demo and the source code, a summary box (role, duration, year, technologies), an image gallery with a lightbox, and "more projects".
- **Admin** (`/admin`): CRUD for the profile, skill categories, projects and experience. Includes a rich-text editor (Quill), image uploads, a gallery manager and project visibility.
- **"Open to work" switch**: shows a status above the name on the homepage and a call to action in the footer.
- **Stable URLs**: slugs are generated from names. When something is renamed, its old URL redirects (301) to the new one.
- **Images**: uploads are resized, and each one gets a WebP copy, served via `<picture>` with a JPEG fallback.
- Dark mode, custom 404/500 pages, Open Graph and canonical meta tags.

## Tech stack

- PHP 8.2+, Symfony 7.4, Doctrine ORM 3 + Migrations
- Twig, AssetMapper (importmap), Stimulus + Turbo, with no Node build step
- MariaDB / MySQL
- Imagine (GD) for image processing, `ehyiah/ux-quill` for the editor

## Requirements

- PHP 8.2+ with `gd` (JPEG + WebP support), `pdo_mysql`, `ctype`, `iconv`
- Composer
- MariaDB or MySQL (developed on MariaDB 11.4)

## Local setup

```bash
composer install
```

Create `.env.local` (it is not committed) with your database connection, for example:

```dotenv
DATABASE_URL="mysql://root:@127.0.0.1:3306/mypage?serverVersion=11.4.9-MariaDB&charset=utf8mb4"
```

Create the database and run the migrations:

```bash
php bin/console doctrine:database:create --if-not-exists

# Version20261016120612 recreates the whole schema, so on an empty database
# migrate up to the migration before it, mark it as executed, then continue
php bin/console doctrine:migrations:migrate "DoctrineMigrations\Version20260607133532" --no-interaction
php bin/console doctrine:migrations:version "DoctrineMigrations\Version20261016120612" --add --no-interaction
php bin/console doctrine:migrations:migrate --no-interaction
```

Optionally load the demo data. This **deletes all data** in the database:

```bash
php bin/console doctrine:fixtures:load
```

Start the dev server:

```bash
symfony serve                     # or: php -S 127.0.0.1:8000 -t public
```

### Admin user

No command or fixture creates an admin user. Hash a password and insert the row yourself:

```bash
php bin/console security:hash-password
```

```sql
INSERT INTO `user` (email, roles, password) VALUES ('you@example.com', '[]', '<hash>');
```

Then log in at `/admin/login`. Every logged-in user is an admin.

### Images

Uploaded images are stored in `public/images/` (not committed). Images the templates expect but that are not uploaded through the admin (`me.jpg`, `splitter.jpg`, `icon.png`, `github.png`, `linkedin.png`, the logos in `programming/`) have to be copied there manually.

## Deployment

```bash
composer install --no-dev --optimize-autoloader
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console asset-map:compile
php bin/console app:images:webp          # WebP copies of images that don't have one yet
php bin/console cache:clear
```

Set `APP_ENV=prod`, a unique `APP_SECRET` and `DATABASE_URL` in `.env.local` (or as real environment variables) on the server.

Run `app:images:webp` again whenever you replace an image in `public/images/` manually, for example `me.jpg`. Until you do, the site falls back to the original JPEG.

## Useful commands

```bash
php bin/console make:migration                 # after changing an entity
php bin/console doctrine:schema:validate       # do the mapping and the database match?
php bin/console lint:twig templates
php bin/console lint:container
php bin/phpunit
```

Custom error pages can be previewed in dev at `/_error/404` and `/_error/500`.

## Project structure

```
src/Controller/        public pages (HomeController, ProjectController, ExperienceController)
src/Controller/Admin/  admin CRUD under /admin
src/Entity/            Doctrine entities (Profile, Project, ProjectImage, Experience, Skill, SlugRedirect, …)
src/Service/           slugs + redirects, image resizing, WebP conversion
src/Twig/              helpers: site_profile(), versioned_asset(), image_size(), webp_asset()
templates/             Twig templates (admin/ for the admin, bundles/ for error pages)
assets/                CSS, Stimulus controllers, importmap entry points
```

## License

[MIT](LICENSE)
