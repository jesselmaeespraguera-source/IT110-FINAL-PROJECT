Personal Portfolio with Admin Dashboard

IT 110 Final Project: Caraga State University
Name: Jessel Mae Ramos
Repository: https://github.com/jesselmaeespraguera-source/IT110-FINAL-PROJECT
Video demonstration: PASTE YOUR VIDEO LINK HERE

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

Open http://localhost:8000.

Database:
SQLite, stored in `database/database.sqlite`. Tables: `users` (with an `is_owner` column) and `projects` (`title`, `description`, `category`, `project_url`).

## Demo accounts (local only)

| Account   | Email               | Password |
| --------- | ------------------- | -------- |
| Owner     | owner@example.com   | password |
| Non-owner | visitor@example.com | password |

The seeder creates both accounts. To create your own owner, run `php artisan tinker`, then:

```
$u = App\Models\User::create(['name' => 'Me', 'email' => 'me@example.com', 'password' => 'choose-a-password']);
$u->forceFill(['is_owner' => true, 'email_verified_at' => now()])->save();
```

## Screenshots

Public portfolio:

![Portfolio](screenshots/portfolio.png)

Dashboard (Manage Projects):

![Dashboard](screenshots/dashboard.png)

## Browser checks

| Check                                                                              | Result             |
| ---------------------------------------------------------------------------------- | ------------------ |
| Add, edit and delete a project; each change appears on the portfolio after refresh | WRITE WHAT YOU SAW |
| Project without a title shows a message and saves nothing                          | WRITE WHAT YOU SAW |
| Signed-out visitor is asked to sign in at /projects                                | WRITE WHAT YOU SAW |
| Signed-in non-owner gets 403 at /projects                                          | WRITE WHAT YOU SAW |
| Portfolio and dashboard usable at phone and desktop widths                         | WRITE WHAT YOU SAW |

Automated tests: `php artisan test --filter=ProjectTest`
