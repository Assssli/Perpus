<x-home-layout title="Kelola Buku">
    <div class="card">
        <div class="card-header">
            Kelola Buku
        </div>

        <div class="card-body">
            @if (session()->has('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            <form action="{{ route('buku') }}" method="GET" class="mb-3">
                <input type="text" name="cari" class="form-control"
                    placeholder="Cari Judul buku / Pengarang  / Penerbit .." value="{{ request('cari') }}">
            </form>
            <div class="table-responsive">
                <a href="{{ route('TambahBuku') }}" class="btn btn-primary">tambah</a>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Judul Buku</th>
                            <th scope="col">Pengarang</th>
                            <th scope="col">Penerbit</th>
                            {{-- <th scope="col">password</th> --}}
                            <th scope="col">Tahun Terbit</th>
                            <th scope="col">Stok</th>
                            <th>proses</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($buku as $data)
                            <tr>
                                <td scope="row">{{ $loop->iteration }}</td>
                                <td>{{ $data->judul_buku }}</td>
                                <td>{{ $data->pengarang }}</td>
                                <td>{{ $data->penerbit }}</td>
                                <td>{{ $data->tahun_terbit }}</td>
                                <td>{{ $data->stok }}</td>
                                {{-- <td>{{ $data->level }}</td> --}}
                                <td>
                                    <a href="{{ route('edit.buku', $data->id) }}" class="btn btn-sm btn-info">ubah</a>
                                    <button class="btn btn-danger btn-sm" data-toggle="modal"
                                        data-target="#deleteUser{{ $data->id }}">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                            <x-modal-delete :id="$data->id" :nama="$data->nama" :route="route('buku.delete', $data->id)" />
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $buku->links() }}
        </div>
</x-home-layout>
