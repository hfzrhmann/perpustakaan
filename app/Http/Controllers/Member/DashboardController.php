<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $member, $borrow, $numberOfBooks, $numberOfMembers;

    public function __construct() {
        $this->member = Auth::guard('member')->check() ? Auth::guard('member')->user() : collect();
        $this->borrow = Borrow::latest()->filter(request(['cari']))->paginate(5);
        $this->numberOfBooks = Book::count();
        $this->numberOfMembers = Borrow::where('member_id', $this->member->id)->count();;
    }
    /**
     * Display a listing of the resource.
     */
    public function index() {
        return view('pages.member.dashboard', [
            'title' => 'Selamat Datang', 'userMember' => $this->member, 'numberOfBooks' => $this->numberOfBooks,
            'numberOfMembers' => $this->numberOfMembers
        ]);
    }

    public function history () {
        $anggotaId = $this->member->id ?? null ;
        return view('pages.member.riwayatAnggota', [
            'title' => 'Riwayat Anggota Perpustakaan', 'userMember' => $this->member, 'minjamList' => $this->borrow 
        ]);
    }
}