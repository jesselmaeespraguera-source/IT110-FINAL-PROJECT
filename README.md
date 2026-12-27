Personal Portfolio with Admin Dashboard

IT 110 Final Project: Caraga State University
Name: Jessel Mae Ramos
Repository: https://github.com/jesselmaeespraguera-source/IT110-FINAL-PROJECT
Video demonstration: https://drive.google.com/file/d/1Fvnvx15FD-tDMzf2ucYdPJx2nvmW8G5c/view?usp=drive_link

A public portfolio with a private dashboard where the owner adds, edits and deletes projects.
Built with Laravel, Vue (Inertia), FormKit, Laravel Form Requests and SQLite.

Setup:
Requires PHP 8.3+, Composer and Node.js.

composer install
copy .env.example .env
php artisan key:generate
npm install
php artisan migrate:fresh --seed
composer run dev

Open http://localhost:8000.Personal Portfolio with Admin Dashboard

## Database

SQLite, stored in `database/database.sqlite`. Tables: `users` (with an `is_owner` column) and `projects` (`title`, `description`, `category`, `project_url`).

## Demo accounts (local only)

| Account   | Email               | Password |
| --------- | ------------------- | -------- |
| Non-owner | visitor@example.com | password |

The seeder creates both accounts. To create your own owner, run `php artisan tinker`, then:
$u = App\Models\User::create(['name' => 'Me', 'email' => 'me@example.com', 'password' => 'choose-a-password']);
$u->forceFill(['is_owner' => true, 'email_verified_at' => now()])->save();

Automated tests: `php artisan test --filter=ProjectTest`

## Screenshots

Public portfolio:

![Portfolio](screenshots/portfolio.png)

Dashboard (Manage Projects):

![Dashboard](screenshots/dashboard.png)
