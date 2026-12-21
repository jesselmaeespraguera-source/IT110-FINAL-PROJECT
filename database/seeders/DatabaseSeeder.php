<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo accounts for local testing. Both use the password "password".
        foreach (['owner@example.com' => true, 'visitor@example.com' => false] as $email => $isOwner) {
            User::factory()->create(['name' => $isOwner ? 'Owner' : 'Visitor', 'email' => $email])
                ->forceFill(['is_owner' => $isOwner])->save();
        }

        Project::create([
            'title' => 'Personal Portfolio',
            'description' => 'A portfolio with a private dashboard, built with Laravel, Inertia and Vue.',
            'category' => 'Web app',
        ]);
    }
}
