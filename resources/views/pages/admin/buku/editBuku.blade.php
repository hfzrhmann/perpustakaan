@extends('layouts.admin.main')
@section('contents')
<form method="POST" action="/admin/buku/{{ $book->id }}" enctype="multipart/form-data">
    @method('put')
    @csrf
    <h1 class="text-center fs-5 text-primary">Edit Data Buku</h1> <br>
    <div class="mx-5">
        <div class="row align-items-center">
            <div class="col-3 text-center">
                <label for="gambar" class="col-form-label">Gambar</label>
            </div>
            <div class="col-6">
                <input type="hidden" name="oldImage" value="{{ $book->gambar }}">
                @if ($book->gambar)
                    <img src="{{ asset('storage/'. $book->gambar)  }}" class="img-preview img-fluid mb-3 col-sm-2">
                @else
                    <img class="img-preview img-fluid mb-3 col-sm-2">
                @endif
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
                <label for="kodeBuku" class="col-form-label">Kode Buku</label>
            </div>
            <div class="col-6">
                <input type="text" id="kodeBuku" class="form-control @error('kode_buku') is-invalid @enderror" name="kode_buku" value="{{ old('kode_buku', $book->kode_buku) }}" placeholder="Silahkan masukkan kode buku">
                @error('kode_buku')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="title" class="col-form-label">Judul Buku</label>
            </div>
            <div class="col-6">
                <input type="text" id="title" class="form-control @error('judul_buku') is-invalid @enderror" name="judul_buku" value="{{ old('judul_buku', $book->judul_buku) }}" placeholder="Silahkan masukkan judul buku">
                @error('judul_buku')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="stock" class="col-form-label">Stok Buku</label>
            </div>
            <div class="col-6">
                <input type="number" id="stock" class="form-control @error('stok') is-invalid @enderror" name="stok" value="{{ old('stok', $book->stok) }}" placeholder="Silahkan masukkan stok buku">
                @error('stok')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="tahunterbit" class="col-form-label">Tahun Terbit</label>
            </div>
            <div class="col-6">
                <input type="text" id="tahunterbit" class="form-control @error('tahun_terbit') is-invalid @enderror" name="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit) }}" placeholder="Silahkan masukkan tahun terbit buku">
                @error('tahun_terbit')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="pengarang" class="col-form-label">Pengarang</label>
            </div>
            <div class="col-6">
                <input type="text" id="pengarang" class="form-control @error('pengarang') is-invalid @enderror" name="pengarang" value="{{ old('pengarang', $book->pengarang) }}" placeholder="Silahkan masukkan pengarang">
                @error('pengarang')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="kotapenerbit" class="col-form-label">Kota Penerbit</label>
            </div>
            <div class="col-6">
                <input type="text" id="kotapenerbit" class="form-control @error('kota_penerbit') is-invalid @enderror" name="kota_penerbit" value="{{ old('kota_penerbit', $book->kota_penerbit) }}" placeholder="Silahkan masukkan kota penerbit buku">
                @error('kota_penerbit')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row align-items-center my-3">
            <div class="col-3 text-center">
                <label for="kategori" class="col-form-label">Kategori</label>
                @error('category_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="col-6">
                <select class="form-select" name="category_id">
                    <option selected>Buka menu pilihan ini</option>
                    @foreach ($kategoriList as $kategori)
                        @if (old('category_id', $book->category_id) == $kategori->id)
                            <option value="{{ $kategori->id }}" selected>{{ $kategori->nama }}</option>
                        @else
                            <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-12 text-end mt-4">
            <a  href="/admin/buku" type="button" class="btn btn-secondary" >Tutup</a>
            <button type="submit" class="btn btn-primary ">Simpan</button>
        </div>
    </div>
</form>
@endsection