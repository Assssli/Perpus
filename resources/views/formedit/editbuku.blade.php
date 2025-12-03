<x-home-layout page_title="Edit User">
    <form action="{{ route('update.buku', $data->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-groub">
            <label>Judul Buku</label>
            <input type="text" name="judul_buku" class="form-control"
                value="{{ @old('judul_buku', $data->judul_buku) }}">
            @error('judul_buku')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-groub">
            <label>Pengarang</label>
            <input type="text" name="pengarang" class="form-control"
                value="{{ @old('pengarang', $data->pengarang) }}">
            @error('pengarang')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-groub">
            <label>Penerbit</label>
            <input type="text" name="penerbit" class="form-control" value="{{ @old('penerbit', $data->penerbit) }}">
            @error('penerbi')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-groub">
            <label>Tahun Terbit</label>
            <input type="text" name="tahun_terbit" class="form-control"
                value="{{ @old('tahun_terbit', $data->tahun_terbit) }}">
            @error('tahun_terbit')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <a href="{{ route('buku') }}" class="btn btn-secondary">Close</a>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

</x-home-layout>
