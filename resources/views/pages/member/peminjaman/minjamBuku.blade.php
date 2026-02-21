@extends('layouts.member.main')
@section('contents')
<div class="mb-3">
    <h4 class="text-center text-primary">Data Peminjaman Buku</h4>
</div>
<section>
    <div class="row">
        <div class="col-md-6">
            <h5 class="text-primary text-center">Data Anggota</h5>
            <div class="row">
                <div class="col text-center">
                    <h6>Kode Anggota</h6>
                </div>
                <div class="col">
                    <p>{{ $userMember->kode_anggota }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col text-center">
                    <h6>Nama</h6>
                </div>
                <div class="col">
                    <p>{{ $userMember->nama }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col text-center">
                    <h6>Jenis Kelamin<h6>
                </div>
                <div class="col">
                    <p>{{ $userMember->gender->nama }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col text-center">
                    <h6>Nomor Hp</h6>
                </div>
                <div class="col">
                    <p>{{ $userMember->no_hp }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <h5 class="text-primary text-center">Data Buku</h5>
            <div class="row">
                <div class="col text-center">
                    <h6>Kode Buku</h6>
                </div>
                <div class="col">
                    <p>{{ $buku->kode_buku }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col text-center">
                    <h6>Nama Buku</h6>
                </div>
                <div class="col">
                    <p>{{ $buku->judul_buku }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col text-center">
                    <h6>Tahun Terbit</h6>
                </div>
                <div class="col">
                    <p>{{ $buku->tahun_terbit }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col text-center">
                    <h6>pengarang</h6>
                </div>
                <div class="col">
                    <p>{{ $buku->pengarang }}</p>
                </div>
            </div>
        </div>

    </div>
</section>
<form action="/anggota/data_buku" method="POST">
    @csrf
    <div class="mx-5">
        <div class="row align-items-center ">
            <div class="col">
                <input type="hidden" class="form-control" name="member_id" value="{{ old('id',$userMember->id) }}">
            </div>
        </div>
        <div class="row align-items-center ">
            <div class="col">
                <input type="hidden" class="form-control" name="book_id" value="{{ old('id', $buku->id) }}">
            </div>
        </div>
        <div class="col-12 text-end mt-4">
            <a  href="/anggota/data_buku" type="button" class="btn btn-secondary" >Tutup</a>
            <button type="submit" class="btn btn-primary ">Kirim</button>
        </div>
    </div>
</form>

@endsection