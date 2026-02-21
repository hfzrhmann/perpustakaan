@extends('layouts.main')
@section('contents')

<div class="container-fluid py-5">
    <div class="row align-items-center">
        <!-- Gambar -->
        <div class="col-md-6 text-center">
            <img src="{{ asset('img/header/perpus.jpg') }}" alt="Ilustrasi Membaca" class="img-fluid" style="max-height: 400px;">
        </div>

        <!-- Teks -->
        <div class="col-md-6 text-center text-md-start">
            <h3 class="mb-3">Mari Baca Buku Bersama Kami</h3>
            <p class="mb-4">Bacalah buku dengan gembira dan menyenangkan bersama kami</p>
            <a class="btn btn-primary px-5" href="/login">Masuk</a>
        </div>
    </div>
</div>
@endsection