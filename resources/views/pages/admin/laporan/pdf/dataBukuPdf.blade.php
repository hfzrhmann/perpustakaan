@extends('layouts.pdf.main')
@section('contents')


<div class="header">
    <h3>LAPORAN DATA BUKU</h3>
    <h3>PERPUSTAKAAN NASIONAL</h3>
    <h3>TAHUN {{ date('Y') }}</h3>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Buku</th>
            <th>Judul Buku</th>
            <th>Tahun Terbit</th>
            <th>Pengarang</th>
            <th>Kota Penerbit</th>
            <th>Kategori</th>
        </tr>
    </thead>
    <tbody>
        @forelse($bukuList as $i => $buku)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $buku->kode_buku }}</td>
                <td>{{ ucwords($buku->judul_buku) }}</td>
                <td>{{ ucwords($buku->tahun_terbit) }}</td>
                <td>{{ ucwords($buku->pengarang) }}</td>
                <td>{{ ucwords($buku->kota_penerbit) }}</td>
                <td>{{ ucwords($buku->category->nama) }}</td>
            </tr>
            @empty
                <tr>
                    <td colspan="9">
                        <p>Data buku belum tersedia, sehingga laporan tidak dapat ditampilkan saat ini.</p>
                    </td>
                </tr>
        @endforelse
    </tbody>
</table>

<div class="signature-block">
    <p>{{ date('d F Y') }} </p>
    <p>Petugas</p>
    <div class="signature-space">
        <p>{{ $officer->nama }}</p>
    </div>
</div>
@endsection

