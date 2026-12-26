<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! User::query()->where('email', 'januar@gmail.com')->exists()) {
            User::factory()->create([
                'name' => 'Januar',
                'email' => 'januar@gmail.com',
                'password' => 'password',
            ]);
        }

        if (! User::query()->where('email', 'pustakawan@perpusda-sleman.test')->exists()) {
            User::factory()->pustakawan()->create();
        }
    }
}
