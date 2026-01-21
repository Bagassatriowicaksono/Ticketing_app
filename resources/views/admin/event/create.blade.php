<x-layouts.admin title="Tambah Tipe Pembayaran">

    @if ($errors->any())
        <div class="toast toast-bottom toast-center">
            <ul class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

        <script>
            setTimeout(() => {
                document.querySelector('.toast')?.remove()
            }, 3000)
        </script>
    @endif

    <div class="container mx-auto p-10">
        <div class="card bg-base-100 shadow">
            <div class="card-body">
                <h2 class="card-title text-2xl mb-6">Tambah Tipe Pembayaran</h2>

                <form method="POST" action="{{ route('admin.tipe-pembayaran.store') }}">
                    @csrf

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Nama Tipe Pembayaran</span>
                        </label>
                        <input
                            type="text"
                            name="nama"
                            class="input input-bordered w-full"
                            placeholder="Contoh: Transfer Bank"
                            value="{{ old('nama') }}"
                            required
                        >
                    </div>

                    <div class="card-actions justify-end mt-6">
                        <a href="{{ route('admin.tipe-pembayaran.index') }}" class="btn btn-ghost">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

</x-layouts.admin>
