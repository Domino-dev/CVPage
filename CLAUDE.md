# CLAUDE.md

Tento soubor je návod pro Claude Code (claude.ai/code) při práci s kódem v tomto repozitáři.

## Jazyk

- **S uživatelem komunikuj česky** – odpovědi, otázky, plány, shrnutí.
- **Kód piš anglicky, včetně komentářů** (PHP, JS, CSS, Twig `{# #}`, YAML, migrace, docblocky). Anglicky jsou i commit zprávy (viz skill `commit`).
- **Texty pro návštěvníky webu zůstávají česky** – obsah šablon, `aria-label`, `label`/`help` ve formulářích, flash hlášky, validační zprávy. Web je český.

## O projektu

Osobní web s CV a portfoliem: Symfony 7.4, PHP ≥ 8.2, Doctrine ORM 3, Twig, AssetMapper + Stimulus/Turbo (bez Node buildu).

## Příkazy

```bash
composer install                                   # spustí i cache:clear, assets:install, importmap:install
php -S 127.0.0.1:8000 -t public                    # dev server (nebo `symfony serve`, pokud je Symfony CLI)
php bin/console cache:clear

# Databáze
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console make:migration                     # po změně entity
php bin/console doctrine:schema:validate           # sedí mapování s DB?
php bin/console doctrine:fixtures:load             # DemoFixtures (smaže data; admin uživatele NEvytvoří)

# Obrázky
php bin/console app:images:webp                    # chybějící/zastaralé WebP kopie v public/images (po nasazení, po výměně me.jpg)

# Lint / testy
php bin/console lint:twig templates
php bin/console lint:container
php bin/phpunit                                    # tests/ je zatím prázdný
php bin/phpunit --filter NejakyTest                # jeden test
```

## Lokální databáze

- Lokálně běží MariaDB 11.4 (WAMP, port 3307). Připojení je v `.env.local` (ignorovaný gitem), např.
  `DATABASE_URL="mysql://root:@127.0.0.1:3307/mypage?serverVersion=11.4.9-MariaDB&charset=utf8mb4"`.
  Commitnutý `.env` míří na MySQL na 3306 – kvůli lokálním potřebám ho neměň.
- `compose.yaml` (Postgres) je nepoužívaný výchozí soubor z Flexu; `docker-compose.yml` (MySQL 5.7 + phpMyAdmin) je alternativa.
- **Past v migracích:** `Version20261016120612` vytváří znovu celé schéma a na čisté DB spadne, protože tabulky už vytvořily dřívější migrace. Při čistém setupu migruj do `Version20260607133532`, pak
  `php bin/console doctrine:migrations:version "DoctrineMigrations\Version20261016120612" --add` a pak zbytek.
- Admin uživatele (tabulka `user`, přihlášení e-mailem) nevytváří žádná fixture ani příkaz – řádek vlož ručně a heslo zahashuj přes `php bin/console security:hash-password`.
- Obrázky v `public/images/` jsou ignorované gitem – lokálně chybí, dokud je nenahraješ přes admin.

## Architektura

- **Veřejný web:** `HomeController` (`/`) vykreslí jednu stránku s profilem, kategoriemi dovedností, projekty a zkušenostmi. `ProjectController` (`/projekt/{slug}`) a `ExperienceController` vykreslují detaily. Entity se načítají podle slugu přes `#[MapEntity(mapping: ['slug' => 'slug'])]`.
- **Administrace:** `src/Controller/Admin/*` pod `/admin`, chráněná `#[IsGranted('ROLE_USER')]` na každém controlleru a navíc `access_control` v `security.yaml`. Přihlášení je na `/admin/login` (`LoginController`, stateless CSRF). Každý přihlášený uživatel je admin.
  - CRUD controllery mají stejný vzor: `index`, `read` (detail), `new`, `edit/{slug}`, `delete` (POST s CSRF tokenem). Routa detailu má `priority: -1`, aby `/admin/x/new` nespadlo do slugu.
  - Šablony jsou v `templates/admin/<entita>/` se sdíleným `_form.html.twig`. Formuláře používají vlastní theme `templates/admin/_form_theme.html.twig` (`form-row`, `checkbox_row`, help/chyby). Sdílená makra (`empty_state`, `delete_button`) jsou v `templates/admin/_macros.html.twig`. Styly adminu v `assets/styles/admin.css` (CSS proměnné `--a-*`).
