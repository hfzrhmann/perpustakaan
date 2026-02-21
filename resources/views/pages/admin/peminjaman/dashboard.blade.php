@extends('layouts.admin.main')
@section('contents')
<section class="py-1">
    <div class="container">
        <!-- Judul -->
        <div class="row">
            <div class="col text-center text-primary">
                <h3>PEMINJAMAN BUKU PERPUSTAKAAN</h3>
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
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>    
        @endif
        <!-- Aksi dan Pencarian -->
        <section style="background-color: #e3edd1;"> 
            <div class="row my-3 p-3 rounded" >
                <div class="col-md-8 mb-2 mb-md-0">
                </div>
                <div class="col-md-4">
                    <form action="/admin/peminjaman_buku" method="get" class="d-flex">
                        <input type="text" id="cari" name="cari" class="form-control me-1" placeholder="Cari..." value="{{ request('cari') }}">
                        <button class="btn btn-primary text-dark"><i class="bi bi-search"></i></button>
                    </form>
                </div>
            </div>
    
            <!-- Table -->
            <sl class="table-responsive mx-2">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-success rounded-2">
                        <tr>
                            <th>No</th>
                            <th>Gambar Anggota</th>
                            <th>Kode Anggota</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Peminjaman</th>
                            <th>Tanggal Pengembalian</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($minjamList as $i => $minjam)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            @if ($minjam->member->gambar)
                                <td><img src="{{ asset('storage/'. $minjam->member->gambar) }}" alt="{{ $minjam->member->nama }}" class="img-thumbnail" style="width: 48px;"></td>
                            @else
                                <td><img src="{{ asset('img/buku/icon-gambar.png') }}" alt="default" class="img-thumbnail" style="width: 48px;"></td>
                            @endif
                            <td>{{ $minjam->member->kode_anggota }}</td>
                            <td>{{ ucwords($minjam->member->nama) }}</td>
                            <td>{{ ucwords($minjam->book->judul_buku) }}</td>
                            <td>{{ $minjam->peminjaman ?? '-' }}</td>
                            <td>{{ $minjam->pengembalian ?? '-' }}</td>
                            <td>
                                <a href="/admin/peminjaman_buku/{{ $minjam->id }}/edit" class="badge bg-success"><i class="bi bi-pencil-square"></i></a>
                                <form action="/admin/peminjaman_buku/{{ $minjam->id }}" method="post" class="d-inline">
                                    @method('delete')
                                    @csrf
                                    <button class="badge bg-danger border-0" onclick="return confirm('Yakin hapus data peminjam?')"><i class="bi bi-trash3"></i></button>
                                </form>
                                <a href="#" class="text-danger"></a>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <p>Data peminjaman belum tersedia. Mohon tunggu hingga ada transaksi.</p>
                                </td>
                            </tr>
                        @endforelse()
                    </tbody>
                </table>
            </sl>
    
            <!-- Pagination -->
            <div class="row align-items-center mx-3">
                <div class="pagination d-flex col-md-6 mb-2 mb-md-0 d-flex align-items-center gap-2">
                    {{-- Tombol Sebelumnya --}}
                    @if ($minjamList->onFirstPage())
                        <span>Sebelumnya</span>
                    @else
                        <a href="{{ $minjamList->previousPageUrl() }}" class="btn btn-light"> Sebelumnya</a>
                    @endif
                
                    {{-- Nomor Halaman --}}
                    @php
                        $currentPage = $minjamList->currentPage();
                        $lastPage = $minjamList->lastPage();
                    @endphp
                
                    {{-- Selalu tampilkan halaman 1 --}}
                    @if ($currentPage > 3)
                        <a href="{{ $minjamList->url(1) }}">1</a>
                        <span>...</span>
                    @endif
                
                    {{-- Tampilkan range halaman di sekitar halaman saat ini --}}
                    @for ($page = max(1, $currentPage - 1); $page <= min($lastPage, $currentPage + 1); $page++)
                        @if ($page == $currentPage)
                            <span class="fw-bold">{{ $page }}</span>
                        @else
                            <a href="{{ $minjamList->url($page) }}">{{ $page }}</a>
                        @endif
                    @endfor
                
                    {{-- Titik-titik sebelum halaman terakhir --}}
                    @if ($currentPage < $lastPage - 2)
                        <span>...</span>
                    @endif
                
                    {{-- Tampilkan halaman terakhir jika belum masuk dalam rentang --}}
                    @if ($currentPage < $lastPage - 1)
                        <a href="{{ $minjamList->url($lastPage) }}">{{ $lastPage }}</a>
                    @endif
                
                    {{-- Tombol Berikutnya --}}
                    @if ($minjamList->hasMorePages())
                        <a href="{{ $minjamList->nextPageUrl() }}" class="btn btn-light">Berikutnya</a>
                    @else
                        <span>Berikutnya</span>
                    @endif
                </div>
                <div class="col-md-6 text-md-end text-center">
                    <strong>{{ $minjamList->firstItem() }} Hingga {{ $minjamList->lastItem() }} Dari Total {{ $minjamList->total() }} Peminjaman Buku</strong>
                </div>
            </div>
            <br>
        </div>
    </section>
</section>

@endsection