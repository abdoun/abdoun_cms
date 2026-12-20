# Abdoun CMS

A small, database-driven CMS originally built in procedural-era PHP 5.6 and now running on PHP 8.4.29 (containerized with Docker). Content, languages, menus, forms, members and votes live in MySQL; presentation is assembled from folder-based PHP *modules* and *blocks* plus HTML templates with tag placeholders.

The public site is bilingual (English / Arabic) and uses the `springbre` Artisteer-derived template, now extended with a responsive layer.

## Stack

| Component | Version / detail |
| --- | --- |
| Web | PHP 8.4.29 + Apache 2 (`php:8.4.29-apache`) |
| Database | MySQL 8.4 (`mysql:8.4`), database `framework` |
| Extensions | `mysqli`, `gd`; short open tags (`<?`) enabled; legacy `mysql_*`/`mcrypt` calls served by `init_conf/php84_compat.php` |
| Front end | XHTML templates, jQuery, CSS (`style.css` + `style.responsive.css`) |
| Admin | `/admin`, HTML frames loaded through AJAX |

## Run

```bash
docker-compose up -d --build
```

Open: <http://localhost:8085>

The demo admin is at <http://localhost:8085/admin/> (login `manager` / `123`, with the image CAPTCHA). The first visit shows a bilingual demo/privacy notice that must be accepted; a small tab at the bottom corner reopens it.

Rebuild/restart without losing content:

```bash
docker-compose up -d --build
```

To reset to `framework.sql` deliberately, delete the external volume first (this **discards all local edits**):

```bash
docker-compose down
docker volume rm abdoun_cms_db_data
docker-compose up -d --build
```

A plain `docker-compose down -v` does **not** remove an external volume, so normal restarts/updates keep your content.

## Services

| Service | Image / build | Host port | Container port |
| --- | --- | --- | --- |
| `web` | `build: .` (Dockerfile), container `abdoun_cms-web` | `8085` | `80` |
| `db` | `mysql:8.4`, container `abdoun_cms-db` | — (exposed in earlier revisions) | `3306` |

Both services use `restart: unless-stopped`. MySQL `root` password is `root`; the container exposes the `framework` database. MySQL data lives in the **external Docker volume `abdoun_cms_db_data`**, outside the project folder. Because it is external, `docker compose down -v` does **not** delete it, so a push/CasaOS restart cannot re-import `framework.sql` over your edits. On a fresh machine, create it once before the first `up` (the empty volume then triggers the normal `framework.sql` import):

```bash
docker volume create abdoun_cms_db_data
docker-compose up -d --build
```

Deliberately removing that volume is the only way to reset to the seed SQL. The obsolete MySQL 5.7 volume of the same name was removed when this volume was introduced; the previous `abdoun_cms_db_data8` copy is left untouched as a fallback.

`mysql-utf8.cnf` sets a permissive `sql_mode` (the app predates MySQL 8 strict defaults) and a low-memory profile: 64 MB InnoDB buffer pool, 30 connections, `performance_schema=OFF`. The `db` service is capped at 512 MB (256 MB reservation) so it does not crowd out the other containers; measured usage is about 120–130 MB.

## Database

On first run, `admin_init_conf/framework.sql` is imported automatically into `framework` with UTF-8 (`mysql-utf8.cnf`). The schema contains:

`answers`, `comments`, `contacts`, `content`, `countries`, `forms`, `groups`, `groups_forms`, `groups_members`, `groups_news`, `languages`, `members`, `news`, `news_type`, `newsletter`, `questions`, `results`, `search_words`, `search_words_old`, `send_mail`, `sessions`, `towns`, `users`, `vote`.

The `content` table is the hub: its `type`, `parent`, `permission`, `header_menu`, `marquee`, `enabled`, `ordered` and `language` fields decide which page app renders a record and where it appears in menus.

## Repository layout

```text
.
├── docker-compose.yml, Dockerfile, mysql-utf8.cnf
├── init_conf/
│   ├── config.inc.php                # front-end bootstrap: Allconstants + inclusion
│   └── php84_compat.php              # PHP 8.4 compatibility layer (auto_prepend_file)
├── admin_init_conf/                  # admin bootstrap + SQL seed
└── public_html/
    ├── index.php                     # public front controller
    ├── rss.php, sitemap.xml, image.php
    ├── admin/
    │   ├── index.php, main.php       # admin shell + AJAX content loader
    │   ├── classes/{app,modules,block}/
    │   └── template/adminpage/{en,ar}/
    ├── classes/
    │   ├── modules/                  # reusable service classes (one folder per class)
    │   └── block/                    # page composition blocks
    │       ├── header_menu, footer_menu, marquee, controls
    │       ├── page/                 # public page apps
    │       └── side_menu/parts/      # sidebar widgets
    ├── language/                     # language packs
    └── template/springbre/
        ├── en/, ar/                  # tpl.html, style.css, style.responsive.css, images
        └── index.*                   # original Artisteer previews
```

## Request lifecycle (OOP view)

```mermaid
flowchart TD
    A[HTTP request] --> B[.htaccess rewrite + DirectoryIndex index.php]
    B --> C[public_html/index.php — front controller]
    C --> D[init_conf/config.inc.php — Allconstants + inclusion]
    D --> E[inclusion::construct_classes_folder classes/modules]
    E --> F[$modules: mysql_db, clean, membership, uri, ...]
    C --> G[Language lookup via mysql_db]
    C --> H[Read template/springbre/lang/tpl.html]
    H --> I[Replace custom tags: header_tag, right_tag, body_tag, ...]
    I --> J[Static block classes: header_menu, footer_menu, marquee, side_menu, page]
    J --> K[Queries via mysql_db + template/tpl.html filled per block]
    K --> L[Rendered fragment]
    C --> M[Asset URL rewriting and echo]
    L --> M
    M --> N[Browser: style.css + style.responsive.css]
```

### Admin request lifecycle

```mermaid
flowchart LR
    A[admin/index.php] --> B[admin_init_conf/config.inc.php]
    B --> C[admin/classes/modules + admin/classes/block]
    A --> D[template/adminpage/en/tpl.html]
    D --> E[main.php loaded by AJAX]
    E --> F[inclusion::construct_class_file classes/app]
    F --> G[App class: config.php + tpl.html]
    G --> H[form / datagrid / upload / email modules]
    H --> I[(MySQL framework)]
```

## Object model

The codebase predates Composer and PSR autoloading. Classes are discovered **by folder convention** and loaded by the `inclusion` utility rather than by an autoloader.

```mermaid
classDiagram
    class Allconstants {
        <<configuration>>
        +_DB_NAME
        +_DB_SERVER
        +_DB_USERNAME
        +_DB_PASSWORD
        +_CACHE
    }
    class inclusion {
        <<factory / service locator>>
        +get_include_file()
        +get_include_contents()
        +include_classes_folder()
        +construct_classes_folder()
        +construct_class_file()
    }
    class mysql_db {
        -$link
        +__construct()
        +get_records()
        +get_records_by_key()
        +add_edit_rec()
        +delete_rec()
        +exec_query()
        +close()
    }
    class clean {
        +clean_http_sub_arrays()
    }
    class membership {
        +get_id()
        +content_member()
        +forms_member()
    }
    class blockModule {
        <<module>>
        +box_caption()
    }
    class frontController {
        <<index.php>>
        +render()
    }
    class layoutBlock {
        <<header_menu / footer_menu / marquee / side_menu>>
        +view(l)
        +template_include()
        +data_menu(l)
    }
    class page {
        +view(l)
    }
    class pageApp {
        <<add_cv / content / register / ...>>
        +__construct(get, post)
        +browse()
        +act()
        +template_include()
    }
    class template {
        <<tpl.html>>
        +tag_placeholders
    }

    frontController ..> inclusion : loads classes
    frontController ..> mysql_db : queries language
    frontController ..> layoutBlock : view()
    frontController ..> page : view()
    frontController ..> template : fills tags
    inclusion ..> mysql_db : instantiates
    layoutBlock ..> mysql_db : queries
    layoutBlock ..> template : fills tags
    page ..> pageApp : constructs by type
    pageApp ..> mysql_db : queries
    pageApp ..> blockModule : renders boxes
    membership ..> mysql_db : checks permissions
    clean ..> frontController : sanitises input
    mysql_db ..> Allconstants : reads credentials
```

Key conventions:

- **Front controller** — `public_html/index.php` handles every public request, resolves the language, renders the template and echoes the final HTML. `admin/index.php` plays the same role for the admin area.
- **Convention over configuration** — `inclusion::include_classes_folder()` does `require_once <folder>/<name>/<name>.php`; `construct_classes_folder()` additionally instantiates each class into `$modules`. An app is selected from `$_GET['type']`.
- **Template method style** — block and app classes expose `template_include()`, `get_url()`, `browse()` and `act()`; they read a `template/tpl.html` and replace `<tag />`, `<title_ />` etc.
- **Static utilities** — most helpers (`clean`, `uri`, `validate`, `crypt`, `js`, `email`, `form`, `mysql_db` in the public flow) are called statically.
- **Thin inheritance** — inheritance is rare; the notable case is `keywords_related extends keywords_menu`.
- **No ORM / no autoloader** — `mysql_db` is a hand-written wrapper over the legacy `mysql_*` API (now backed by the mysqli compatibility layer) and exposes `get_records*`, `add_edit_rec`, `delete_rec`, `exec_query`.

## Modules

Reusable classes under `public_html/classes/modules/` (each folder holds `config.php`, `<name>.php` and a `template/` where relevant). The admin has its own copy under `public_html/admin/classes/modules/`.

| Module | Responsibility |
| --- | --- |
| `mysql_db` | MySQL connection (UTF-8), select/insert/update/delete helpers |
| `clean` | Request sanitising (`clean_http_sub_arrays`, `burn`) |
| `validate` | Field validation (`verify`) |
| `crypt`, `crypt_aes` | Encryption helpers (mcrypt shimmed to OpenSSL / MySQL `AES_ENCRYPT`) |
| `upload` | File upload handling |
| `form` | HTML form building helpers |
| `datagrid` | Data-grid rendering helper |
| `block_` | Artisteer-style block/box markup (`box_caption`) |
| `box` | Redirect / alert box helpers |
| `email` | Sending mail, optionally with an attachment |
| `embed` | Normalising embedded media URLs |
| `js` | JavaScript tag output |
| `uri` | URL/query-string rewriting helpers |
| `membership` | Member and content/form permission checks |

Admin-only modules: `perm` (permission checks) plus admin copies of the shared helpers.

## Blocks

### Layout blocks (`public_html/classes/block/`)

| Block | Role |
| --- | --- |
| `header_menu` | Horizontal language/content menu (`<header_tag />`) |
| `footer_menu` | Footer links and copyright (`<footer_tag />`) |
| `marquee` | News ticker above the content (`<marquee_tag />`) |
| `side_menu` | Sidebar container (`<right_tag />`) that assembles the parts below |
| `page` | Renders the main `<body_tag />` by dispatching to a page app |
| `controls` | Rating and other form actions |

### Sidebar parts (`classes/block/side_menu/parts/`)

`ads`, `facebook`, `followus`, `keywords_menu`, `last_articles`, `login`, `main_menu`, `most_articles_hits`, `participate`, `search`, `search_old`, `vote`.

### Page apps (`classes/block/page/app/`)

`add_cv`, `buy_online`, `contactus`, `content`, `investors`, `join`, `map`, `news_map`, `questionair`, `register`, `rss_`, `search_result`, `view_results`.

### Admin blocks and apps

Admin layout blocks: `footer_menu`, `header_menu`, `languages_menu`, `tree_menu`.

Admin apps under `public_html/admin/classes/app/`: `answers`, `build_sitemap`, `comments`, `contacts`, `content`, `countries`, `forms`, `groups`, `groups_forms`, `groups_members`, `groups_news`, `languages`, `login_email`, `members`, `newsletter`, `news_type`, `questions`, `results`, `search_words`, `send_mail`, `sessions`, `side_bar_control`, `signout`, `towns`, `user_area`, `users`, `vote`.

Each admin app follows the same pattern: `config.php` (metadata/order), `<app>.php` (class), `template/tpl.html` (markup).

## Theming

`template/springbre/{en,ar}/` contains the front-end theme:

- `tpl.html` — page skeleton with custom tags (`<header_tag />`, `<right_tag />`, `<body_tag />`, `<footer_tag />`, `<marquee_tag />`). The previously empty `.art-logo-name` now shows the centered header title **Demo Old CMS** in both languages.
- `style.css` — original fixed-width (1100px) Artisteer stylesheet.
- `style.responsive.css` — responsive layer (fluid canvas, 980/760/480px breakpoints, mobile menu, fluid news ticker). The filename starts with `style.` so `index.php` rewrites it to an absolute URL with the same rule used for `style.css`; both URLs carry a `?v=` cache-buster so theme changes are visible without a hard refresh.
- `images/header-banner.jpg` — text-free header artwork used by both languages; the original `icon.png` is layered on top of it (left in English, right in Arabic).

Branch `en` is LTR and `ar` is RTL; the Arabic stylesheet overrides alignment, floats and submenu borders. `.art-content-layout-row` is forced back to `direction: ltr` in both themes so the content/sidebar cell order stays fixed (sidebar on the right in Arabic) instead of flipping on hover or resize; cell contents keep their own RTL text direction. The admin area follows the same approach: `admin/template/adminpage/{en,ar}/tpl.html` plus the responsive rules appended to `style.css` (the copy at `admin/template/adminpage/style.css` is used on the first visit, before the language cookie is set). `admin/index.php` selects both the template and the assets from the session language, so switching language takes effect on the same request. Most admin apps have hardcoded Arabic UI strings; `admin/language/translations.en.php` maps those phrases to English and is applied by `admin/index.php` and `admin/main.php` when the English language is active. Content stored in the database (for example Arabic article titles) is left untouched. The English and first-visit stylesheets also override the original RTL-oriented text alignment so `l=en` renders left-aligned.

## Privacy notice, consent and footer links

A bilingual (English / Arabic) demo and privacy notice is injected through the
`<privacy_tag />` placeholder at the end of both `template/springbre/{en,ar}/tpl.html`
files. It is built by `classes/block/privacy/privacy.php` from the `_PRIVACY_*`
constants in `language/{en,ar}.php`. The text was rewritten for GDPR (DSGVO) and
TDDDG § 25 compliance: controller, purposes and legal bases, recipients, retention,
data-subject rights, withdrawal of consent and the right to complain to a
supervisory authority. **Bracketed placeholders for the controller, contact details
and supervisory authority must be replaced with real data before production use.**

- On first visit the overlay is shown; it is hidden without JavaScript.
- Clicking **OK** stores `abdoun_privacy=1` (consent state). The language
  preference `abdoun_lang` is written **only on consent** - the strictly necessary
  session and consent cookies need no consent under § 25(2) TDDDG. Both cookies
  use `path=/`, `SameSite=Lax` and a one-year expiry.
- `index.php` and `backup.php` read `abdoun_lang` as the language fallback, so the
  choice persists; without consent no language cookie is set and the DB default
  applies.
- The full notice lives in **database-driven CMS pages**, one per language:
  `/1/14806/body/content/0/Privacy_Notice/` (English) and
  `/2/14805/body/content/0/<arabic-title>/` (Arabic). The footer, the modal and
  the legacy redirect pick the right one through `privacy::url($l)`, so all
  links stay in sync. `privacy.php` is now a 302 redirect for old bookmarks.
- `admin_init_conf/privacy_notice_14806.sql` writes the notice HTML into the
  `body` field of content 14806. Re-run it after changing the `_PRIVACY_*`
  constants in `language/en.php`.
