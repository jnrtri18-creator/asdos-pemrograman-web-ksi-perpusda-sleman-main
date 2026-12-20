<x-layout>
    <main class="min-h-[calc(100vh-4.5rem)] bg-slate-50">
        <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16 lg:px-12">
            <div class="mb-8 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <header class="max-w-2xl">
                    <h1 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Ini adalah buku</h1>
                    <p class="mt-3 text-base leading-7 text-slate-600">Jelajahi koleksi buku pilihan kami di Perpusda Sleman</p>
                    <div aria-hidden="true" class="mt-6 h-1 w-16 rounded-full bg-gradient-to-r from-sky-600 to-sky-300"></div>
                </header>

                <div class="shrink-0">
                    <a href="{{ route('buku.create') }}"
                        class="inline-flex min-h-11 items-center justify-center rounded-2xl bg-sky-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-sky-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600 active:bg-sky-800">
                        Tambah buku
                    </a>
                </div>
            </div>

            <section aria-labelledby="catalog-filter-heading"
                class="relative mb-8 overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-900/5 sm:p-6">
                <div aria-hidden="true"
                    class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-sky-400/70 to-transparent">
                </div>

                <div class="mb-5 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 id="catalog-filter-heading" class="text-base font-semibold text-slate-900">
                            Cari &amp; Filter Katalog
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Temukan buku berdasarkan kata kunci, genre, atau rentang harga.
                        </p>
                    </div>
                </div>

                <form action="{{ route('buku') }}" method="GET" class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="space-y-1.5">
                            <label for="q" class="block text-sm font-medium text-slate-700">
                                Kata Kunci
                            </label>
                            <input type="text" id="q" name="q"
                                value="{{ old('q', $filters['q']) }}"
                                placeholder="Cari judul atau deskripsi..."
                                @error('q') aria-invalid="true" aria-describedby="q-error" @enderror
                                class="min-h-11 w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-4 focus:ring-sky-500/10 {{ $errors->has('q') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                            @error('q')
                                <p id="q-error" role="alert" class="text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="genre_id" class="block text-sm font-medium text-slate-700">
                                Genre
                            </label>
                            <select id="genre_id" name="genre_id"
                                @error('genre_id') aria-invalid="true" aria-describedby="genre_id-error" @enderror
                                class="min-h-11 w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:ring-4 focus:ring-sky-500/10 {{ $errors->has('genre_id') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                                <option value="">Semua Genre</option>
                                @foreach ($genres as $genre)
                                    <option value="{{ $genre->id }}" @selected((string) old('genre_id', $filters['genre_id']) === (string) $genre->id)>
                                        {{ $genre->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('genre_id')
                                <p id="genre_id-error" role="alert" class="text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="harga_min" class="block text-sm font-medium text-slate-700">
                                Harga Minimum
                            </label>
                            <input type="number" id="harga_min" name="harga_min"
                                value="{{ old('harga_min', $filters['harga_min']) }}"
                                min="0" step="1" placeholder="Contoh: 50000"
                                @error('harga_min') aria-invalid="true" aria-describedby="harga_min-error" @enderror
                                class="min-h-11 w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-4 focus:ring-sky-500/10 {{ $errors->has('harga_min') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                            @error('harga_min')
                                <p id="harga_min-error" role="alert" class="text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="harga_max" class="block text-sm font-medium text-slate-700">
                                Harga Maksimum
                            </label>
                            <input type="number" id="harga_max" name="harga_max"
                                value="{{ old('harga_max', $filters['harga_max']) }}"
                                min="0" step="1" placeholder="Contoh: 150000"
                                @error('harga_max') aria-invalid="true" aria-describedby="harga_max-error" @enderror
                                class="min-h-11 w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-4 focus:ring-sky-500/10 {{ $errors->has('harga_max') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                            @error('harga_max')
                                <p id="harga_max-error" role="alert" class="text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-sm text-slate-600">
                            @if ($bukuList->total() > 0)
                                Menampilkan
                                <span class="font-semibold text-slate-900">{{ $bukuList->firstItem() }}–{{ $bukuList->lastItem() }}</span>
                                dari
                                <span class="font-semibold text-slate-900">{{ $bukuList->total() }}</span>
                                buku
                            @else
                                Menampilkan <span class="font-semibold text-slate-900">0</span> dari
                                <span class="font-semibold text-slate-900">0</span> buku
                            @endif
                        </p>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <a href="{{ route('buku') }}"
                                class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                                Reset
                            </a>
                            <button type="submit"
                                class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-sky-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600 active:bg-sky-800">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.04 6.04a7.5 7.5 0 0 0 10.61 10.61Z" />
                                </svg>
                                Terapkan Filter
                            </button>
                        </div>
                    </div>
                </form>
            </section>

            @if ($bukuList->isNotEmpty())
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($bukuList as $buku)
                        <x-card :buku="$buku" />
                    @endforeach
                </div>

                @if ($bukuList->hasPages())
                    <nav aria-label="Navigasi halaman katalog" class="mt-10">
                        {{ $bukuList->links() }}
                    </nav>
                @endif
            @else
                <section
                    class="rounded-2xl border border-dashed border-sky-200 bg-white px-6 py-14 text-center shadow-sm shadow-slate-900/5">
                    <div
                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-sky-100 bg-sky-50 text-sky-700">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>

                    @if ($hasActiveFilters)
                        <h2 class="mt-4 text-lg font-semibold text-slate-900">Tidak ada buku yang cocok</h2>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-600">
                            Coba ubah kata kunci pencarian, pilih genre lain, atau longgarkan rentang harga yang
                            digunakan.
                        </p>
                        <div class="mt-6">
                            <a href="{{ route('buku') }}"
                                class="inline-flex min-h-11 items-center justify-center rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-sky-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                                Reset Filter
                            </a>
                        </div>
                    @else
                        <h2 class="mt-4 text-lg font-semibold text-slate-900">Koleksi buku masih kosong</h2>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-600">
                            Belum ada buku yang tersimpan dalam katalog Perpusda Sleman saat ini.
                        </p>
                        <div class="mt-6">
                            <a href="{{ route('buku.create') }}"
                                class="inline-flex min-h-11 items-center justify-center rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-sky-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                                Tambah buku pertama
                            </a>
                        </div>
                    @endif
                </section>
            @endif
        </div>
    </main>
</x-layout>
