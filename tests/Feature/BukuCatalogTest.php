<?php

use App\Models\Buku;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

beforeEach(function () {
    $this->seed();
});

test('catalog paginates up to 9 books per page ordered newest first with summary and pagination links', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get(route('buku'));

    $response->assertOk()
        ->assertSee('Ini adalah buku')
        ->assertSee('Tambah buku')
        ->assertSee('Semua Genre')
        ->assertSee('Menampilkan')
        ->assertSee('1–9', false)
        ->assertSee('dari')
        ->assertSee('50')
        ->assertSee('page=2');

    $paginator = $response->viewData('bukuList');

    expect($paginator)->toBeInstanceOf(LengthAwarePaginator::class)
        ->and($paginator->perPage())->toBe(9)
        ->and($paginator->count())->toBe(9)
        ->and($paginator->total())->toBe(50);
});

test('catalog hides pagination navigation when total books fit on a single page', function () {
    $this->actingAs(User::factory()->create());
    $genre = Genre::query()->where('name', 'Nonfiksi')->firstOrFail();

    Buku::query()->delete();

    foreach (range(1, 5) as $index) {
        Buku::create([
            'judul' => "Buku Tunggal {$index}",
            'harga' => 50000 + ($index * 1000),
            'deskripsi' => 'Deskripsi buku singkat.',
            'genre_id' => $genre->id,
        ]);
    }

    $response = $this->get(route('buku'));

    $response->assertOk()
        ->assertSee('1–5', false)
        ->assertDontSee('Navigasi halaman katalog');
});

test('catalog searches judul or deskripsi with OR grouping combined with genre filter via AND', function () {
    $this->actingAs(User::factory()->create());
    $fiksi = Genre::query()->where('name', 'Fiksi')->firstOrFail();
    $nonfiksi = Genre::query()->where('name', 'Nonfiksi')->firstOrFail();

    $matchTitle = Buku::create([
        'judul' => 'Misteri Andromeda',
        'harga' => 75000,
        'deskripsi' => 'Kisah petualangan klasik.',
        'genre_id' => $nonfiksi->id,
    ]);

    $matchDescription = Buku::create([
        'judul' => 'Catatan Langit',
        'harga' => 85000,
        'deskripsi' => 'Mengulas galaksi Andromeda secara mendalam.',
        'genre_id' => $nonfiksi->id,
    ]);

    $wrongGenre = Buku::create([
        'judul' => 'Andromeda Fiksi',
        'harga' => 90000,
        'deskripsi' => 'Eksplorasi Andromeda dalam cerita fiksi.',
        'genre_id' => $fiksi->id,
    ]);

    $response = $this->get(route('buku', [
        'q' => 'Andromeda',
        'genre_id' => $nonfiksi->id,
    ]));

    $response->assertOk()
        ->assertSee($matchTitle->judul)
        ->assertSee($matchDescription->judul)
        ->assertDontSee($wrongGenre->judul)
        ->assertSee('value="Andromeda"', false)
        ->assertSee('value="'.$nonfiksi->id.'" selected', false);
});

test('catalog ignores blank keyword and returns all books', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get(route('buku', ['q' => '   ']));

    $response->assertOk();

    expect($response->viewData('bukuList')->total())->toBe(50);
});

