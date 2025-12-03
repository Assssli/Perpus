<div>
    <nav class="col-md-2 bg-dark sidebar">
        <div class="sidebar-sticky">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="text-white nav-link  {{ Request::routeIs('home') ? 'active' : '' }} "
                        href="{{ route('home') }}">
                        <span data-feather="home"></span>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ Request::routeIs('anggota') ? 'active' : '' }}"
                        href="{{ route('anggota') }}">
                        <span data-feather="users"></span>
                        Daftar Anggota
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ Request::routeIs('buku') ? 'active' : '' }}"
                        href="{{ route('buku') }}">
                        <span data-feather="book"></span>
                        Daftar Buku
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ Request::routeIs('peminjaman') ? 'active' : '' }}"
                        href="{{ route('peminjaman') }}">
                        <span data-feather="file"></span>
                        Daftar Peminjaman
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ Request::routeIs('pengembalian') ? 'active' : '' }}"
                        href="{{ route('pengembalian') }}">
                        <span data-feather="check-circle"></span>
                        Daftar Pengembalian
                    </a>

                    @role('admin')
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Request::routeIs('user') ? 'active' : '' }}"
                            href="{{ route('user') }}">
                            <span data-feather="user"></span>
                            Daftar Petugas
                        </a>
                    </li>
                @endrole
            </ul>
        </div>
    </nav>

</div>
