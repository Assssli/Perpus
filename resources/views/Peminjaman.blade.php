<x-home-layout title="Kelola Peminjaman ">
    <div class="card">
        <div class="card-header">
            Kelola Peminjaman
        </div>

        <div class="card-body">
            @if (session()->has('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            <form action="{{ route('peminjaman') }}" method="GET" class="mb-3">
                <input type="text" name="cari" class="form-control" placeholder="Cari Buku/Nama Anggota  .."
                    value="{{ request('cari') }}">
            </form>
            <div class="table-responsive">
                {{-- <a href="{{ route('TambahUser') }}" class="btn btn-primary">tambah</a> --}}
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Buku</th>
                            <th scope="col">Nama Anggota</th>
                            <th scope="col">Petugas</th>
                            <th scope="col">Tanggal Pinjam</th>
                            <th scope="col">Tanggal Jatuh Tempo</th>
                            <th scope="col">Status</th>
                            <th>proses</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peminjaman as $data)
                            <tr>
                                <td scope="row">{{ $loop->iteration }}</td>
                                <td>{{ $data->buku->judul_buku }}</td>
                                <td>{{ $data->anggota->nama }}</td>
                                <td>{{ $data->user->nama }}</td>
                                <td>{{ \Carbon\Carbon::parse($data->tanggal_pinjam)->translatedFormat('l, j F Y') }}
                                </td>
                                <td>{{ \Carbon\Carbon::parse($data->tanggal_jatuh_tempo)->translatedFormat('l, j F Y') }}
                                </td>
                                <td>
                                    @if ($data->status == 'dipinjam')
                                        <span class="badge bg-warning">Dipinjam</span>
                                    @else
                                        <span class="badge bg-success">Kembali</span>
                                    @endif
                                </td>
                                <td>

                                    <form action="{{ route('pengembalian.kembalikan') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="buku_id" value="{{ $data->buku_id }}">
                                        <input type="hidden" name="anggota_id" value="{{ $data->anggota_id }}">
                                        <button type="submit" class="btn btn-success btn-sm">
                                            Kembalikan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            {{-- <a href="{{ route('edit.user', $data->id) }}" class="btn btn-sm btn-info">ubah</a> --}}
                            {{-- <button class="btn btn-danger btn-sm" data-toggle="modal"
                                        data-target="#deleteUser{{ $data->id }}">
                                        Hapus
                                    </button> --}}
                            </td>
                            </tr>
                            {{-- <x-modal-delete :id="$data->id" :nama="$data->nama" :route="route('user.delete', $data->id)" /> --}}
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $peminjaman->links() }}
        </div>
</x-home-layout>
