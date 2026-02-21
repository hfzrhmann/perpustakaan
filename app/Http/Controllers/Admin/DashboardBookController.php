<?php

namespace App\Http\Controllers\Admin;
use Log;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DashboardBookController extends Controller
{
    protected $officer, $books, $categorys;
    public function __construct(){
        $this->officer = Auth::guard('officer')->check() ? Auth::guard('officer')->user() : collect();
        $this->books = Book::latest()->filter(request(['cari']))->paginate(5);
        $this->categorys = Category::all();
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.admin.buku.dashboard', [
            'title' => ' Buku Perpustakaan', 'officer' => $this->officer, 'bukuList' => $this->books
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.admin.buku.tambahBuku', [
            'title' => 'Tambah Buku',  'officer' => $this->officer, 'kategoriList' => $this->categorys, 'idBuku' => $this->generateBookId()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'id' => 'required',
            'gambar' => 'image|file|mimes:png,jpg,jpeg|max:2048',
            'kode_buku' => 'required|max:255',
            'judul_buku' => 'required|max:255',
            'stok' => 'required',
            'tahun_terbit' => 'required|max:255',
            'pengarang' => 'required|max:255',
            'kota_penerbit' => 'required|max:255',
            'category_id' => 'nullable|max:255',
            'kategoriBaru' => 'nullable|string|max:255'
        ],[
            'gambar.*' => 'File harus berupa gambar dengan format JPG, JPEG atau PNG dan ukuran maksimal 2 MB.',
            'kode_buku.required' => 'Kode buku tidak boleh kosong.',
            'judul_buku.required' => 'Judul buku tidak boleh kosong.',
            'stok.required' =>'Stok tidak boleh kosong.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'pengarang.required' => 'Nama pengarang harus diisi.',
            'kota_penerbit.required' => 'Kota penerbit perlu dicantumkan.',
            'category_id.required' => 'Kategori buku harus dipilih.',

        ]);

        try{
            // kategori
            if ($request->filled('kategoriBaru')) {
                $category = Category::firstOrCreate(
                    ['nama' => $request->kategoriBaru],
                    ['slug' => ''] 
                );

                $category->slug = Str::slug($category->nama . '_' . $category->id);
                $category->save();

                $validatedData['category_id'] = $category->id;
            }
            //gambar
            if($request->file('gambar')){
                $validatedData['gambar'] = $request->file('gambar')->store('gambar_buku');
            }

            Book::create($validatedData);
            
            return redirect('admin/buku')->with('success', 'Data berhasil ditambahkan');
        } catch(\Exception $e){
            return redirect()->back()->withInput()->withErrors('Gagal menyimpan data buku. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($slug)
    {
        $book = Book::where('slug', $slug)->firstOrFail();
        return view('pages.admin.buku.editBuku', [
            'title' => 'Edit Buku', 'officer' => $this->officer, 'book' => $book, 'kategoriList' => $this->categorys
        ]);
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'gambar' => 'image|file|mimes:png,jpg,jpeg|max:2048',
            'kode_buku' => 'required|max:255',
            'judul_buku' => 'required|max:255',
            'stok' => 'required',
            'tahun_terbit' => 'required|max:255',
            'pengarang' => 'required|max:255',
            'kota_penerbit' => 'required|max:255',
            'category_id' => 'required|max:255'
        ],[
            'gambar.*' => 'File harus berupa gambar dengan format JPG, JPEG atau PNG dan ukuran maksimal 2 MB.',
            'kode_buku.required' => 'Kode buku tidak boleh kosong.',
            'judul_buku.required' => 'Judul buku tidak boleh kosong.',
            'stok.required' =>'Stok tidak boleh kosong.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'pengarang.required' => 'Nama pengarang harus diisi.',
            'kota_penerbit.required' => 'Kota penerbit perlu dicantumkan.',
            'category_id.required' => 'Kategori buku harus dipilih.',

        ]);

        if($request->file('gambar')){
            if($request->oldImage){
                Storage::delete($request->oldImage);
            }
            $validatedData['gambar'] = $request->file('gambar')->store('gambar_buku');
        }

        try{
            Book::where('id', $id)->update($validatedData);
            return redirect('admin/buku')->with('success', 'Data berhasil diubah');
        } catch(\Exception $e){
            redirect()->back()->withInput()->withErrors('Gagal menyimpan data buku. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($slug)
    {
        try{
            $book = Book::where('slug', $slug)->firstOrFail();
            
            if($book->gambar){
                Storage::delete($book->gambar);
            }
            
            $book->delete();
            return redirect('admin/buku')->with('success', 'Data buku berhasil dihapus');  
        } catch(\Exception $e){
            return redirect()->back()->withInput()->withErrors('Gagal dihapus data buku. Silakan coba lagi.');
        }
    }

    public function checkSlug(Request $request) {
        $slug = SlugService::createSlug(Book::class, 'slug', $request->title);
        return response()->json(['slug' => $slug]);
    }

    private function generateBookId(){
        $prefix = 'bcab';
        $year = date('y');
        $month = date('m');

        $last = Book::Where('id', 'like', $prefix . $year . $month . '%')->orderBy('id', 'desc')->first();
        $lastNumber = $last ? (int)substr($last->id, -4):0;
        $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        return $prefix . $year . $month . $newNumber;
    } 
}