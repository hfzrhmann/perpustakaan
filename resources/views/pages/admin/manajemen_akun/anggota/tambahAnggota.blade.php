@extends('layouts.admin.main')
@section('contents')
<form action="/admin/akun_anggota" method="post" enctype="multipart/form-data">
    @csrf
    <h1 class="text-center fs-5 text-primary">Tambah Akun Anggota</h1> <br>
    <div class="mx-5">
        <div class="col">
            <input type="hidden" class="form-control" name="id" value="{{ $kodeAnggota }}">
        </div>
        <div class="row align-items-center">
            <div class="col-3 text-center">
                <label for="gambar" class="col-form-label">Gambar</label>
            </div>
            <div class="col-6">
                <img class="img-preview img-fluid mb-3 col-sm-2">
                <input class="form-control @error('gambar') is-invalid @enderror" type="file" name="gambar" id="gambar" onchange="previewImage()">
                @error('gambar')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="kode_anggota" class="col-form-label">Kode Anggota</label>
            </div>
            <div class="col-6">
                <input type="text" id="kode_anggota" class="form-control @error('kode_anggota') is-invalid @enderror" name="kode_anggota" value="{{ $kodeAnggota }}" readonly>
                @error('kode_anggota')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="nama" class="col-form-label">Nama</label>
            </div>
            <div class="col-6">
                <input type="text" id="nama" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama') }}" placeholder="Silahkan masukkan nama anggota">
                @error('nama')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="tempat_lahir" class="col-form-label">Tempat Lahir</label>
            </div>
            <div class="col-6">
                <input type="text" id="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror" name="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Silahkan masukkan tempat lahir anggota">
                @error('tempat_lahir')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="tanggal_lahir" class="col-form-label">Tanggal Lahir</label>
            </div>
            <div class="col-6">
                <input type="date" id="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" placeholder="Silahkan masukkan tanggal lahir anggota">
                @error('tanggal_lahir')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                @error('gender_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
                <label for="jk" class="col-form-label">Jenis Kelamin</label>
            </div>
            <div class="col-6">
                <select class="form-select @error('gender_id') is-invalid @enderror" name="gender_id">
                    <option selected>Silahkan pilih salah satu jenis kelamin yang sesuai</option>
                    @foreach ($genderList as $gender)
                    @if ( old('gender_id') == $gender->id)
                        <option value="{{ $gender->id }}" selected>{{ $gender->nama }}</option>
                    @else
                        <option value="{{ $gender->id }}">{{ $gender->nama }}</option>
                    @endif
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="no_hp" class="col-form-label">Nomor Telepon / WA</label>
            </div>
            <div class="col-6">
                <input type="text" id="no_hp" class="form-control @error('no_hp') is-invalid @enderror" name="no_hp" value="{{ old('no_hp') }}" placeholder="Silakan masukkan nomor HP atau WhatsApp yang aktif dan dapat dihubungi">
                @error('no_hp')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="email" class="col-form-label">Email</label>
            </div>
            <div class="col-6">
                <input type="text" id="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="Silahkan masukkan alamat email yang masih aktif dan dapat dihubungi">
                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="alamat" class="col-form-label">Alamat</label>
            </div>
            <div class="col-6">
                <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" rows="1" name="alamat" placeholder="Silahkan masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                @error('alamat')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="kodeLogin" class="col-form-label">Kode Login</label>
            </div>
            <div class="col-6">
                <input type="text" id="kodeLogin" class="form-control @error('kode_login') is-invalid @enderror" name="kode_login" value="{{ $kodeAnggota }}" readonly>
                @error('kode_login')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="password" class="col-form-label">Password</label>
            </div>
            <div class="col-6">
                <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Silahkan masukkan password minimal 8 karakter">
                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="password_confirmation" class="col-form-label">Konfirmasi Password</label>
            </div>
            <div class="col-6">
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Silakan masukkan kembali password untuk konfirmasi">
            </div>
        </div>
        
        <div class="col-12 text-end mt-4">
            <a  href="/admin/akun_anggota" type="button" class="btn btn-secondary">Tutup</a>
            <button type="submit" class="btn btn-primary ">Simpan</button>
        </div>
    </div>
</form>
@endsection