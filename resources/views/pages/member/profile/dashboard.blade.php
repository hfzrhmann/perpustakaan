@extends('layouts.member.main')
@section('contents')
    <section>
        <div class="col">
            <br>
            <div class="container">
                <div class="row">
                    <div class="col text-center text-primary">
                        <h3>PROFIL ANDA</h3>
                    </div>
                </div> <br>
                <div class="row align-items-center">
                    <div class="col-3 text-center">
                        @if ($userMember->gambar)
                            <img class="rounded-5 img-thumbnail " src="{{ asset('storage/'. $userMember->gambar) }}" alt="{{ $userMember->nama }}">
                        @else
                            <img class="rounded-5 img-thumbnail " src="{{ asset('img/user/icon-profil.png') }}" alt="default">
                        @endif
                    </div>
                    <div class="col">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="text-center" colspan="3">Informasi Data Anda</th>
                                </tr>
                            </thead>
                            <tbody>
                                <div class="gap-1">
                                    <a class="btn btn-primary" href="/anggota/profil/{{ $userMember->slug }}/edit">Edit Profil</a>
                                    <a class="btn btn-warning" href="/anggota/profil/edit_password/{{ $userMember->slug }}/edit">Ubah Password</a>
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
                                <tr class="text-center">
                                    <th>Kode Anggota</th>
                                    <td>:</td>
                                    <td> {{ $userMember->id }}</b></td>
                                </tr>
                                <tr class="text-center">
                                    <th>Nama</th>
                                    <td>:</td>
                                    <td> {{ ucwords($userMember->nama) }}</b></td>
                                </tr>
                                <tr class="text-center">
                                    <th>Tempat Lahir</th>
                                    <td>:</td>
                                    <td>{{ ucwords($userMember->tempat_lahir) }}</td>
                                </tr>
                                <tr class="text-center">
                                    <th>Tanggal Lahir</th>
                                    <td>:</td>
                                    <td>{{ $userMember->tanggal_lahir }}</td>
                                </tr>
                                <tr class="text-center">
                                    <th>Jenis Kelamin</th>
                                    <td>:</td>
                                    <td>{{ ucwords($userMember->gender->nama) }}</td>
                                </tr>
                                <tr class="text-center">
                                    <th>No Telepon / Wa</th>
                                    <td>:</td>
                                    <td>{{ $userMember->no_hp }}</td>
                                </tr>
                                <tr class="text-center">
                                    <th>Alamat</th>
                                    <td>:</td>
                                    <td>{{ ucwords($userMember->alamat) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

@endsection