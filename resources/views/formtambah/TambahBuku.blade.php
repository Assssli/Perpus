<x-home-layout page_title="Tambah Buku" title="Tambah Buku">
    <form action="{{ route('buku.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Judul Buku </label>
            <input type="text" name="judul_buku" class="form-control" value="{{ @old('judul_buku') }}">
            @error('judul_buku')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-group">
            <label>Pengarang</label>
            <input type="text" name="pengarang" class="form-control" value="{{ @old('pengarang') }}">
            @error('pengarang')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-group">
            <label>Penerbit</label>
            <input type="text" name="penerbit" class="form-control" value="{{ @old('penerbit') }}">
            @error('penerbit')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-group">
            <label>Tahun Terbit</label>
            <input type="text" name="tahun_terbit" class="form-control" value="{{ @old('tahun_terbit') }}">
            @error('tahun_terbit')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="{{ @old('stok') }}">
            @error('stok')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div>
            <a href="{{ route('buku') }}" class="btn btn-secondary">Close</a>
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</x-home-layout>
