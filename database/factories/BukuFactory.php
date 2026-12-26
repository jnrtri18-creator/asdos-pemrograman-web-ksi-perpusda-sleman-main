<?php

namespace Database\Factories;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Buku>
 */
class BukuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        /** @var array<int, string> $judulUtama */
        $judulUtama = [
            'Jejak Literasi Nusantara',
            'Cahaya di Lereng Merapi',
            'Panduan Praktis Pemrograman Web',
            'Filosofi Hidup Tenang',
            'Sejarah Perpustakaan Sleman',
            'Mengenal Sains Sehari-hari',
            'Arsitektur Aplikasi Modern',
            'Kisah Penjelajah Samudra',
            'Ekonomi Kreatif Daerah',
            'Catatan Senja di Yogyakarta',
            'Seni Mengelola Waktu',
            'Bumi dan Langit Khatulistiwa',
            'Dasar-Dasar Basis Data',
            'Biografi Tokoh Pendidikan',
            'Antologi Cerita Pendek',
            'Kiat Membangun Kebiasaan Baik',
        ];

        /** @var array<int, string> $subjudul */
        $subjudul = [
            'Edisi Pustaka',
            'Seri Pengantar',
            'Panduan Lengkap',
            'Refleksi Kritis',
            'Catatan Lapangan',
            'Kajian Populer',
            'Edisi Revisi',
            'Ringkasan Materi',
        ];

        /** @var array<int, string> $temaDeskripsi */
        $temaDeskripsi = [
            'Mengulas gagasan utama secara runtut dengan contoh penerapan yang dekat dengan pembaca masa kini.',
            'Menghadirkan kisah inspiratif dan refleksi mendalam mengenai perjalanan tokoh menghadapi perubahan zaman.',
            'Disusun sebagai bacaan referensi yang mudah dipahami bagi pelajar, mahasiswa, dan pembaca umum.',
            'Memadukan riset sejarah lokal, wawancara narasumber, serta catatan budaya masyarakat Sleman dan sekitarnya.',
            'Memberikan langkah praktis untuk meningkatkan keterampilan berpikir kritis dan produktivitas harian.',
        ];

        $topik = fake()->randomElement($judulUtama);
        $judul = $topik.' - '.fake()->randomElement($subjudul);
        $deskripsi = 'Buku ini membahas '.Str::lower($topik).'. '.fake()->randomElement($temaDeskripsi);

        return [
            'judul' => $judul,
            'harga' => fake()->numberBetween(5, 50) * 5000,
            'deskripsi' => Str::limit($deskripsi, 250, ''),
            'genre_id' => $this->getRandomRecycledModel(Genre::class)?->getKey()
                ?? Genre::query()->inRandomOrder()->value('id')
                ?? Genre::factory(),
            'gambar_cover' => 'buku/cover/sample-cover.png',
        ];
    }

    /**
     * Indicate that the book does not have a cover image.
     */
    public function tanpaCover(): static
    {
        return $this->state(fn (array $attributes) => [
            'gambar_cover' => null,
        ]);
    }
}
