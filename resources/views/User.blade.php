<x-home-layout title="Kelola User">
    <div class="card">
        <div class="card-header">
            Kelola Petugas
        </div>

        <div class="card-body">
            @if (session()->has('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            <input type="text" class="form-control w-50" placeholder="Cari...">
            <div class="table-responsive">
                <a href="{{ route('TambahUser') }}" class="btn btn-primary">tambah</a>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Email</th>
                            {{-- <th scope="col">password</th> --}}
                            <th scope="col">Level</th>
                            <th>proses</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $data)
                            <tr>
                                <td scope="row">{{ $loop->iteration }}</td>
                                <td>{{ $data->nama }}</td>
                                <td>{{ $data->email }}</td>
                                {{-- <td>{{$data->password}}</td> --}}
                                <td>{{ $data->level }}</td>
                                <td>
                                    <a href="{{ route('edit.user', $data->id) }}" class="btn btn-sm btn-info">ubah</a>
                                    <button class="btn btn-danger btn-sm" data-toggle="modal"
                                        data-target="#deleteUser{{ $data->id }}">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                            <x-modal-delete :id="$data->id" :nama="$data->nama" :route="route('user.delete', $data->id)" />
                        @endforeach
                    </tbody>
                </table>

            </div>

            {{ $users->links() }}


        </div>


</x-home-layout>
