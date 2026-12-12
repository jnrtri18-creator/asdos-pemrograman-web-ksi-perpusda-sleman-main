<?php

use App\Models\Buku;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->seed();
});

test('guests are redirected to login for book management and cover download routes', function () {
    $buku = Buku::query()->firstOrFail();

    $this->get(route('buku'))->assertRedirect(route('login'));
    $this->get(route('buku.create'))->assertRedirect(route('login'));
    $this->post(route('buku.store'))->assertRedirect(route('login'));
    $this->get(route('buku.edit', $buku))->assertRedirect(route('login'));
    $this->put(route('buku.update', $buku))->assertRedirect(route('login'));
    $this->get(route('buku.cover.download', $buku))->assertRedirect(route('login'));
});

test('create form renders genre options and multipart file upload input', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get(route('buku.create'));

    $response->assertOk()
        ->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('name="genre_id"', false)
        ->assertSee('name="gambar_cover"', false)
        ->assertSee('Fiksi')
        ->assertSee('Nonfiksi')
        ->assertSee('Pengembangan Diri');
});

test('authenticated user can store a book with valid genre and cover image', function (string $filename, string $expectedExtension) {
    $this->actingAs(User::factory()->create());
    $genre = Genre::query()->where('name', 'Nonfiksi')->firstOrFail();
    $file = UploadedFile::fake()->image($filename, 200, 300);

    $response = $this->post(route('buku.store'), [
        'judul' => 'Sejarah Sleman Baru',
        'harga' => 95000,
        'deskripsi' => 'Catatan lengkap perkembangan literasi daerah Sleman.',
        'genre_id' => $genre->id,
        'gambar_cover' => $file,
    ]);

    $response->assertRedirect(route('buku'));

    $buku = Buku::query()->where('judul', 'Sejarah Sleman Baru')->firstOrFail();

    expect($buku->genre_id)->toBe($genre->id)
        ->and($buku->gambar_cover)->toStartWith('buku/cover/')
        ->and($buku->gambar_cover)->toEndWith('.'.$expectedExtension)
        ->and(str_contains($buku->gambar_cover, storage_path()))->toBeFalse();

    Storage::disk('public')->assertExists($buku->gambar_cover);
})->with([
    'jpeg image' => ['cover.jpeg', 'jpg'],
    'jpg image' => ['cover.jpg', 'jpg'],
    'png image' => ['cover.png', 'png'],
    'webp image' => ['cover.webp', 'webp'],
]);

test('store validates required cover, genre, supported formats, and max file size', function () {
    $this->actingAs(User::factory()->create());
    $initialCount = Buku::query()->count();

    $response = $this->post(route('buku.store'), [
        'judul' => 'Tanpa Cover dan Genre',
        'harga' => 50000,
        'deskripsi' => 'Deskripsi singkat buku.',
    ]);

    $response->assertSessionHasErrors(['genre_id', 'gambar_cover']);
    expect(Buku::query()->count())->toBe($initialCount);
});

test('store rejects invalid genre id', function () {
    $this->actingAs(User::factory()->create());
    $file = UploadedFile::fake()->image('cover.jpg');

    $response = $this->post(route('buku.store'), [
        'judul' => 'Buku Genre Tidak Valid',
        'harga' => 50000,
        'deskripsi' => 'Deskripsi buku.',
        'genre_id' => 999999,
        'gambar_cover' => $file,
    ]);

    $response->assertSessionHasErrors(['genre_id']);
    $this->assertDatabaseMissing('bukus', ['judul' => 'Buku Genre Tidak Valid']);
    expect(Storage::disk('public')->allFiles('buku/cover'))->toBeEmpty();
});

