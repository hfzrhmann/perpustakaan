@extends('layouts.pdf.main')
@section('contents')


<div class="header">
    <h3>LAPORAN DATA PEMINJAMAN BUKU</h3>
    <h3>PERPUSTAKAAN NASIONAL</h3>
    <h3>TAHUN {{ date('Y') }}</h3>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Anggota</th>
            <th>Nama Buku</th>
            <th>Tanggal Peminjaman</th>
            <th>Tanggal Pengembalian</th>
            <th>Nama Petugas</th>
        </tr>
    </thead>
    <tbody>
        @forelse($minjamList as $i => $minjam)
                <td>{{ $i + 1 }}</td>
                <td>{{ ucwords($minjam->member->nama) }}</td>
                <td>{{ ucwords($minjam->book->judul_buku) }}</td>
                <td>{{ $minjam->peminjaman }}</td>
                <td>{{ $minjam->pengembalian }}</td>
                <td>{{ ucwords($minjam->officers->nama ?? '-') }}</td>
            </tr>
            @empty 
                <tr>
                    <td colspan="6">
                        <p>Data peminjaman buku belum tersedia, sehingga laporan tidak dapat ditampilkan saat ini.</p>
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

