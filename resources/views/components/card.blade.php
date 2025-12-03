<div>
    <div id="dashboard" class="mb-4">
        <h2>Overview</h2>
        <div class="row">
            <div class="col-md-3">
                <a href="{{ route('anggota') }}" class="text-white" style="text-decoration: none;">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-header">
                            <span data-feather="users" class="mr-2"></span> Anggota
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $totalAnggota }}</h5>
                            <p class="card-text">Anggota Aktif</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('buku') }}" class="text-white" style="text-decoration: none;">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-header">
                            <span data-feather="book" class="mr-2"></span> Buku
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Total: {{ $totalBuku }}</h5>
                            <p class="card-text">Buku tersedia</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('peminjaman') }}" class="text-white" style="text-decoration: none;">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-header">
                            <span data-feather="file-text" class="mr-2"></span> Dipinjam
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Active: {{ $totalDipinjam }}</h5>
                            <p class="card-text">Buku Dipinjam</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('pengembalian') }}" class="text-white" style="text-decoration: none;">
                    <div class="card text-white bg-danger mb-3">
                        <div class="card-header">
                            <span data-feather="clock" class="mr-2"></span> Kembali
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Terlambat: {{ $totalTerlambat }}</h5>
                            <p class="card-text">Buku Terlambat</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

</div>
