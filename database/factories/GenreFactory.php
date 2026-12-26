<?php

namespace Database\Factories;

use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Genre>
 */
class GenreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        /** @var array<int, string> $curatedGenres */
        $curatedGenres = [
            'Umum',
            'Fiksi',
            'Nonfiksi',
            'Pengembangan Diri',
            'Sejarah',
            'Sains & Teknologi',
            'Biografi',
            'Sastra',
            'Pendidikan',
            'Ekonomi & Bisnis',
            'Filsafat',
            'Kesehatan',
            'Seni & Budaya',
            'Anak & Remaja',
            'Agama & Spiritualitas',
            'Hukum & Politik',
        ];

        $existingNames = Genre::query()->pluck('name')->all();
        $availableNames = array_values(array_diff($curatedGenres, $existingNames));

        $name = $availableNames !== []
            ? fake()->randomElement($availableNames)
            : 'Kategori '.fake()->unique()->numberBetween(1000, 99999);

        return [
            'name' => $name,
        ];
    }
}
