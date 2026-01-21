<x-layouts.admin title="Edit Event">

    @if ($errors->any())
        <div class="toast toast-bottom toast-center z-50">
            <ul class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

        <script>
            setTimeout(() => {
                document.querySelector('.toast')?.remove()
            }, 5000)
        </script>
    @endif

    <div class="container mx-auto p-10">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-2xl mb-6">Edit Event</h2>

                <form method="POST"
                      action="{{ route('admin.events.update', $event->id) }}"
                      enctype="multipart/form-data"
                      class="space-y-4">

                    @csrf
                    @method('PUT')

                    <!-- Judul -->
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Judul Event</span>
                        </label>
                        <input type="text"
                               name="judul"
                               class="input input-bordered w-full"
                               value="{{ old('judul', $event->judul) }}"
                               required>
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Deskripsi</span>
                        </label>
                        <textarea name="deskripsi"
                                  class="textarea textarea-bordered w-full h-24"
                                  required>{{ old('deskripsi', $event->deskripsi) }}</textarea>
                    </div>

                    <!-- Tanggal -->
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Tanggal & Waktu</span>
                        </label>
                        <input type="datetime-local"
                               name="tanggal_waktu"
                               class="input input-bordered w-full"
                               value="{{ old('tanggal_waktu', $event->tanggal_waktu->format('Y-m-d\TH:i')) }}"
                               required>
                    </div>

                    <!-- Lokasi -->
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Lokasi</span>
                        </label>
                        <input type="text"
                               name="lokasi"
                               class="input input-bordered w-full"
                               value="{{ old('lokasi', $event->lokasi) }}"
                               required>
                    </div>

                    <!-- Kategori -->
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Kategori</span>
                        </label>
                        <select name="kategori_id" class="select select-bordered w-full" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('kategori_id', $event->kategori_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Gambar -->
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Gambar Event</span>
                        </label>
                        <input type="file" name="gambar" class="file-input file-input-bordered w-full">
                    </div>

                    @if ($event->gambar)
                        <div class="mt-3">
                            <p class="font-semibold mb-2">Preview Gambar</p>
                            <img src="{{ asset('images/events/' . $event->gambar) }}"
                                 class="w-48 rounded-lg shadow">
                        </div>
                    @endif

                    <!-- Action -->
                    <div class="card-actions justify-end mt-6">
                        <a href="{{ route('admin.events.index') }}" class="btn btn-ghost">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</x-layouts.admin>
