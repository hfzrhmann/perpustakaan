@extends('layouts.admin.main')
@section('contents')
    <section class="py-1">
    <div class="container">
        <!-- Judul -->
        <div class="row">
            <div class="col text-center text-primary">
                <h3>AKUN ANGGOTA PERPUSTAKAAN</h3>
            </div>
        </div>
        @if (session()->has('success'))
            <div class="alert alert-primary alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>    
        @endif
        @if (session()->has('errors'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('errors') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>    
        @endif
        <!-- Aksi dan Pencarian -->
        <section style="background-color: #e3edd1;"> 
            <div class="row my-3 p-3 rounded" >
                <div class="col-md-8 mb-2 mb-md-0">
                    <a href="/admin/akun_anggota/create" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambah</a>
                </div>
                <div class="col-md-4">
                    <form action="/admin/akun_anggota" method="get" class="d-flex">
                        <input type="text" id="cari" name="cari" class="form-control me-1" placeholder="Cari..." value="{{ request('cari') }}">
                        <button type="submit" class="btn btn-primary text-dark"><i class="bi bi-search"></i></button>
                    </form>
                </div>
            </div>
    
            <!-- Table -->
            <div class="table-responsive mx-2">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-success rounded-2">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Anggota</th>
                            <th>Kode Login</th>
                            <th>Email</th>
                            <th>Nomor Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($akunAnggotaList as $i => $anggota)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            @if ($anggota->gambar)
                                <td><img src="{{ asset('storage/'. $anggota->gambar) }}" alt="{{ $anggota->nama }}" class="img-thumbnail" style="width: 48px;"></td>
                            @else
                                <td><img src="{{ asset('img/user/icon-profil.png') }}" alt="default" class="img-thumbnail" style="width: 48px;"></td>
                            @endif
                            <td>{{ ucwords($anggota->nama) }}</td>
                            <td>{{ $anggota->kode_login }}</td>
                            <td>{{ $anggota->email }}</td>
                            <td>{{ $anggota->no_hp }}</td>
                            <td>
                                <a href="/admin/akun_anggota/{{ $anggota->slug }}/edit" class="badge bg-success"><i class="bi bi-pencil-square"></i></a>
                                <a href="/admin/akun_anggota/edit_password/{{ $anggota->slug }}/edit" class="badge bg-warning"><i class="bi bi-key"></i></a>
                                <form action="/admin/akun_anggota/{{ $anggota->slug }}" method="post" class="d-inline">
                                    @method('delete')
                                    @csrf
                                    <button class="badge bg-danger border-0" onclick="return confirm('Yakin hapus data anggota?') "><i class="bi bi-trash3"></i></button>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <p>Akun anggota belum tersedia. Silakan tambahkan data anggota terlebih dahulu.</p>
                                </td>
                            </tr>
                        @endforelse
                </table>
            </div>

            <!-- Pagination -->
            <div class="row align-items-center mx-3">
                <div class="pagination d-flex col-md-6 mb-2 mb-md-0 d-flex align-items-center gap-2">
                    {{-- Tombol Sebelumnya --}}
                    @if ($akunAnggotaList->onFirstPage())
                        <span>Sebelumnya</span>
                    @else
                        <a href="{{ $akunAnggotaList->previousPageUrl() }}" class="btn btn-light"> Sebelumnya</a>
                    @endif
                
                    {{-- Nomor Halaman --}}
                    @php
                        $currentPage = $akunAnggotaList->currentPage();
                        $lastPage = $akunAnggotaList->lastPage();
                    @endphp
                
                    {{-- Selalu tampilkan halaman 1 --}}
                    @if ($currentPage > 3)
                        <a href="{{ $akunAnggotaList->url(1) }}">1</a>
                        <span>...</span>
                    @endif
                
                    {{-- Tampilkan range halaman di sekitar halaman saat ini --}}
                    @for ($page = max(1, $currentPage - 1); $page <= min($lastPage, $currentPage + 1); $page++)
                        @if ($page == $currentPage)
                            <span class="fw-bold">{{ $page }}</span>
                        @else
                            <a href="{{ $akunAnggotaList->url($page) }}">{{ $page }}</a>
                        @endif
                    @endfor
                
                    {{-- Titik-titik sebelum halaman terakhir --}}
                    @if ($currentPage < $lastPage - 2)
                        <span>...</span>
                    @endif
                
                    {{-- Tampilkan halaman terakhir jika belum masuk dalam rentang --}}
                    @if ($currentPage < $lastPage - 1)
                        <a href="{{ $akunAnggotaList->url($lastPage) }}">{{ $lastPage }}</a>
                    @endif
                
                    {{-- Tombol Berikutnya --}}
                    @if ($akunAnggotaList->hasMorePages())
                        <a href="{{ $akunAnggotaList->nextPageUrl() }}" class="btn btn-light">Berikutnya</a>
                    @else
                        <span>Berikutnya</span>
                    @endif
                </div>
                <div class="col-md-6 text-md-end text-center">
                    <strong>{{ $akunAnggotaList->firstItem() }} Hingga {{ $akunAnggotaList->lastItem() }} Dari Total {{ $akunAnggotaList->total() }} Akun Anggota</strong>
                </div>
            </div>
            <br>
        </section>
    </div>
</section>
@endsection