- **Slugy:** `SlugService::generateUnique($text, Entity::class, current: $entity)` se generuje z názvu při vytvoření i úpravě (při úpravě předej `current`, ať entita nekoliduje sama se sebou). Úprava názvu tedy mění URL – proto se volá `SlugService::updateSlug($entity, $text)`, která starý slug uloží do `slug_redirects` (entita `SlugRedirect`) a veřejné detaily projektu i zkušenosti z něj přesměrují 301 na aktuální URL (`findByOldSlug`). Při mazání entity volej `removeRedirects`.
- **Projekty:**
  - Obrázky `sImage` (karta) a `mImage` (detail) jsou nemapovaná pole formuláře; `ProjectService` je zmenší přes Imagine/GD do `public/images/projects` (parametr `projects_uploads_directory`) a ukládá jen názvy souborů. Ke každému JPEG uloží i WebP kopii se stejným názvem (`WebpConverter`) a při mazání smaže obě.
  - Galerie: entita `ProjectImage` (tabulka `project_images`, `orphanRemoval`). Nahrávání (`gallery`, multiple) a odebírání (`removeImages`, zaškrtávátka) je v projektovém formuláři; soubory obsluhuje `ProjectService` (`addGalleryImages`, `removeGalleryImage`, `deleteGalleryFiles`) – při mazání projektu se smažou i soubory.
  - Viditelnost: `Project::isEnabled` (`is_enabled`). Homepage skryté projekty vynechá a veřejný detail pro ně vrací 404, kromě přihlášeného admina (náhled).
  - Detail projektu: odkazy `url` / `repositoryUrl`, box se shrnutím (`role`, `duration`, rok, technologie), galerie s lightboxem (Stimulus `assets/controllers/lightbox_controller.js`, nativní `<dialog>`) a „Další projekty“ (`ProjectRepository::findOtherVisible`).
  - Karta projektu je sdílená partial `templates/project/_card.html.twig` (homepage i „Další projekty“).
- **Rich text:** dlouhé popisy používají `ehyiah/ux-quill` (`QuillType`), ukládají se jako HTML a vykreslují přes `|raw`.
- **Twig helpery** (`src/Twig`): `site_profile()` vrátí jediný řádek `Profile` v jakékoli šabloně (např. v patičce); `versioned_asset('images/x.jpg')` přidá `?v=<mtime>` proti cache; `image_size('images/x.jpg')` vrátí `{width, height}` pro atributy `<img>`; `webp_asset('images/x.jpg')` vrátí URL aktuální WebP kopie nebo `null` – šablony ji dávají jako `<source>` do `<picture>` (CSS `picture { display: contents; }`, takže layout řídí `<img>`).
- **Chybové stránky:** `templates/bundles/TwigBundle/Exception/` – `error404.html.twig` a obecná `error.html.twig` (500, 403…), která přepisuje blok `footer` na prázdný, aby nesahala do DB. V dev prostředí je náhled na `/_error/404` a `/_error/500`.
- `Profile` je fakticky singleton (`findOneBy([])`). Přepínač `Profile::openToWork` („Hledám práci“) zobrazí status nad jménem na homepage a nadpis „Máte zajímavou pracovní nabídku?“ v patičce. `ProjectType` je backed enum s `label()` pro štítky (CSS třídy `badge-<value>` / `project-type-tag <value>`).
- **Styly veřejného webu:** `assets/styles/home.css` (načítá ho `base.html.twig` na všech stránkách – i detail projektu) a `assets/styles/app.css` (proměnné, tmavý režim přes `[data-theme="dark"]`).

## JS závislosti

- `quill-html-edit-button` se **nestahuje** přes `importmap:install`: build `+esm` z jsDelivr je pro verzi 3.0.0 rozbitý (SyntaxError) a shodil by Quill editor. `importmap.php` proto míří na `assets/lib/quill-html-edit-button.js` – originální UMD build z npm obalený jako ES modul. Při upgradu stáhni nový `dist/` soubor a obal ho stejně (návod je v hlavičce souboru).
- Quill controller je v `assets/controllers.json` jako `"fetch": "lazy"` – načte se jen na stránkách s editorem (admin), veřejný web ho nestahuje. Nech to tak.

## Konvence

- Commit zprávy: `[TYP][Vrstva][Oblast]: Popis` – kompletní pravidla ve skillu `commit` (`.claude/skills/commit/SKILL.md`). Push jen po schválení commitů uživatelem.
- `config/reference.php` přegeneruje Symfony při cache clear; jeho změny ignoruj.
