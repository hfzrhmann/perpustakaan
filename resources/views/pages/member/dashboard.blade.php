@extends('layouts.member.main')
@section('contents')
    <div class="container">
        <div class="row">
            <div class="col">
                <br>
                <h5>Selamat Datang <b>{{ strtoupper($userMember->nama) }}</b>, Sebagai Anggota Perpustakaan</h5>
            </div>
        </div>
        <div class="row m-2">
            <div class="col">
                <h3 class="border-bottom border-4 border-primary pb-3">Statistik Buku Perpustakaan</h3>
            </div>
            <div class="row">
                <div class="col-3">
                    <div class="border bg-primary rounded-3 text-white p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Buku</h4>
                            <p class="mb-0 fs-4">{{ $numberOfBooks }}</p>
                        </div>
                        <div>
                            <p class="fs-1"><i class="bi bi-book"></i></p>
                        </div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="border bg-success rounded-3 text-white p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Peminjaman</h4>
                            <p class="mb-0 fs-3">{{ $numberOfMembers }}</p>
                        </div>
                        <div>
                            <p class="fs-1"><i class="bi bi-journal-arrow-down"></i></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection