<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardBookController extends Controller
{
    protected $member, $books, $book;

    public function __construct() {
        $this->member = Auth::guard('member')->check() ? Auth::guard('member')->user() : collect();
        $this->books  = Book::latest()->filter(request(['cari']))->paginate(5);
        $this->book = Book::first();
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.member.peminjaman.dashboard', [
            'title' => 'Data Buku Perpustakaan', 'userMember' => $this->member,  'bukuList' => $this->books 
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.member.peminjaman.minjamBuku', [
            'title' => 'Input Data Minjam Buku Perpustakaan', 'userMember' => $this->member, 'buku' => $this->book
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id'
        ]);
        
        $bookId = $request->book_id;
        $book = Book::findOrFail($bookId);

        if ($book->stok < 1) {
            return redirect()->back()->with('error', 'Stok buku habis!!');
        }

        try{
            $book->stok -= 1;
            $book->save();

            Borrow::create($validatedData);
            return redirect('/anggota/data_buku')->with('success', 'Peminjaman telah berhasil ditambahkan. Mohon tunggu konfirmasi dari petugas.');
        }catch(\Exception $e){
            return redirect()->back()->withErrors('Gagal meminjam buku. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
       //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}