test('catalog filters by minimum and maximum price inclusively', function () {
    $this->actingAs(User::factory()->create());
    $umum = Genre::query()->where('name', 'Umum')->firstOrFail();

    Buku::query()->delete();

    $freeBook = Buku::create([
        'judul' => 'Buku Gratis',
        'harga' => 0,
        'deskripsi' => 'Gratis untuk dibaca.',
        'genre_id' => $umum->id,
    ]);
    $minBound = Buku::create([
        'judul' => 'Buku Batas Bawah',
        'harga' => 70000,
        'deskripsi' => 'Pas batas minimum.',
        'genre_id' => $umum->id,
    ]);
    $midBook = Buku::create([
        'judul' => 'Buku Tengah',
        'harga' => 95000,
        'deskripsi' => 'Di tengah rentang.',
        'genre_id' => $umum->id,
    ]);
    $maxBound = Buku::create([
        'judul' => 'Buku Batas Atas',
        'harga' => 120000,
        'deskripsi' => 'Pas batas maksimum.',
        'genre_id' => $umum->id,
    ]);
    $tooExpensive = Buku::create([
        'judul' => 'Buku Mahal',
        'harga' => 150000,
        'deskripsi' => 'Di atas batas maksimum.',
        'genre_id' => $umum->id,
    ]);

    $this->get(route('buku', ['harga_min' => 0, 'harga_max' => 70000]))
        ->assertOk()
        ->assertSee($freeBook->judul)
        ->assertSee($minBound->judul)
        ->assertDontSee($midBook->judul);

    $this->get(route('buku', ['harga_min' => 100000]))
        ->assertOk()
        ->assertSee($maxBound->judul)
        ->assertSee($tooExpensive->judul)
        ->assertDontSee($midBook->judul);

    $this->get(route('buku', ['harga_max' => 70000]))
        ->assertOk()
        ->assertSee($freeBook->judul)
        ->assertSee($minBound->judul)
        ->assertDontSee($midBook->judul);

    $this->get(route('buku', ['harga_min' => 70000, 'harga_max' => 120000]))
        ->assertOk()
        ->assertSee($minBound->judul)
        ->assertSee($midBook->judul)
        ->assertSee($maxBound->judul)
        ->assertDontSee($freeBook->judul)
        ->assertDontSee($tooExpensive->judul);
});

test('pagination preserves active search and filter query parameters', function () {
    $this->actingAs(User::factory()->create());
    $nonfiksi = Genre::query()->where('name', 'Nonfiksi')->firstOrFail();

    foreach (range(1, 12) as $index) {
        Buku::create([
            'judul' => "Sains Terpadu {$index}",
            'harga' => 80000,
            'deskripsi' => 'Referensi sains populer.',
            'genre_id' => $nonfiksi->id,
        ]);
    }

    $pageOne = $this->get(route('buku', [
        'q' => 'Sains',
        'genre_id' => $nonfiksi->id,
        'harga_min' => 50000,
        'harga_max' => 100000,
    ]));

    $pageOne->assertOk()
        ->assertSee('1–9', false)
        ->assertSee('12')
        ->assertSee('q=Sains')
        ->assertSee('genre_id='.$nonfiksi->id)
        ->assertSee('harga_min=50000')
        ->assertSee('harga_max=100000')
        ->assertSee('page=2');

    $pageTwo = $this->get(route('buku', [
        'q' => 'Sains',
        'genre_id' => $nonfiksi->id,
        'harga_min' => 50000,
        'harga_max' => 100000,
        'page' => 2,
    ]));

    $pageTwo->assertOk()
        ->assertSee('10–12', false)
        ->assertSee('12')
        ->assertSee('value="Sains"', false)
        ->assertSee('value="50000"', false)
        ->assertSee('value="100000"', false);
});

test('catalog shows informative empty state and reset filter action when no books match', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get(route('buku', ['q' => 'JudulYangTidakPernahAdaXYZ']));

    $response->assertOk()
        ->assertSee('Tidak ada buku yang cocok')
        ->assertSee('Reset Filter');
});

test('catalog validates invalid query parameters and displays clear validation messages', function (array $query, string $errorKey) {
    $this->actingAs(User::factory()->create());

    $response = $this->get(route('buku', $query));

    $response->assertRedirect(route('buku'))
        ->assertSessionHasErrors($errorKey);
})->with([
    'keyword exceeds 100 characters' => [['q' => str_repeat('a', 101)], 'q'],
    'nonexistent genre id' => [['genre_id' => 999999], 'genre_id'],
    'negative harga_min' => [['harga_min' => -1], 'harga_min'],
    'non-integer harga_min' => [['harga_min' => 'abc'], 'harga_min'],
    'negative harga_max' => [['harga_max' => -500], 'harga_max'],
    'harga_max smaller than harga_min' => [['harga_min' => 100000, 'harga_max' => 50000], 'harga_max'],
]);

test('validation error redirect preserves submitted input values and renders error message', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->followingRedirects()->get(route('buku', [
        'q' => 'bumi',
        'harga_min' => 100000,
        'harga_max' => 50000,
    ]));

    $response->assertOk()
        ->assertSee('Harga maksimum tidak boleh lebih kecil daripada harga minimum.')
        ->assertSee('value="bumi"', false)
        ->assertSee('value="100000"', false)
        ->assertSee('value="50000"', false);
});
