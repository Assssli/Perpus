<x-home-layout title="Kelola Pengembalian">
    <div class="card">
        <div class="card-header">
            Kelola Pengembalian
        </div>

        <div class="card-body">

            @if (session()->has('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session()->has('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table ">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Buku</th>
                            <th>Nama Anggota</th>
                            <th>Tanggal Kembali</th>
                            <th>Denda</th>
                            <th>Proses</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($pengembalian as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->buku->judul_buku }}</td>
                                <td>{{ $data->anggota->nama }}</td>


                                <td>
                                    @if ($data->pengembalian)
                                        {{ \Carbon\Carbon::parse($data->pengembalian->tanggal_kembali)->translatedFormat('l, j F Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if ($data->pengembalian)
                                        Rp {{ number_format($data->pengembalian->denda, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if ($data->status == 'dipinjam')
                                        <form action="{{ route('pengembalian.store', $data->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-success btn-sm">Kembalikan</button>
                                        </form>
                                    @else
                                        <span class="badge bg-success">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{ $pengembalian->links() }}
            </div>
        </div>
    </div>
</x-home-layout>
