<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator as ValidationValidator;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class BukuController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $validator = Validator::make(
            $request->query(),
            [
                'q' => ['nullable', 'string', 'max:100'],
                'genre_id' => ['nullable', 'integer', 'exists:genres,id'],
                'harga_min' => ['nullable', 'integer', 'min:0'],
                'harga_max' => ['nullable', 'integer', 'min:0'],
            ],
            [
                'q.max' => 'Kata kunci pencarian maksimal 100 karakter.',
                'genre_id.integer' => 'Genre yang dipilih tidak valid.',
                'genre_id.exists' => 'Genre yang dipilih tidak ditemukan.',
                'harga_min.integer' => 'Harga minimum harus berupa bilangan bulat.',
                'harga_min.min' => 'Harga minimum tidak boleh kurang dari 0.',
                'harga_max.integer' => 'Harga maksimum harus berupa bilangan bulat.',
                'harga_max.min' => 'Harga maksimum tidak boleh kurang dari 0.',
            ],
        );

        $validator->after(function (ValidationValidator $validator) use ($request): void {
            if ($validator->errors()->hasAny(['harga_min', 'harga_max'])) {
                return;
            }

            $hargaMin = $request->query('harga_min');
            $hargaMax = $request->query('harga_max');

            if (filled($hargaMin) && filled($hargaMax) && (int) $hargaMax < (int) $hargaMin) {
                $validator->errors()->add(
                    'harga_max',
                    'Harga maksimum tidak boleh lebih kecil daripada harga minimum.',
                );
            }
        });

        if ($validator->fails()) {
            return redirect()
                ->route('buku')
                ->withErrors($validator)
                ->withInput($request->query());
        }

        $validated = $validator->validated();
        $search = trim((string) ($validated['q'] ?? ''));
        $genreId = isset($validated['genre_id']) && $validated['genre_id'] !== '' ? (int) $validated['genre_id'] : null;
        $hargaMin = isset($validated['harga_min']) && $validated['harga_min'] !== '' ? (int) $validated['harga_min'] : null;
        $hargaMax = isset($validated['harga_max']) && $validated['harga_max'] !== '' ? (int) $validated['harga_max'] : null;

        $bukuList = Buku::query()
            ->with('genre')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $searchQuery) use ($search): void {
                    $searchQuery->where('judul', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when($genreId !== null, function (Builder $query) use ($genreId): void {
                $query->where('genre_id', $genreId);
            })
            ->when($hargaMin !== null, function (Builder $query) use ($hargaMin): void {
                $query->where('harga', '>=', $hargaMin);
            })
            ->when($hargaMax !== null, function (Builder $query) use ($hargaMax): void {
                $query->where('harga', '<=', $hargaMax);
            })
            ->latest()
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        $hasActiveFilters = $search !== '' || $genreId !== null || $hargaMin !== null || $hargaMax !== null;

        return view('buku.index', [
            'bukuList' => $bukuList,
            'genres' => Genre::query()->orderBy('name')->get(),
            'filters' => [
                'q' => $search,
                'genre_id' => $genreId,
                'harga_min' => $hargaMin,
                'harga_max' => $hargaMax,
            ],
            'hasActiveFilters' => $hasActiveFilters,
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

    public function buku(Request $request): View|RedirectResponse
    {
        return $this->index($request);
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
