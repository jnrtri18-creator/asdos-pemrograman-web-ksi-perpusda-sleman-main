<?php

use App\Models\Buku;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('genre factory generates distinct realistic genre names without duplicate collisions', function () {
    $genres = Genre::factory()->count(8)->create();

    expect($genres)->toHaveCount(8)
        ->and($genres->pluck('name')->unique())->toHaveCount(8);

    $extra = Genre::factory()->count(4)->create();

    expect(Genre::query()->pluck('name')->unique())->toHaveCount(12);
    expect($extra)->toHaveCount(4);
});

test('buku factory reuses existing genres and only creates fallback genre when table is empty', function () {
    expect(Genre::query()->count())->toBe(0);

    $booksFromEmpty = Buku::factory()->count(4)->create();

    expect($booksFromEmpty)->toHaveCount(4)
        ->and(Genre::query()->count())->toBe(1);

    $genrePool = Genre::factory()->count(3)->create();
    $initialGenreCount = Genre::query()->count();

    $recycledBooks = Buku::factory()->count(6)->recycle($genrePool)->create();

    expect(Genre::query()->count())->toBe($initialGenreCount)
        ->and($recycledBooks->pluck('genre_id')->diff($genrePool->pluck('id')))->toBeEmpty();
});

test('buku factory tanpaCover state sets gambar_cover to null and default state avoids external urls', function () {
    $withCover = Buku::factory()->create();
    $withoutCover = Buku::factory()->tanpaCover()->create();

    expect($withCover->gambar_cover)->toBeString()
        ->and($withCover->gambar_cover)->not->toStartWith('http')
        ->and($withoutCover->gambar_cover)->toBeNull();
});

test('user factory pustakawan state works alongside default credentials', function () {
    $pustakawan = User::factory()->pustakawan()->create();

    expect($pustakawan->name)->toBe('Pustakawan Perpusda')
        ->and($pustakawan->email)->toBe('pustakawan@perpusda-sleman.test')
        ->and(Hash::check('password', $pustakawan->password))->toBeTrue();
});

test('database seeder populates users, genres, and 30 books including books without cover', function () {
    $this->seed();

    $defaultUser = User::query()->where('email', 'januar@gmail.com')->first();
    $genres = Genre::all();
    $books = Buku::all();
    $booksWithoutCover = Buku::query()->whereNull('gambar_cover')->get();

    expect($defaultUser)->not->toBeNull()
        ->and($genres->count())->toBeGreaterThanOrEqual(5)
        ->and($genres->count())->toBeLessThanOrEqual(8)
        ->and($books->count())->toBe(30)
        ->and($booksWithoutCover->count())->toBeGreaterThanOrEqual(5)
        ->and($books->pluck('genre_id')->diff($genres->pluck('id')))->toBeEmpty();

    foreach ($books as $book) {
        expect($book->harga)->toBeGreaterThanOrEqual(25000)
            ->and($book->harga)->toBeLessThanOrEqual(250000)
            ->and($book->harga % 5000)->toBe(0);
    }

    $this->post(route('login.store'), [
        'email' => 'januar@gmail.com',
        'password' => 'password',
    ])->assertRedirect(route('beranda'));

    $this->actingAs($defaultUser)
        ->get(route('buku'))
        ->assertOk()
        ->assertSee('Menampilkan')
        ->assertSee('1–9', false)
        ->assertSee('30')
        ->assertSee('page=4')
        ->assertSee('Cover belum tersedia');
});
