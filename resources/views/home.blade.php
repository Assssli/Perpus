<x-HomeLayout title="home">
    @include('components.card')
    <div class="row">

        <div class="col-md-6 mb-3">
            <a href="{{ route('TambahPeminjaman') }}" class="btn btn-secondary btn-lg btn-block py-4 font-weight-bold"
                style="font-size:22px">
                📚 Pinjam Buku
            </a>
        </div>

        <div class="col-md-6 mb-3">
            <a href="{{ route('TambahPengembalian') }}" class="btn btn-secondary btn-lg btn-block py-4 font-weight-bold"
                style="font-size:22px">
                🔁 Pengembalian Buku
            </a>
        </div>

    </div>
    {{-- {{ route('pinjam.create') }} --}}
    {{-- {{ route('kembali.create') }} --}}

</x-HomeLayout>
