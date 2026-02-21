@extends('layouts.admin.main')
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
                    <p>{{ $minjam->member->kode_anggota }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col text-center">
                    <h6>Nama</h6>
                </div>
                <div class="col">
                    <p>{{ $minjam->member->nama }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col text-center">
                    <h6>Jenis Kelamin<h6>
                </div>
                <div class="col">
                    <p>{{ $minjam->member->gender->nama ?? '-' }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col text-center">
                    <h6>Nomor Hp</h6>
                </div>
                <div class="col">
                    <p>{{ $minjam->member->no_hp }}</p>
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
                    <p>{{ $minjam->book->kode_buku }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col text-center">
                    <h6>Nama Buku</h6>
                </div>
                <div class="col">
                    <p>{{ $minjam->book->judul_buku }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col text-center">
                    <h6>Tahun Terbit</h6>
                </div>
                <div class="col">
                    <p>{{ $minjam->book->tahun_terbit }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col text-center">
                    <h6>pengarang</h6>
                </div>
                <div class="col">
                    <p>{{ $minjam->book->pengarang }}</p>
                </div>
            </div>
        </div>

    </div>
</section>
<form action="/admin/peminjaman_buku/{{ $minjam->id }}" method="POST">
    @method('put')
    @csrf
    <div class="mx-5">
        <h4 class="text-center text-primary">Input Data Peminjaman Buku</h4>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="minjam" class="col-form-label">Pemimjamam</label>
            </div>
            <div class="col-6">
                <input type="date" id="minjam" class="form-control" name="peminjaman" value="{{ old('peminjaman') }}" placeholder="Silakan isi tanggal peminjaman sesuai hari pengambilan buku">
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="kembali" class="col-form-label">Pengembalian</label>
            </div>
            <div class="col-6">
                <input type="date" id="kembali" class="form-control" name="pengembalian" value="{{ old('pengembalian') }}" placeholder="Silakan isi tanggal pengembalian sesuai dengan rencana pengembalian buku">
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="petugas" class="col-form-label">Petugas</label>
            </div>
            <div class="col-6">
                <input type="text" id="petugas" class="form-control" value="{{ old('nama', $officer->nama) }}" disabled >
                <input type="hidden" class="form-control" name="officer_id" value="{{ old('id', $officer->id) }}">
            </div>
        </div>
        <div class="col-12 text-end mt-4">
            <a  href="/admin/peminjaman_buku" type="button" class="btn btn-secondary" >Tutup</a>
            <button type="submit" class="btn btn-primary ">Simpan</button>
        </div>
    </div>
</form>

<script>
    document.querySelector('select[name="kategori"]').addEventListener('change', function() {
        const inputKategoriBaru = document.getElementById('inputKategoriBaru');
        if (this.value === 'other') {
            inputKategoriBaru.style.display = 'block';
        } else {
            inputKategoriBaru.style.display = 'none';
        }
    });
</script>
@endsection