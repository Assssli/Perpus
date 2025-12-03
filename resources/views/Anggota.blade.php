<x-home-layout title="Kelola Anggota">
    <div class="card">
        <div class="card-header">
            Kelola Anggota
        </div>

        <div class="card-body">
            @if (session()->has('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            <form action="{{ route('anggota') }}" method="GET" class="mb-3">
                <input type="text" name="cari" class="form-control" placeholder="Cari nama / alamat / nomor HP..."
                    value="{{ request('cari') }}">
            </form>
            <div class="table-responsive">
                <div>
                    <a href="{{ route('TambahAnggota') }}" class="btn btn-primary">tambah</a>
                </div>
                <div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Alamat</th>
                                <th scope="col">No HP</th>
                                {{-- <th scope="col">password</th> --}}
                                <th scope="col">Status</th>
                                <th>proses</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($anggota as $data)
                                <tr>
                                    <td scope="row">{{ $loop->iteration }}</td>
                                    <td>{{ $data->nama }}</td>
                                    <td>{{ $data->alamat }}</td>
                                    <td>{{ $data->nomor_hp }}</td>
                                    <td>{{ $data->status }}</td>
                                    {{-- <td>{{$data->password}}</td> --}}
                                    {{-- <td>{{ $data->level }}</td> --}}
                                    <td>
                                        <a href="{{ route('edit.anggota', $data->id) }}"
                                            class="btn btn-sm btn-info">ubah</a>
                                        <button class="btn btn-danger btn-sm" data-toggle="modal"
                                            data-target="#deleteUser{{ $data->id }}">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                                <x-modal-delete :id="$data->id" :nama="$data->nama" :route="route('anggota.delete', $data->id)" />
                            @endforeach
                        </tbody>

                    </table>

                </div>
            </div>
            {{ $anggota->links() }}
        </div>
</x-home-layout>
