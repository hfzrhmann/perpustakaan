<div class="bg-light">
    <div class="p-3" style="background-color: #C9E9D2; min-height: 100vh;">
        <div class="text-center mb-4">
            <img class="img-fluid w-50" src="{{ asset('img/header/logo perpus nasional.png') }}" alt="Perpustakaan Nasional">
        </div>
        <!-- Menu Utama -->
        <nav class="nav flex-column text-center">
            <a class="nav-link {{ Request()->is('admin/dashboard') ? 'bg-primary text-white' : '' }} p-2" href="/admin/dashboard"> Dashboard </a>
            <a class="nav-link {{ Request()->is('admin/buku*') ? 'bg-primary text-white' : '' }} p-2" href="/admin/buku"> Tambah Buku </a>
            <a class="nav-link {{ Request()->is('admin/peminjaman_buku*') ? 'bg-primary text-white' : '' }} p-2" href="/admin/peminjaman_buku"> Peminjaman Buku </a>
            <!-- Dropdown: Laporan -->
            <div>
                <a class="nav-link dropdown-toggle {{ Request()->is('admin/data_buku') ? 'bg-primary text-white' : '' }} {{ Request()->is('admin/data_peminjaman_buku') ? 'bg-primary text-white' : '' }} {{ Request()->is('admin/data_anggota') ? 'bg-primary text-white' : '' }} p-2" type="button" data-bs-toggle="dropdown" aria-expanded="false"> Laporan</a>
                <ul class="dropdown-menu navbar-link text-center" style="width: 15%; background-color: #C9E9D2;">
                    <li><a class="nav-link {{ Request()->is('admin/data_buku') ? 'bg-primary text-white' : '' }} mt-2 p-2" href="/admin/data_buku">Data Buku</a></li>
                    <li><a class="nav-link {{ Request()->is('admin/data_peminjaman_buku') ? 'bg-primary text-white' : '' }} mt-3 p-2" href="/admin/data_peminjaman_buku">Data Peminjaman Buku</a></li>
                    <li><a class="nav-link {{ Request()->is('admin/data_anggota') ? 'bg-primary text-white' : '' }} mt-3 p-2" href="/admin/data_anggota">Data Anggota</a></li>
                </ul>
            </div>

            <!-- Dropdown: Manajemen Akun -->
                <div>
                    <a class="nav-link dropdown-toggle {{ Request()->is('admin/akun_anggota*') ? 'bg-primary text-white' : '' }} {{ Request()->is('admin/akun_petugas*') ? 'bg-primary text-white' : '' }} p-2"
                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Manajemen Akun
                    </a>
                    <ul class="dropdown-menu navbar-link text-center" style="width: 15%; background-color: #C9E9D2;">
                        <li><a class="nav-link {{ Request()->is('admin/akun_anggota*') ? 'bg-primary text-white' : '' }} mt-2 p-2" href="/admin/akun_anggota">Akun Anggota</a></li>
                        <li><a class="nav-link {{ Request()->is('admin/akun_petugas*') ? 'bg-primary text-white' : '' }} mt-3 p-2" href="/admin/akun_petugas">Akun Petugas</a></li>
                    </ul>
                </div>
            <a class="nav-link mt-2 {{ Request()->is('admin/profile*') ? 'bg-primary text-white' : '' }} p-2" href="/admin/profile">Profil</a>
        </nav>
    </div>
</div>
