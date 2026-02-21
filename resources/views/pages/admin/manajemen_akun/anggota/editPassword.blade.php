@extends('layouts.admin.main')
@section('contents')
<form action="/admin/akun_anggota/update/{{ $userMember->id }}" method="post">
    @method('PUT')
    @csrf

    <h1 class="text-center fs-5 text-primary">Ubah Password Anggota</h1>
    <br>

    <div class="mx-5">
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="password" class="col-form-label">Password Baru</label>
            </div>
            <div class="col-6">
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Silahkan masukkan password baru minimal 8 karakter">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="password_confirmation" class="col-form-label">Konfirmasi Password</label>
            </div>
            <div class="col-6">
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Silakan masukkan kembali password baru untuk konfirmasi">
            </div>
        </div>

        <div class="col-12 text-end mt-4">
            <a href="/admin/akun_anggota" class="btn btn-secondary">Tutup</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </div>
</form>
@endsection
