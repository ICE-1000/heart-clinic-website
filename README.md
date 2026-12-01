# National Heart Hospital website

The National Heart Hospital (NHH) website, built with **Laravel 12** and a **Filament 4** admin panel.

It replaces the former WordPress + Elementor site. All pages, news stories, events, documents,
the patient guide flipbook, menus, media and admin accounts were carried over with the same design.

---

## Quick start (on this computer)

1. Open the **XAMPP Control Panel** and start **MySQL**.
2. Open a terminal in this folder and run:

   ```bash
   php artisan serve --port=8010
   ```

3. Open the site:
   * Website: http://127.0.0.1:8010
   * Admin panel: http://127.0.0.1:8010/admin

Sign in to the admin with your **WordPress username (or email) and password**; they still work.
If nobody knows a password, see [Resetting a password](#resetting-a-password).

---

## Where everything is

| What | Where |
|---|---|
| Site content (pages, news, events, menus, users…) | XAMPP database **`nhh`** |
| Portable copy of that database | **`database/nhh.sql`** (travels with the folder) |
| Uploaded images and PDFs | `storage/app/public/` (shown on the site under `/storage/…`) |
| Settings (database name, site address…) | `.env` |

`database/nhh.sql` is a normal MySQL file. XAMPP, phpMyAdmin or any MySQL host can import it.

---

## Moving the site to another computer

You need **XAMPP** (PHP 8.2 or newer) and **Composer**.

1. **Copy the whole project folder** to the new computer. It already contains `database/nhh.sql`
   and all images and PDFs. Before copying, refresh the database file; see
   [Keeping nhh.sql up to date](#keeping-nhhsql-up-to-date).

2. **Switch on three PHP extensions.** Open `C:\xampp\php\php.ini`, find these lines and remove
   the `;` in front of each:

   ```ini
   extension=gd
   extension=intl
   extension=zip
   ```

3. **Start MySQL** in the XAMPP Control Panel.

4. In the project folder, run:

   ```bash
   composer install             # only needed if the vendor/ folder was not copied
   php artisan site:import-db   # creates the `nhh` database in XAMPP and loads database/nhh.sql
   php artisan storage:link     # reconnects public/storage to the uploaded files
   php artisan serve --port=8010
   ```

**Prefer phpMyAdmin?** Instead of `site:import-db`, open http://localhost/phpmyadmin, create a database
named `nhh` (collation `utf8mb4_unicode_ci`), select it, click **Import** and choose `database/nhh.sql`.

If XAMPP is installed somewhere other than `C:\xampp`, change `MYSQL_BIN_PATH` in `.env`.

---

## Keeping nhh.sql up to date

Changes made in the admin are saved to XAMPP's `nhh` database, **not** to `database/nhh.sql`.
After editing content, and always before copying the folder or making a backup, run:

```bash
php artisan site:export-db
```

That rewrites `database/nhh.sql` with the current content. Sessions and caches are left out,
because Laravel rebuilds them automatically.

To load the file back into XAMPP (this replaces what is in `nhh`):

```bash
php artisan site:import-db
```

---

## Editing content

Everything is managed in the admin panel at `/admin`.

| What you want to change | Where in the admin |
|---|---|
| Text, images, buttons, FAQs, testimonials on a page | **Website › Pages** › open the page › *Page content* |
| Add a new page | **Website › Pages › New page** (layout *Simple page*) |
| Header and footer (contact details, links, social icons) | **Website › Header & footer** |
| Main menu | **Website › Main menu** (drag rows to reorder) |
| News stories | **Content › News & stories** |
| Events | **Content › Events** |
| Research, publications, reports (PDFs) | **Content › Documents**; pick the *Section* the document belongs to |
| Patient guide / other flipbooks | **Content › Documents**, set *Show as* to **3D flipbook (page-turning)** |
| Images and files | **Content › Media library** |
| Logo, organisation name, contact details | **Settings › Site settings** |
| Admin accounts | **Settings › Admin users** |

**About the page editor:** pages carried over from the old site keep their exact design. The
*Page content* list shows every heading, paragraph, image, button and link on the page from top
to bottom, so you can change the wording and pictures without affecting the layout. The layout
itself (a JSON block tree) and the page's CSS are under the page's **Advanced** tab; edit those
with care.

### Resetting a password

In the admin: **Settings › Admin users** › edit the user › enter a new password.

If nobody can sign in, run this in the project folder (replace the username and password):

```bash
php artisan tinker --execute="App\Models\User::where('name','lu.bu')->first()->update(['password' => 'NewPassword123', 'legacy_password' => null]);"
```

---

## Putting the site live (hosting server)

* Upload the project folder and import `database/nhh.sql` into the server's MySQL database.
* In `.env` on the server set:
  * `APP_ENV=production` and `APP_DEBUG=false`
  * `APP_URL=https://your-domain`
  * the server's `DB_DATABASE`, `DB_USERNAME` and a **real `DB_PASSWORD`**. On this computer XAMPP's
    `root` user has no password, which is fine locally but never on a public server.
* Point the web server at the **`public/`** folder, at the **root of the domain** (not a sub-folder:
  page content links to `/storage/…`, `/events`, etc.).
* Run `php artisan storage:link` and `php artisan optimize` on the server.
* Keep `.env` private.

---

## Troubleshooting

| Problem | Fix |
|---|---|
| "Failed to listen on 127.0.0.1:8010" | Something else uses that port. Try `php artisan serve --port=8011`. |
| Database / "Connection refused" error | Start **MySQL** in the XAMPP Control Panel. |
| "Unknown database 'nhh'" | Run `php artisan site:import-db` (or import `database/nhh.sql` in phpMyAdmin). |
| Pages load but images are missing | Run `php artisan storage:link`. |
| `composer install` fails with "Permission denied" | OneDrive or antivirus is locking files. Pause OneDrive syncing and try again. |
| Error about `intl`, `zip` or `gd` | Switch those extensions on in `php.ini` (see above) and restart the terminal. |
| Changes don't show | Hard-refresh the browser (Ctrl+F5). Then run `php artisan optimize:clear`. |

This folder is inside OneDrive. OneDrive syncs it, including the `vendor/` folder of ~18,000 library
files. That's fine, but it slows things down while it syncs.

---

## For developers

### Project layout

| Path | Contents |
|---|---|
| `app/Models/` | Eloquent models: Page, Post, Event, Download, Menu/MenuItem, Media, Setting, User… |
| `app/Http/Controllers/` | Public pages: pages, news posts, events, downloads |
| `app/Filament/` | Admin panel: resources, the page content editor (`Forms/BlockContentEditor`), settings page, login |
| `app/Support/Blocks/` | `BlockRenderer` (block tree → HTML) and `BlockEditor` (flattens pages for the editor) |
| `app/Auth/LegacyAwareUserProvider.php` | Accepts WordPress password hashes and upgrades them on first login |
| `app/Console/Commands/` | `site:export-db` and `site:import-db` |
| `resources/views/blocks/` | One Blade view per block type (heading, text, image, accordion, testimonials, flipbook…) |
| `resources/views/` | Site layout, news, events and download pages |
| `routes/web.php` | Public routes (the admin registers its own under `/admin`) |
| `public/css/legacy.css` | Base design system carried over from the original site (`nh-…` class names) |
| `public/css/site.css` | App styles; **put your own CSS changes here** |
| `public/js/site.js` | Menu, sliders, accordions, counters, entrance animations, lightbox, video pop-ups |
| `public/vendor/` | Swiper, Font Awesome, jQuery, DearFlip flipbook viewer |
| `database/migrations/` | Table definitions |
| `database/nhh.sql` | Portable copy of the database |

### How pages are built

Designed pages are stored as a **block tree** in `pages.blocks` (the node shape is documented at the
top of `app/Support/Blocks/BlockRenderer.php`) with page-specific CSS in `pages.css`. Containers
render as flex boxes; every other block type has a Blade view in `resources/views/blocks/`. Some
dynamic blocks query the database when the page loads: the news grid, the document library, the
flipbook and the nav menu. The header and footer use the same format (`layout_parts` table).

Routes: `/` home · `/{slug}` pages · `/news/{slug}` stories · `/events`, `/events/{slug}` ·
`/downloads/{slug}` and `/downloads/{slug}/file` · `/admin`.

### Tests

`tests/Feature/SiteSmokeTest.php` opens every public page and every admin screen against the real
`nhh` database, checks that WordPress passwords are accepted, and checks that saving a page in the
admin keeps its layout. It runs inside a transaction, so nothing is changed.

```bash
DB_CONNECTION=mariadb DB_DATABASE=nhh DB_URL= php artisan test
```

### Third-party code and licences

* `public/css/legacy.css` is derived from Elementor and ElementsKit CSS (GPL-2.0-or-later).
* `public/vendor/dflip`: DearFlip Lite PDF flipbook viewer (GPL-2.0-or-later).
* `public/vendor/swiper`: Swiper (MIT) · `public/vendor/jquery`: jQuery (MIT) ·
  `public/vendor/fontawesome`: Font Awesome Free (icons CC BY 4.0, fonts SIL OFL, code MIT).
