@extends('layouts.admin.main')
@section('contents')
    <section class="py-1">
    <div class="container">
        <!-- Judul -->
        <div class="row">
            <div class="col text-center text-primary">
                <h3>DATA ANGGOTA PERPUSTAKAAN</h3>
            </div>
        </div>

        <!-- Aksi dan Pencarian -->
        <section style="background-color: #e3edd1;"> 
            <div class="row my-3 p-3 rounded" >
                <div class="col-md-8 mb-2 mb-md-0">
                     <a class="btn btn-primary text-black" style="width: 15%" href="/admin/data_anggota/laporan_anggota"><i class="bi bi-filetype-pdf"></i> PDF</a>
                </div>
                <div class="col-md-4">
                    <form action="/admin/data_anggota" method="get" class="d-flex">
                        <input type="text" id="cari" name="cari" class="form-control me-1" placeholder="Cari..." value="{{ request('cari') }}">
                        <button type="submit" class="btn btn-primary text-dark"><i class="bi bi-search"></i></button>
                    </form>
                </div>
            </div>
    
            <!-- Table -->
            <div class="table-responsive mx-2">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Kode Anggota</th>
                            <th>Nama Anggota</th>
                            <th>Tempat Tanggal Lahir</th>
                            <th>Tanggal Lahir</th>
                            <th>Jenis Kelamin</th>
                            <th>Email</th>
                            <th>Nomor Telepon</th>
                            <th>Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($anggotaList as $i => $anggota)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $anggota->kode_anggota }}</td>
                            <td>{{ ucwords($anggota->nama) }}</td>
                            <td>{{ ucwords($anggota->tempat_lahir) }}</td>
                            <td>{{ $anggota->tanggal_lahir }}</td>
                            <td>{{ ucwords($anggota->gender->nama) }}</td>
                            <td>{{ $anggota->email }}</td>
                            <td>{{ $anggota->no_hp }}</td>
                            <td>{{ ucwords($anggota->alamat) }}</td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <p>Data akun anggota belum tersedia, sehingga laporan tidak dapat ditampilkan saat ini.</p>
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
                    @if ($anggotaList->onFirstPage())
                        <span>Sebelumnya</span>
                    @else
                        <a href="{{ $anggotaList->previousPageUrl() }}" class="btn btn-light"> Sebelumnya</a>
                    @endif
                
                    {{-- Nomor Halaman --}}
                    @php
                        $currentPage = $anggotaList->currentPage();
                        $lastPage = $anggotaList->lastPage();
                    @endphp
                
                    {{-- Selalu tampilkan halaman 1 --}}
                    @if ($currentPage > 3)
                        <a href="{{ $anggotaList->url(1) }}">1</a>
                        <span>...</span>
                    @endif
                
                    {{-- Tampilkan range halaman di sekitar halaman saat ini --}}
                    @for ($page = max(1, $currentPage - 1); $page <= min($lastPage, $currentPage + 1); $page++)
                        @if ($page == $currentPage)
                            <span class="fw-bold">{{ $page }}</span>
                        @else
                            <a href="{{ $anggotaList->url($page) }}">{{ $page }}</a>
                        @endif
                    @endfor
                
                    {{-- Titik-titik sebelum halaman terakhir --}}
                    @if ($currentPage < $lastPage - 2)
                        <span>...</span>
                    @endif
                
                    {{-- Tampilkan halaman terakhir jika belum masuk dalam rentang --}}
                    @if ($currentPage < $lastPage - 1)
                        <a href="{{ $anggotaList->url($lastPage) }}">{{ $lastPage }}</a>
                    @endif
                
                    {{-- Tombol Berikutnya --}}
                    @if ($anggotaList->hasMorePages())
                        <a href="{{ $anggotaList->nextPageUrl() }}" class="btn btn-light">Berikutnya</a>
                    @else
                        <span>Berikutnya</span>
                    @endif
                </div>
                <div class="col-md-6 text-md-end text-center">
                    <strong>{{ $anggotaList->firstItem() }} Hingga {{ $anggotaList->lastItem() }} Dari Total {{ $anggotaList->total() }} Data Anggota</strong>
                </div>
            </div>
            <br>
        </section>
    </div>
</section>
@endsection