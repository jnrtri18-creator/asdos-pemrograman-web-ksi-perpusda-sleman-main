<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genres = Genre::all();

        if ($genres->isEmpty()) {
            $genres = Genre::factory()->count(6)->create();
        }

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
