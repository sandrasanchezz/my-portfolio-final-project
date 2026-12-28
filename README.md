# Sandra Sanchez | Personal Portfolio

**IT 110 Final Project · FGNOW1**  
BS Information Technology · Caraga State University

I built this portfolio to share my UI/UX projects, graphics for SITeS, skills, and experience. Visitors can explore my work and send me a message.

| Public portfolio | Owner dashboard |
| --- | --- |
| [![Portfolio homepage with the illustrated profile cover](docs/portfolio.png)](docs/full-portfolio.png) | [![Dashboard with project and unread message counts](docs/dashboard.png)](docs/dashboard.png) |
| [Project gallery](docs/gallery.png) · [Phone view](docs/portfolio-phone.png) | [Manage Projects](docs/projects.png) · [Phone dashboard](docs/dashboard-phone.png) · [Phone editor](docs/projects-phone.png) |

These screenshots show the default illustrations. The portfolio uses photos and project covers when matching files are available.

## Features

- **Public gallery** — The three [starter projects](database/seeders/DatabaseSeeder.php) are the PHISMETS Dashboard System, Pubmats for SITeS General Assembly, and Laundry Management System.
- **Owner dashboard** — I can add, view, edit, and delete projects. The most recently updated project appears first.
- **Contact and Inbox** — Visitors enter their name, email, subject, and message. I can read submissions in my private inbox and mark them as read. The form saves messages without sending email.

The app uses the Laravel 13 Vue Starter Kit with Vue 3, TypeScript, Inertia, Tailwind CSS, and PostgreSQL. Fortify handles sign-in. The [project form](resources/js/pages/Projects.vue) uses FormKit, and a [Laravel Form Request](app/Http/Requests/ProjectRequest.php) validates entries before saving.

## Run locally

### 1. Open the project

Open the **Portfolio** folder in VS Code. Run all commands from the folder containing `artisan`, `composer.json`, and `package.json`.

- Use PHP 8.4.1 or a later 8.4 release, Composer 2, and PostgreSQL.
- Enable `pdo_pgsql`, `mbstring`, `fileinfo`, `openssl`, and XML support in PHP.
- Install Node.js 24 with npm for a fresh Git clone or frontend changes. The ZIP already includes the compiled frontend.

### 2. Set up PostgreSQL

In pgAdmin, connect to your server. Right-click **Databases**, choose **Create → Database**, and name it `portfolio_db`. Set your PostgreSQL login as the owner and click **Save**. Skip creation if the database already exists.

If `.env` is missing, copy `.env.example` to `.env`. Keep any existing `.env` file.

In `.env`, replace the last two values with your PostgreSQL login and password. Adjust the host and port if needed.

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=portfolio_db
DB_USERNAME=your_postgres_username
DB_PASSWORD="your_postgres_password"
```

Keep `.env` private. Use `.env.example` to share the configuration template on GitHub.

### 3. Start the app and create the demo owner

Choose **one** setup method.

**Windows launcher** — Double-click `Start-Windows.bat`. It prepares the tables, loads the three starter projects on first setup, and prompts for an owner if needed.

**Fresh Git clone** — Run these commands in order. Skip `key:generate` if `APP_KEY` already has a value.

```sh
composer install
php artisan key:generate
php artisan migrate --seed
php artisan portfolio:owner
npm ci
npm run build
php artisan serve
```

At the owner prompt, enter a name such as `Demo Owner`, an email such as `owner@example.test`, and a private password of 12–72 characters. The password stays hidden as you type. Each database has one owner. Public registration is disabled.

### 4. Open the portfolio

Open the [public portfolio](http://127.0.0.1:8000) in one tab and [owner login](http://127.0.0.1:8000/login) in another. Sign in with the owner email and password. If Laravel displays a different port, use it for both pages.

Press **Ctrl+C** to stop the server. Next time, start PostgreSQL and run `php artisan serve` or reopen the Windows launcher.

## Try the project editor

1. Open **Manage Projects**. Enter `My Calculator` as the title, `Web` as the category, and `Computes two numbers` as the description.
2. Select **Add project**. Refresh the public page to see the new card.
3. Choose **Edit**, change the title, and select **Save changes**. Refresh the public page again.
4. Select **Delete** on the practice card and confirm. Refresh to check that the other projects remain.

The URL and image are optional. For a cover, copy a JPG, PNG, or WebP file into `public/images/` and enter only its filename, such as `calculator.png`.

## Browser checks

These results come from the project's earlier Chromium checks on Linux.

| Check | Observed result |
| --- | --- |
| Add, edit, and delete | Each change appeared on the public page after a refresh. |
| Missing title | The form showed a field error and saved no record. |
| Owner access | Signed-out visitors were redirected to login. The owner could open Manage Projects. |
| Inbox | A test message arrived with its subject. Its read status remained after a refresh. Signing out blocked access. |
| Layout | The public page fit widths from 320 to 1440 pixels. The dashboard and editor were usable on phone and desktop layouts. |

The [access tests](tests/Feature/PortfolioTest.php) also check that signed-in non-owners receive HTTP 403 (Forbidden). Run `php artisan test` with `pdo_sqlite` enabled for the separate in-memory test database. Run `npm run types:check` after the frontend build to check TypeScript.

## Troubleshooting

| Issue | What to do |
| --- | --- |
| Could not find driver | Run `php --ini`, enable `extension=pdo_pgsql` in the active `php.ini`, and check `php -m`. |
| Database connection failed | Start PostgreSQL, check the database name and login in `.env`, then run `php artisan config:clear`. |
| Missing Vite manifest or outdated styles | Run `npm ci` and `npm run build`. For live editing, run `npm run dev` in a second terminal. |
