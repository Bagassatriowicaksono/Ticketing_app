<x-layouts.admin title="Manajemen Event">

    @if (session('success'))
        <div class="toast toast-bottom toast-center">
            <div class="alert alert-success">
                <span>{{ session('success') }}</span>
            </div>
        </div>

        <script>
            setTimeout(() => {
                document.querySelector('.toast')?.remove()
            }, 3000)
        </script>
    @endif

    <div class="container mx-auto p-10">
        <div class="flex mb-4">
            <h1 class="text-3xl font-semibold">Manajemen Event</h1>
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary ml-auto">
                Tambah Event
            </a>
        </div>

        <div class="overflow-x-auto rounded-box bg-white p-5 shadow">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="w-1/3">Judul</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($events as $index => $event)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $event->judul }}</td>
                            <td>{{ $event->kategori->nama ?? '-' }}</td>
                            <td>{{ $event->tanggal_waktu->format('d M Y') }}</td>
                            <td>{{ $event->lokasi }}</td>
                            <td class="flex gap-2">
                                <a href="{{ route('admin.events.show', $event->id) }}"
                                   class="btn btn-sm btn-info">
                                    Detail
                                </a>

                                <a href="{{ route('admin.events.edit', $event->id) }}"
                                   class="btn btn-sm btn-primary">
                                    Edit
                                </a>

                                <button
                                    class="btn btn-sm btn-error"
                                    onclick="openDeleteModal({{ $event->id }})">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-gray-500">
                                Tidak ada event tersedia
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Delete Modal -->
    <dialog id="delete_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('DELETE')

            <h3 class="font-bold text-lg">Hapus Event</h3>
            <p class="py-4">Apakah Anda yakin ingin menghapus event ini?</p>

            <div class="modal-action">
                <button type="submit" class="btn btn-error">Hapus</button>
                <button type="button" class="btn" onclick="delete_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <script>
        function openDeleteModal(id) {
            const modal = document.getElementById('delete_modal');
            const form = modal.querySelector('form');

            form.action = `/admin/events/${id}`;
            modal.showModal();
        }
    </script>

</x-layouts.admin>