test('store rejects unsupported cover file types and files over 2 MB', function (Closure $makeFile) {
    $this->actingAs(User::factory()->create());
    $genre = Genre::query()->firstOrFail();
    $file = $makeFile();

    $response = $this->post(route('buku.store'), [
        'judul' => 'Buku Cover Ditolak',
        'harga' => 75000,
        'deskripsi' => 'Deskripsi buku dengan cover tidak valid.',
        'genre_id' => $genre->id,
        'gambar_cover' => $file,
    ]);

    $response->assertSessionHasErrors(['gambar_cover']);
    $this->assertDatabaseMissing('bukus', ['judul' => 'Buku Cover Ditolak']);
    expect(Storage::disk('public')->allFiles('buku/cover'))->toBeEmpty();
})->with([
    'gif image' => [fn () => UploadedFile::fake()->image('cover.gif')],
    'pdf document' => [fn () => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf')],
    'svg vector' => [fn () => UploadedFile::fake()->createWithContent('cover.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>')],
    'image over 2 MB' => [fn () => UploadedFile::fake()->image('huge.jpg')->size(2049)],
]);

test('edit form preselects current genre and shows stored cover preview or fallback', function () {
    $this->actingAs(User::factory()->create());
    $genre = Genre::query()->where('name', 'Pengembangan Diri')->firstOrFail();
    $coverPath = UploadedFile::fake()->image('existing.png')->store('buku/cover', 'public');

    $bukuWithCover = Buku::create([
        'judul' => 'Buku Dengan Cover',
        'harga' => 65000,
        'deskripsi' => 'Memiliki cover.',
        'genre_id' => $genre->id,
        'gambar_cover' => $coverPath,
    ]);

    $bukuWithoutCover = Buku::query()->whereNull('gambar_cover')->firstOrFail();

    $this->get(route('buku.edit', $bukuWithCover))
        ->assertOk()
        ->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('value="'.$genre->id.'" selected', false)
        ->assertSee($coverPath)
        ->assertSee(route('buku.cover.download', $bukuWithCover));

    $this->get(route('buku.edit', $bukuWithoutCover))
        ->assertOk()
        ->assertSee('Belum ada cover tersimpan');
});

test('updating book without new cover preserves existing cover and updates genre and fields', function () {
    $this->actingAs(User::factory()->create());
    $oldGenre = Genre::query()->where('name', 'Fiksi')->firstOrFail();
    $newGenre = Genre::query()->where('name', 'Nonfiksi')->firstOrFail();
    $coverPath = UploadedFile::fake()->image('keep.jpg')->store('buku/cover', 'public');

    $buku = Buku::create([
        'judul' => 'Judul Awal',
        'harga' => 45000,
        'deskripsi' => 'Deskripsi awal.',
        'genre_id' => $oldGenre->id,
        'gambar_cover' => $coverPath,
    ]);

    $response = $this->put(route('buku.update', $buku), [
        'judul' => 'Judul Diperbarui',
        'harga' => 55000,
        'deskripsi' => 'Deskripsi diperbarui.',
        'genre_id' => $newGenre->id,
    ]);

    $response->assertRedirect(route('buku'));

    $buku->refresh();

    expect($buku->judul)->toBe('Judul Diperbarui')
        ->and($buku->harga)->toBe(55000)
        ->and($buku->genre_id)->toBe($newGenre->id)
        ->and($buku->gambar_cover)->toBe($coverPath);

    Storage::disk('public')->assertExists($coverPath);
});

test('updating book with new cover stores new file and deletes old cover file', function () {
    $this->actingAs(User::factory()->create());
    $genre = Genre::query()->firstOrFail();
    $oldCoverPath = UploadedFile::fake()->image('old-cover.jpg')->store('buku/cover', 'public');

    $buku = Buku::create([
        'judul' => 'Buku Ganti Cover',
        'harga' => 70000,
        'deskripsi' => 'Akan diganti covernya.',
        'genre_id' => $genre->id,
        'gambar_cover' => $oldCoverPath,
    ]);

    $newFile = UploadedFile::fake()->image('new-cover.webp');

    $response = $this->put(route('buku.update', $buku), [
        'judul' => 'Buku Ganti Cover',
        'harga' => 70000,
        'deskripsi' => 'Cover telah diperbarui.',
        'genre_id' => $genre->id,
        'gambar_cover' => $newFile,
    ]);

    $response->assertRedirect(route('buku'));

    $buku->refresh();

    expect($buku->gambar_cover)->not->toBe($oldCoverPath)
        ->and($buku->gambar_cover)->toStartWith('buku/cover/')
        ->and($buku->gambar_cover)->toEndWith('.webp');

    Storage::disk('public')->assertMissing($oldCoverPath);
    Storage::disk('public')->assertExists($buku->gambar_cover);
});

test('updating book with invalid cover fails validation and keeps old cover intact', function () {
    $this->actingAs(User::factory()->create());
    $genre = Genre::query()->firstOrFail();
    $oldCoverPath = UploadedFile::fake()->image('old.png')->store('buku/cover', 'public');

    $buku = Buku::create([
        'judul' => 'Buku Tetap Aman',
        'harga' => 80000,
        'deskripsi' => 'Cover lama harus tetap ada.',
        'genre_id' => $genre->id,
        'gambar_cover' => $oldCoverPath,
    ]);

    $response = $this->put(route('buku.update', $buku), [
        'judul' => 'Judul Baru Gagal',
        'harga' => 80000,
        'deskripsi' => 'Tidak boleh berubah.',
        'genre_id' => $genre->id,
        'gambar_cover' => UploadedFile::fake()->create('malware.txt', 10, 'text/plain'),
    ]);

    $response->assertSessionHasErrors(['gambar_cover']);

    $buku->refresh();

    expect($buku->judul)->toBe('Buku Tetap Aman')
        ->and($buku->gambar_cover)->toBe($oldCoverPath);

    Storage::disk('public')->assertExists($oldCoverPath);
});

test('book index displays cover image and download button for books with cover and fallback for books without cover', function () {
    $this->actingAs(User::factory()->create());
    $genre = Genre::query()->firstOrFail();
    $coverPath = UploadedFile::fake()->image('display.jpg')->store('buku/cover', 'public');

    $bukuWithCover = Buku::create([
        'judul' => 'Buku Tampil Cover',
        'harga' => 90000,
        'deskripsi' => 'Buku dengan gambar cover.',
        'genre_id' => $genre->id,
        'gambar_cover' => $coverPath,
    ]);

    $response = $this->get(route('buku'));

    $response->assertOk()
        ->assertSee($coverPath)
        ->assertSee(route('buku.cover.download', $bukuWithCover))
        ->assertSee('Unduh Cover')
        ->assertSee('Cover belum tersedia');
});

test('authenticated user can download book cover as attachment named from book title', function () {
    $this->actingAs(User::factory()->create());
    $genre = Genre::query()->firstOrFail();
    $coverPath = UploadedFile::fake()->image('cover.png')->store('buku/cover', 'public');

    $buku = Buku::create([
        'judul' => 'Laskar Pelangi Edisi Khusus',
        'harga' => 110000,
        'deskripsi' => 'Novel legendaris.',
        'genre_id' => $genre->id,
        'gambar_cover' => $coverPath,
    ]);

    $response = $this->get(route('buku.cover.download', $buku));

    $response->assertOk()
        ->assertDownload('cover-laskar-pelangi-edisi-khusus.png');
});

test('download cover returns 404 when cover path is null or missing from storage', function () {
    $this->actingAs(User::factory()->create());
    $genre = Genre::query()->firstOrFail();

    $bukuWithoutCover = Buku::query()->whereNull('gambar_cover')->firstOrFail();
    $bukuMissingFile = Buku::create([
        'judul' => 'Buku File Hilang',
        'harga' => 50000,
        'deskripsi' => 'Path ada tapi file hilang.',
        'genre_id' => $genre->id,
        'gambar_cover' => 'buku/cover/tidak-ada.jpg',
    ]);

    $this->get(route('buku.cover.download', $bukuWithoutCover))->assertNotFound();
    $this->get(route('buku.cover.download', $bukuMissingFile))->assertNotFound();
});
