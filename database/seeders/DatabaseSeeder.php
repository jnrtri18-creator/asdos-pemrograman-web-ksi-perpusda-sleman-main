<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            GenreSeeder::class,
        ]);

        $genres = Genre::all();

        if (! app()->runningUnitTests() && ! Storage::disk('public')->exists('buku/cover/sample-cover.png')) {
            $logoPath = public_path('images/perpusda-sleman-logo.png');

            if (is_file($logoPath)) {
                Storage::disk('public')->put('buku/cover/sample-cover.png', (string) file_get_contents($logoPath));
            }
        }

        Buku::factory()->count(24)->recycle($genres)->create();
        Buku::factory()->count(6)->tanpaCover()->recycle($genres)->create();
    }
}
