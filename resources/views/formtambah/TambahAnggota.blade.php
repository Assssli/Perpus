<x-home-layout page_title="Tambah Anggota" title="Tambah Anggota">
    <form action="{{ route('anggota.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="{{ @old('nama') }}">
            @error('nama')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="{{ @old('alamat') }}">
            @error('alamat')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-group">
            <label>Nomor Hp</label>
            <input type="text" name="nomor_hp" class="form-control" value="{{ @old('nomor_hp') }}">
            @error('nomor_hp')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div>
            <a href="{{ route('anggota') }}" class="btn btn-secondary">Close</a>
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</x-home-layout>
