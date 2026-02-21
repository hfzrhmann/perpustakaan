<div class="bg-light">
    <div class="p-3" style="background-color: #C9E9D2; min-height: 90vh;">
        <div class="text-center mb-4">
            <img class="img-fluid w-50" src="{{ asset('img/header/logo perpus nasional.png') }}" alt="Perpustakaan Nasional">
        </div>
        <!-- Menu Utama -->
        <nav class="nav flex-column text-center">
            <a class="nav-link {{ Request::is('anggota/dashboard') ? 'bg-primary text-white' : '' }} p-2" href="/anggota/dashboard"> Dashboard </a>
            <a class="nav-link {{ Request::is('anggota/data_buku') ? 'bg-primary text-white' : '' }} p-2" href="/anggota/data_buku"> Data Buku </a>
            <a class="nav-link {{ Request::is('anggota/riwayat_anggota') ? 'bg-primary text-white' : '' }} p-2" href="/anggota/riwayat_anggota"> Riwayat Anggota </a>
            <a class="nav-link mt-2 {{ Request::is('anggota/profil*') ? 'bg-primary text-white' : '' }} p-2" href="/anggota/profil">Profil</a>
        </nav>
    </div>
</div>
