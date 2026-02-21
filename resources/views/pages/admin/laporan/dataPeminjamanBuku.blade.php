@extends('layouts.admin.main')
@section('contents')
    <section class="py-1">
    <div class="container">
        <!-- Judul -->
        <div class="row">
            <div class="col text-center text-primary">
                <h3>DATA PEMINJAMAN BUKU PERPUSTAKAAN</h3>
            </div>
        </div>

        <!-- Aksi dan Pencarian -->
        <section style="background-color: #e3edd1;"> 
            <div class="row my-3 p-3 rounded" >
                <div class="col-md-8 mb-2 mb-md-0">
                     <a class="btn btn-primary text-black" style="width: 15%" href="/admin/data_peminjaman_buku/laporan_pemimjaman_buku"><i class="bi bi-filetype-pdf"></i> PDF</a>
                </div>
                <div class="col-md-4">
                    <form action="/admin/data_peminjaman_buku" method="get" class="d-flex">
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
                            <th>Nama Anggota</th>
                            <th>Nama Buku</th>
                            <th>Tanggal Peminjaman</th>
                            <th>Tanggal Pengembalian</th>
                            <th>Nama Petugas</th>
                        </tr>
                    </thead>
                    <tbody>    
                        @forelse ($minjamList as $i => $minjam)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ ucwords($minjam->member->nama) }}</td>
                            <td>{{ ucwords($minjam->book->judul_buku) }}</td>
                            <td>{{ $minjam->peminjaman }}</td>
                            <td>{{ $minjam->pengembalian }}</td>
                            <td>{{ ucwords($minjam->officers->nama ?? '-') }}</td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <p>Data peminjaman buku belum tersedia, sehingga laporan tidak dapat ditampilkan saat ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
    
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
                    <strong>{{ $minjamList->firstItem() }} Hingga {{ $minjamList->lastItem() }} Dari Total {{ $minjamList->total() }} Data Peminjaman</strong>
                </div>
            </div>
            <br>
        </section>
    </div>
</section>
@endsection