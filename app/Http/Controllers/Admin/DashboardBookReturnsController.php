<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardBookReturnsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $officer, $bookReturns;

    public function __construct(){
        $this->officer = Auth::guard('officer')->check() ? Auth::guard('officer')->user() : collect();
        $this->bookReturns = Borrow::latest()->filter(request(['cari']))->paginate(5);
    }
    
    public function index()
    {
        return view('pages.admin.peminjaman.dashboard', [
            'title' => 'Peminjaman Buku Perpustakaan', 'officer' => $this->officer, 'minjamList' => $this->bookReturns
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
        $minjam = Borrow::where('id', $id)->first();
        return view('pages.admin.peminjaman.minjam', [
            'title' => 'Input Data Peminjaman Buku', 'officer' => $this->officer, 'minjam' => $minjam
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'peminjaman' => 'required',
            'pengembalian' => 'required',
            'officer_id' => 'required'
        ]);
        
        try{
            Borrow::where('id', $id)->update($validatedData);
            return redirect('/admin/peminjaman_buku')->with('success', 'Tanggal peminjaman dan tanggal pengembalian berhasil diinput. Data telah tersimpan.');
        }catch(\Exception $e){
            return redirect()->back()->withErrors('Peminjaman buku gagal. Silakan masukkan tanggal peminjaman dengan benar dan coba lagi.')->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try{
            $borrow = Borrow::findOrFail($id);

            $book = Book::find($borrow->book_id);

            if ($book) {
                $book->stok += 1;
                $book->save();
            }
            
            $borrow->delete();
            return redirect('/admin/peminjaman_buku')->with('success', 'Data peminjaman buku berhasil dihapus');
        }catch(\Exception $e){
            return redirect()->back()->withErrors('Gagal dihapus data petugas. Silakan coba lagi.')->withInput();
        }
    }
}