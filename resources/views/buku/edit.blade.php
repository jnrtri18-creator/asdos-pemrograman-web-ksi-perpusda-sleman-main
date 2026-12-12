<x-layout>
    <main class="min-h-[calc(100vh-4.5rem)] bg-slate-50">
        <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16 lg:px-12">
            <nav aria-label="Navigasi kembali" class="mb-6">
                <a href="{{ route('buku') }}"
                    class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-600 shadow-sm shadow-slate-900/5 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Kembali ke Daftar Buku
                </a>
            </nav>

            <header class="mb-10 max-w-2xl">
                <h1 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Edit Buku</h1>
                <p class="mt-3 text-base leading-7 text-slate-600">Perbarui judul, genre, harga, deskripsi, dan cover buku
                    yang tersimpan di koleksi Perpusda Sleman.</p>
                <div aria-hidden="true" class="mt-6 h-1 w-16 rounded-full bg-gradient-to-r from-sky-600 to-sky-300">
                </div>
            </header>

            <section
                class="relative max-w-2xl overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm shadow-slate-900/5 sm:p-8"
                aria-labelledby="edit-buku-form-heading">
                <div aria-hidden="true"
                    class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-sky-400/70 to-transparent">
                </div>

                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sky-100 bg-sky-50 text-sky-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </div>
                        <div>
                            <h2 id="edit-buku-form-heading"
                                class="text-lg font-semibold leading-6 tracking-tight text-slate-900">Detail Buku</h2>
                            <p class="mt-1 text-sm text-slate-500">Ubah informasi buku di bawah ini lalu simpan
                                perubahan.</p>
                        </div>
                    </div>

                    @if ($buku)
                        <span
                            class="inline-flex items-center rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-600">
                            ID #{{ $buku->id }}
                        </span>
                    @endif
                </div>

                <div aria-hidden="true" class="my-6 h-px bg-gradient-to-r from-sky-200 via-slate-200 to-transparent">
                </div>

                @if (session('pesan-gagal'))
                    <div role="alert"
                        class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('pesan-gagal') }}
                    </div>
                @endif

                <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6" aria-labelledby="edit-buku-form-heading">
                    @csrf
                    @method('PUT')

                    <div class="space-y-2">
                        <label for="judul" class="block text-sm font-medium text-slate-700">
                            Judul Buku <span aria-hidden="true" class="text-red-600">*</span>
                        </label>
                        <input type="text" id="judul" name="judul"
                            value="{{ old('judul', $buku->judul ?? '') }}" placeholder="Contoh: Laskar Pelangi" required
                            enterkeyhint="next" aria-describedby="judul-help @error('judul') judul-error @enderror"
                            @error('judul') aria-invalid="true" @enderror
                            class="min-h-12 w-full rounded-lg border bg-white px-3.5 py-3 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-4 focus:ring-sky-500/10 sm:text-sm {{ $errors->has('judul') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                        <p id="judul-help" class="text-xs text-slate-500">Pastikan judul buku sudah sesuai sebelum
                            menyimpan.</p>
                        @error('judul')
                            <p id="judul-error" role="alert" class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="genre_id" class="block text-sm font-medium text-slate-700">
                            Genre Buku <span aria-hidden="true" class="text-red-600">*</span>
                        </label>
                        <select id="genre_id" name="genre_id" required
                            aria-describedby="genre_id-help @error('genre_id') genre_id-error @enderror"
                            @error('genre_id') aria-invalid="true" @enderror
                            class="min-h-12 w-full rounded-lg border bg-white px-3.5 py-3 text-base text-slate-900 outline-none transition focus:ring-4 focus:ring-sky-500/10 sm:text-sm {{ $errors->has('genre_id') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                            @foreach ($genres as $genre)
                                <option value="{{ $genre->id }}" @selected((string) old('genre_id', $buku->genre_id) === (string) $genre->id)>
                                    {{ $genre->name }}
                                </option>
                            @endforeach
                        </select>
                        <p id="genre_id-help" class="text-xs text-slate-500">Pilih genre buku atau pertahankan genre
                            saat ini.</p>
                        @error('genre_id')
                            <p id="genre_id-error" role="alert" class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="harga" class="block text-sm font-medium text-slate-700">
                            Harga Buku <span aria-hidden="true" class="text-red-600">*</span>
                        </label>
                        <input type="number" id="harga" name="harga"
                            value="{{ old('harga', $buku->harga ?? '') }}" min="0" step="1"
                            placeholder="Contoh: 85000" required enterkeyhint="next"
                            aria-describedby="harga-help @error('harga') harga-error @enderror"
                            @error('harga') aria-invalid="true" @enderror
                            class="min-h-12 w-full rounded-lg border bg-white px-3.5 py-3 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-4 focus:ring-sky-500/10 sm:text-sm {{ $errors->has('harga') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                        <p id="harga-help" class="text-xs text-slate-500">Masukkan harga buku dalam Rupiah tanpa titik
                            atau koma.</p>
                        @error('harga')
                            <p id="harga-error" role="alert" class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="deskripsi" class="block text-sm font-medium text-slate-700">
                            Deskripsi Buku <span aria-hidden="true" class="text-red-600">*</span>
                        </label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"
                            placeholder="Tuliskan sinopsis atau ringkasan singkat isi buku..." required enterkeyhint="done"
                            aria-describedby="deskripsi-help @error('deskripsi') deskripsi-error @enderror"
                            @error('deskripsi') aria-invalid="true" @enderror
                            class="min-h-28 w-full rounded-lg border bg-white px-3.5 py-3 text-base leading-6 text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-4 focus:ring-sky-500/10 sm:text-sm {{ $errors->has('deskripsi') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">{{ old('deskripsi', $buku->deskripsi ?? '') }}</textarea>
                        <p id="deskripsi-help" class="text-xs text-slate-500">Perbarui ringkasan isi atau informasi
                            singkat buku.</p>
                        @error('deskripsi')
                            <p id="deskripsi-error" role="alert" class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-3">
                        <label for="gambar_cover" class="block text-sm font-medium text-slate-700">
                            Cover Buku
                        </label>

                        <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                            @if ($buku->coverUrl())
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                    <img src="{{ $buku->coverUrl() }}" alt="Cover {{ $buku->judul }}"
                                        class="h-36 w-28 shrink-0 rounded-lg border border-slate-200 bg-white object-cover shadow-sm">
                                    <div class="space-y-2">
                                        <p class="text-sm font-medium text-slate-800">Cover tersimpan saat ini</p>
                                        <p class="text-xs leading-5 text-slate-500">Biarkan kolom unggahan di bawah
                                            kosong jika ingin mempertahankan cover ini.</p>
                                        <a href="{{ route('buku.cover.download', $buku) }}"
                                            class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-sky-200 bg-white px-3 py-1.5 text-xs font-medium text-sky-800 shadow-xs transition hover:border-sky-300 hover:bg-sky-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                            </svg>
                                            Unduh Cover
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-center gap-3.5">
                                    <div
                                        class="flex h-16 w-14 shrink-0 items-center justify-center rounded-lg border border-sky-100 bg-white text-sky-600 shadow-xs">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6"
                                            viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-700">Belum ada cover tersimpan</p>
                                        <p class="mt-0.5 text-xs text-slate-500">Anda dapat mengunggah gambar cover
                                            baru di bawah ini (opsional).</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <input type="file" id="gambar_cover" name="gambar_cover"
                            accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp"
                            aria-describedby="gambar_cover-help @error('gambar_cover') gambar_cover-error @enderror"
                            @error('gambar_cover') aria-invalid="true" @enderror
                            class="block w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-700 outline-none transition file:mr-4 file:rounded-lg file:border-0 file:bg-sky-50 file:px-3.5 file:py-2 file:text-sm file:font-semibold file:text-sky-700 hover:file:bg-sky-100 focus:ring-4 focus:ring-sky-500/10 {{ $errors->has('gambar_cover') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                        <p id="gambar_cover-help" class="text-xs text-slate-500">Opsional. Unggah gambar JPEG/JPG, PNG,
                            atau WebP (maksimal 2 MB) untuk mengganti cover.</p>
                        @error('gambar_cover')
                            <p id="gambar_cover-error" role="alert" class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div
                        class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-end">
                        <a href="{{ route('buku') }}"
                            class="inline-flex min-h-12 items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-3 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex min-h-12 items-center justify-center rounded-lg bg-sky-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600 active:bg-sky-800">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>
</x-layout>
