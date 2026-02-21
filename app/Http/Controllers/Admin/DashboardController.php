<?php

namespace App\Http\Controllers\Admin;


use App\Models\Book;
use App\Models\Borrow;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

    protected $officer, $viewBooks, $books, $viewBorrows, $borrows, $viewMembers, $member, $numberOfBooks, $numberOfBorrows, $numberOfMembers;

    public function __construct(){
        $this->officer = Auth::guard('officer')->check() ? Auth::guard('officer')->user() : collect();
        $this->books =  Book::latest()->filter(request(['cari']))->paginate(5);
        $this->borrows = Borrow::latest()->filter(request(['cari']))->paginate(5);
        $this->member =  Member::latest()->filter(request(['cari']))->paginate(5);
        $this->viewBooks = Book::all();
        $this->viewBorrows = Borrow::all();
        $this->viewMembers = Member::all();
        $this->numberOfBooks = Book::count();
        $this->numberOfBorrows = Borrow::count();
        $this->numberOfMembers = Member::count();
    }

    public function index(){
        return view('pages.admin.dashboard',[
            'title' => 'Selamat Datang', 'officer' => $this->officer, 'numberOfBooks' => $this->numberOfBooks, 
            'numberOfBorrows' => $this->numberOfBorrows, 'numberOfMembers' => $this->numberOfMembers
        ]);
    }

     // laporan
    public function booksData(){
        return view('pages.admin.laporan.dataBuku', [
            'title' => 'Data Buku Perpustakaan', 'officer' => $this->officer, 'bukuList' => $this->books
        ]);
    }

    public function booksLoanData(){
        return view('pages.admin.laporan.dataPeminjamanBuku', [
            'title' => 'Data Peminjaman Buku Perpustakaan', 'officer' => $this->officer, 'minjamList' => $this->borrows
        ]);
    }

    public function membersData(){
        return view('pages.admin.laporan.membersData', [
            'title' => 'Data Anggota Perpustakaan', 'officer' => $this->officer, 'anggotaList' => $this->member
        ]);
    }
    
    // pdf
    public function viewBooksPdf(){
        $pdf = Pdf::loadView('pages.admin.laporan.pdf.dataBukuPdf', ['bukuList' => $this->viewBooks, 'officer' => $this->officer, 'title' => 'Laporan Data Buku']);
        return $pdf->stream('data_buku.pdf');
    }

    public function viewBooksLoanPdf(){
        $pdf = Pdf::loadView('pages.admin.laporan.pdf.dataPeminjamanBukuPdf', ['minjamList' => $this->viewBorrows, 'officer' => $this->officer, 'title' => 'Laporan Data Peminjaman Buku']);
        return $pdf->stream('data_peminjaman_buku.pdf');
    }

    public function viewMembersPdf(){
        $pdf = Pdf::loadView('pages.admin.laporan.pdf.dataAnggotaPdf', ['anggotaList' => $this->viewMembers, 'officer' => $this->officer, 'title' => 'Laporan Data Anggota']);
        return $pdf->stream('data_anggota.pdf');
    }

}