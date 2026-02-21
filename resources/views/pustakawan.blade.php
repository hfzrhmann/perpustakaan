@extends('layouts.main')
@section('contents')
    <div class="container">
    <div class="row mt-2">
        <div class="col">
            <h2>Profil Pustakawan</h2>
        </div>
    </div>
    <div class="row mt-5">
        <div class="col-md-3 text-center">
            <img src="{{ asset('img/pustakawan/icon-profil.png') }}" alt="" width="100" height="90" class="mx-auto d-block">
        </div>
            <div class="col-md-3 ">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item active" aria-current="true">Admin</li>
                    <li class="list-group-item">jabatan : Pustakawan</li>
                    <li class="list-group-item mb-5">Email : admin@admin.com</li>
                </ul>
            </div>
        </div>
</div>
@endsection