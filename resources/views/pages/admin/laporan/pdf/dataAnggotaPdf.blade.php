@extends('layouts.pdf.main')
@section('contents')


<div class="header">
    <h3>LAPORAN DATA ANGGOTA</h3>
    <h3>PERPUSTAKAAN NASIONAL</h3>
    <h3>TAHUN {{ date('Y') }}</h3>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Anggota</th>
            <th>Nama Anggota</th>
            <th>Tempat Tanggal Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Jenis Kelamin</th>
            <th>Email</th>
            <th>Nomor Telepon</th>
            <th>Alamat</th>
        </tr>
    </thead>
    <tbody>
        @forelse($anggotaList as $i => $anggota)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $anggota->kode_anggota }}</td>
                <td>{{ ucwords($anggota->nama) }}</td>
                <td>{{ ucwords($anggota->tempat_lahir) }}</td>
                <td>{{ $anggota->tanggal_lahir }}</td>
                <td>{{ ucwords($anggota->gender->nama) }}</td>
                <td>{{ $anggota->email }}</td>
                <td>{{ $anggota->no_hp }}</td>
                <td>{{ ucwords($anggota->alamat) }}</td>
            </tr>
            @empty 
            <tr>
                <td colspan="9">
                    <p>Data akun anggota belum tersedia, sehingga laporan tidak dapat ditampilkan saat ini.</p>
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

