<x-home-layout page_title="Pengembalian Buku" title="Pengembalian Buku">
    @if (session()->has('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger
        " role="alert">
            {{ session('error') }}
        </div>
    @endif
    <form action="{{ route('pengembalian.kembalikan') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Pilih Buku</label>
            <select name="buku_id" class="form-control" required>
                <option value="">-- Pilih Buku --</option>

                @foreach ($buku as $item)
                    <option value="{{ $item->id }}">
                        {{ $item->judul_buku }}
                    </option>
                @endforeach

            </select>
            @error('buku_id')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-group">
            <label>Pilih Anggota</label>
            <select name="anggota_id" class="form-control" required>
                <option value="">-- Pilih Anggota --</option>

                @foreach ($anggota as $item)
                    <option value="{{ $item->id }}">
                        {{ $item->nama }}
                    </option>
                @endforeach

            </select>
            @error('anggota_id')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <a href="{{ route('home') }}" class="btn btn-secondary">Close</a>
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</x-home-layout>
