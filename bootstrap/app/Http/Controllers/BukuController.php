<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class BukuController extends Controller
{
    public function index(): View
    {
        return view('buku.index', [
            'bukuList' => Buku::with('genre')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('buku.create', [
            'genres' => Genre::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBook($request, requireCover: true);
        $coverPath = $request->file('gambar_cover')->store('buku/cover', 'public');
        $data['gambar_cover'] = $coverPath;

        try {
            Buku::create($data);
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($coverPath);

            throw $exception;
        }

        return redirect()->route('buku');
    }

    public function edit(Buku $buku): View
    {
        return view('buku.edit', [
            'buku' => $buku,
            'genres' => Genre::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $data = $this->validateBook($request, requireCover: false);
        unset($data['gambar_cover']);

        $oldCoverPath = $buku->gambar_cover;
        $newCoverPath = null;

        if ($request->hasFile('gambar_cover')) {
            $newCoverPath = $request->file('gambar_cover')->store('buku/cover', 'public');
            $data['gambar_cover'] = $newCoverPath;
        }

        try {
            $buku->update($data);
        } catch (Throwable $exception) {
            if ($newCoverPath !== null) {
                Storage::disk('public')->delete($newCoverPath);
            }

            throw $exception;
        }

        if ($newCoverPath !== null && filled($oldCoverPath) && $oldCoverPath !== $newCoverPath && Storage::disk('public')->exists($oldCoverPath)) {
            Storage::disk('public')->delete($oldCoverPath);
        }

        return redirect()->route('buku');
    }

    public function downloadCover(Buku $buku): StreamedResponse
    {
        if (blank($buku->gambar_cover) || ! Storage::disk('public')->exists($buku->gambar_cover)) {
            abort(404);
        }

        return Storage::disk('public')->download(
            $buku->gambar_cover,
            $this->buildCoverDownloadFilename($buku),
        );
    }

    public function buku(): View
    {
        return $this->index();
    }

    /**
     * @return array<string, mixed>
     */
    private function validateBook(Request $request, bool $requireCover): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'string', 'max:255'],
            'genre_id' => ['required', 'integer', 'exists:genres,id'],
            'gambar_cover' => [
                $requireCover ? 'required' : 'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'genre_id.required' => 'Genre buku wajib dipilih.',
            'genre_id.exists' => 'Genre yang dipilih tidak valid.',
            'gambar_cover.required' => 'Gambar cover buku wajib diunggah.',
            'gambar_cover.image' => 'File cover harus berupa gambar.',
            'gambar_cover.mimes' => 'Format gambar cover harus JPEG/JPG, PNG, atau WebP.',
            'gambar_cover.max' => 'Ukuran gambar cover maksimal 2 MB.',
        ]);
    }

    private function buildCoverDownloadFilename(Buku $buku): string
    {
        $slug = Str::slug($buku->judul);
        $baseName = $slug !== '' ? "cover-{$slug}" : "cover-buku-{$buku->id}";
        $extension = pathinfo((string) $buku->gambar_cover, PATHINFO_EXTENSION);

        return $extension !== '' ? "{$baseName}.{$extension}" : $baseName;
    }
}