- The footer of every public page carries **Privacy** (dynamic page) and
  **Imprint** (https://abdullah-alaswad.link/impressum) links, added in
  `classes/block/footer_menu/footer_menu.php`.
- Un-consented third-party scripts were removed: AddThis from `index.php` and
  `backup.php`, Google Analytics from both `template/springbre/{en,ar}/tpl.html`,
  and the Facebook `all.js` like-box from `side_menu/parts/facebook/facebook.php`
  (now a plain link). No analytics, advertising or social-media tracker is loaded.
- The replacement runs last so the global `images` / `style.` URL rewrites do not
  touch the inline CSS and JavaScript.

## Notes

- Despite `public_html/index.php` being the documented front controller,
  `public_html/.htaccess` rewrites `index.php` to `backup.php`; the live site is
  therefore served by `backup.php`. Keep shared changes in sync in both files.
- PHP short open tags are enabled and required by the source files.
- `init_conf/php84_compat.php` is loaded for every request via `auto_prepend_file`. It maps the removed `mysql_*` API to `mysqli`, `mcrypt` to OpenSSL, and replaces PHP 5-only functions (`ereg`, `each`, magic quotes). Bareword array constants such as `$modules[mysql_db]` are also declared there. It is a compatibility bridge, not a modernisation: SQL is still largely unescaped, so treat the code as legacy.
- Methods that PHP 5 allowed to be called statically are now declared `static`; `count()` calls on possibly-null query results are guarded with `?? array()`.
- **Password hashing**: admin passwords are stored as bcrypt hashes via
  `admin/classes/modules/auth/auth.php`. Legacy MD5 hashes are still verified and
  transparently upgraded to bcrypt on the next successful login or password
  change. `admin_init_conf/framework.sql` now seeds bcrypt hashes. Login and
  session checks no longer compare an MD5 hash in SQL.
- **Security phase 1**: `mysql_db` helpers accept an optional positional `$params` array and run those queries through `mysqli_execute_query()` (bound `?` parameters). Authentication, registration, search, questionnaire, content-ID lookups, vote and admin ID/value queries now bind their request values. `clean::clean_http_sub_arrays()` also restricts `page`/`class`/`type`/`event` to plain identifiers because those are used as table names where binding is impossible. Remaining string-built queries (mostly `add_edit_rec()` write paths and dynamic `ORDER BY` fragments) are still candidates for a later pass.
- MySQL 8 reserves `GROUPS` as a keyword. `abdoun_mysql_fix_identifiers()` in the compatibility layer backticks it in `from`/`into`/`update`/`join` clauses so the dynamic `page=groups` admin queries keep working.
- **Flash loaders removed**: the admin/public `Httprequest.class.js` loading indicator is now a pure CSS spinner (`hpReq.spinner()`), so the "Content on this page requires a newer version of Adobe Flash Player" fallback is gone. Unused `swfobject_modified.js`, `expressInstall.swf` and `loading.swf` files were deleted. The admin script tag is cache-busted with `filemtime()` so browsers/CDN fetch the new file instead of a cached copy. Media players and the CKEditor Flash uploader are unchanged.
- Placeholder `javascript://` links were replaced with `javascript:void(0)`; page-app constructors now always receive the POST array, and dynamically called methods are entered as `$this->{$arr['event']}()` so the PHP 7 uniform-variable-syntax change does not break them.
- The admin popup sizes itself from the browser viewport (not the physical screen) and its script is cache-busted. Native `title` tooltips were removed from public menu/ticker links.
- The news ticker needs at least two records to animate. The seed data flags three English pages (`join us`, `Sitemap`, `Contact Us`) for the ticker, matching the Arabic set. `.htaccess` rewrite rules use `[NC,B]` so encoded spaces/UTF-8 search terms do not produce Apache 403s.
- Files named `* - Copy.php`, `*_old.php` and `backup*.php` are historical copies kept in the tree.
- `docker-compose.yml` mounts the working directory into `/var/www/html`, so template edits are live without rebuilding.
- The admin **Sitemap** app writes `public_html/sitemap.xml`. URLs are built from the request host (including the port, e.g. `http://localhost:8085/`), without a forced `www.` prefix. `docker-compose.yml` makes the file writable for Apache at container startup so generation works from a fresh checkout.
