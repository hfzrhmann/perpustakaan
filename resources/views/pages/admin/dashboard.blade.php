@extends('layouts.admin.main')
@section('contents')
     <div class="container">
        <div class="row">
            <div class="col">
                <br>
                <h5>Selamat Datang <b>{{ strtoupper($officer->nama) }}</b>, Sebagai Adminatator Perpustakaan</h5>
            </div>
        </div>

        {{-- data --}}
        <div class="row m-2">
            <div class="col">
                <h2 class="border-bottom border-5 border-primary pb-3">Statistik Pengelolaan Perpustakaan</h2>
            </div>
            <div class="row">
                <div class="col-3">
                    <div class="border rounded-3 bg-primary text-white p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Buku</h4>
                            <p class="mb-0 fs-3">{{ $numberOfBooks }}</p>
                        </div>
                        <div>
                            <h1 class="bi bi-book"></h1>
                        </div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="border bg-success rounded-3 text-white p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Peminjaman</h4>
                            <p class="mb-0 fs-3">{{ $numberOfBorrows }}</p>
                        </div>
                        <div>
                            <h1><i class="bi bi-journal-arrow-down"></i></h1>
                        </div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="border rounded-3 bg-warning text-white p-4 d-flex justify-content-between align-content-center">
                        <div>
                            <h4 class="mb-1">Anggota</h4>
                            <p class="mb-0 fs-3">{{ $numberOfMembers }}</p>
                        </div>
                        <div>
                            <h1><i class="bi bi-people"></i></h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection