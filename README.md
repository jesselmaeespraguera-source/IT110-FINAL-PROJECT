# Personal Portfolio with Admin Dashboard (IT 110)

Laravel + Vue Starter Kit (Inertia), FormKit, Form Requests, SQLite.

## Setup
Requires PHP 8.3+, Composer and Node.js.

    composer install
    cp .env.example .env        (Windows: copy .env.example .env)
    php artisan key:generate
    npm install
    npm install @formkit/vue
    php artisan migrate:fresh --seed     (erases existing data)
    composer run dev

Open http://localhost:8000.

## Database
SQLite, stored in `database/database.sqlite` (accept the prompt to create it). Tables: `users` (with `is_owner`) and `projects`.

## Demo accounts (local only)
| Account | Email | Password |
|---|---|---|
| Owner | owner@example.com | password |
| Non-owner | visitor@example.com | password |

To create your own owner, run `php artisan tinker`, then:

    $u = App\Models\User::create(['name' => 'Me', 'email' => 'me@example.com', 'password' => 'choose-a-password']);
    $u->forceFill(['is_owner' => true, 'email_verified_at' => now()])->save();

## Screenshots
(Add your portfolio and dashboard screenshots here.)

## Browser checks
| Check | Result |
|---|---|
| Add, edit, delete appear on the portfolio after refresh | |
| Project without a title shows a message and saves nothing | |
| Signed-out visitor is asked to sign in at /projects | |
| Non-owner gets 403 at /projects | |
| Usable at phone and desktop widths | |

Automated tests: `php artisan test --filter=ProjectTest`
