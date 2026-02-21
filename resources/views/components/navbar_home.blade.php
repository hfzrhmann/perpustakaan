<div>
   <nav class="navbar navbar-expand-lg bg-body-dark">
        <div class="container">
            <a class="navbar-brand" href="#"><img src="{{ asset('img/header/logo perpus nasional.png') }}" alt="Perpustakaan Nasional" width="60" height="50"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-between" id="navbarNavAltMarkup">
                <!-- Menu Tengah -->
                <div class="mx-auto d-flex">
                    <div class="navbar-nav">
                        <a class="nav-link {{ Request()->is('/') ? 'active' : ''}}" aria-current="page" href="/">Beranda</a>
                        <a class="nav-link {{ Request()->is('informasi') ?  'active' : '' }}" href="/informasi">Informasi</a>
                        <a class="nav-link {{ Request()->is('layanan') ?  'active' : '' }}" href="/layanan">Layanan</a>
                        <a class="nav-link {{ Request()->is('pustakawan') ?  'active' : '' }}" href="/pustakawan">Pustakawan</a>
                        <a class="nav-link {{ Request()->is('kontak') ?  'active' : '' }}" href="/kontak">Kontak</a>
                    </div>
                </div>         
                <!-- Tombol Masuk Kanan -->
                <a class="btn btn-primary" href="/login">Masuk</a>
            </div>
        </div>
    </nav>
</div>