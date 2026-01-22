<x-layouts.admin title="Tipe Pembayaran">

    <div class="container mx-auto p-10">
        <div class="card bg-base-100 shadow">
            <div class="card-body">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="card-title text-2xl">Tipe Pembayaran</h2>
                    <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                        Tambah
                    </a>
                </div>

                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Tipe Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama_tipe_pembayaran }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center">Data kosong</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>

</x-layouts.admin>