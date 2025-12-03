<x-home-layout page_title="Edit Anggota">
    <form action="{{ route('update.anggota', $data->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-groub">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ @old('nama', $data->nama) }}">
            @error('nama')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-groub">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="{{ @old('alamat', $data->alamat) }}">
            @error('alamat')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-groub">
            <label>Nomor HP</label>
            <input type="text" name="nomor_hp" class="form-control" value="{{ @old('alamat', $data->nomor_hp) }}">
            @error('nomor_hp')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>

        <a href="{{ route('anggota') }}" class="btn btn-secondary">Close</a>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

</x-home-layout>
