<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gender;
use App\Models\Officer;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DashboardOfficerController extends Controller
{

    protected $officer, $officers, $gender;

    public function __construct(){
        $this->officer = Auth::guard('officer')->check() ? Auth::guard('officer')->user() : collect();
        $this->officers = Officer::latest()->filter(request(['cari']))->paginate(5);
        $this->gender = Gender::all();
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         return view('pages.admin.manajemen_akun.admin.dashboard', [
            'title' => 'Akun Petugas Perpustakaan', 'officer' => $this->officer, 'akunPetugasList' => $this->officers
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.admin.manajemen_akun.admin.tambahPetugas', [
            'title' => 'Tambah Akun Petugas Perpustakaan', 'officer' => $this->officer, 'genderList' => $this->gender, 'kodePetugas' => $this->generateOfficerId()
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
            'nama' => 'required|max:255',
            'tempat_lahir' => 'required|max:255',
            'tanggal_lahir' => 'required|date',
            'gender_id' => 'required',
            'no_hp' => 'required|numeric',
            'email' => 'required|email|unique:officers,email',
            'alamat' => 'required|max:255',
            'kode_login' => 'required|max:15|unique:officers,kode_login',
            'password' => 'required|min:8|max:20|confirmed'
        ],[
            'gambar.*' => 'File harus berupa gambar dengan format JPG, JPEG atau PNG dan ukuran maksimal 2 MB.',
            'nama.required' => 'Nama harus diisi.',
            'tempat_lahir.required' => 'Tempat lahir harus diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi.',
            'tanggal_lahir.date' => 'Tanggal lahir harus berupa format tanggal yang valid.',
            'gender_id.required' => 'Jenis kelamin harus dipilih.',
            'no_hp.numeric' => 'Nomor HP harus berupa angka.',
            'alamat.required' => 'Alamat tidak boleh kosong.',
            'email.required' => 'Silakan isi alamat email Anda.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan.',
            'alamat.required' => 'Alamat harus diisi.',
            'kode_login.required' => 'Kode login harus diisi.',
            'kode_login.unique' => 'Kode login tersebut sudah dipakai. Silakan gunakan yang lain.',
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Kata sandi harus terdiri dari minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.'
        ]);

        try{
            $validatedData['password'] = Hash::make($validatedData['password']);
            
            if($request->file('gambar')){
                $validatedData['gambar'] = $request->file('gambar')->store('gambar_petugas');
            }

            Officer::create($validatedData);
            return redirect('admin/akun_petugas')->with('success', 'Data petugas berhasil ditambahkan');
        } catch(\Exception $e){
            return redirect()->back()->withInput()->withErrors('Gagal menyimpan data petugas. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(officer $officer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($slug)
    {
        $officer = Officer::where('slug', $slug)->firstOrFail();
        return view('pages.admin.manajemen_akun.admin.editPetugas', [
            'title' => 'Edit Akun Petugas Perpustakaan', 'officer' => $this->officer,'petugas' => $officer, 'genderList' => $this->gender
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'gambar' => 'image|file|mimes:png,jpg,jpeg|max:2048',
            'nama' => 'required|max:255',
            'tempat_lahir' => 'required|max:255',
            'tanggal_lahir' => 'required|date',
            'gender_id' => 'required',
            'no_hp' => 'required|numeric',
            'alamat' => 'required|max:255',
        ],[
            'gambar.*' => 'File harus berupa gambar dengan format JPG, JPEG atau PNG dan ukuran maksimal 2 MB.',
            'nama.required' => 'Nama harus diisi.',
            'tempat_lahir.required' => 'Tempat lahir harus diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi.',
            'tanggal_lahir.date' => 'Tanggal lahir harus berupa format tanggal yang valid.',
            'gender_id.required' => 'Jenis kelamin harus dipilih.',
            'no_hp.numeric' => 'Nomor HP harus berupa angka.',
            'alamat.required' => 'Alamat tidak boleh kosong.'
        ]);

        $validatedData['slug'] = Str::slug($validatedData['nama'] . '-' . $id);

        if($request->file('gambar')){
            if($request->oldImage){
                Storage::delete($request->oldImage);
            }
            $validatedData['gambar'] = $request->file('gambar')->store('gambar_petugas');
        }
        
        try{
            Officer::where('id', $id)
                    ->update($validatedData);
            return redirect('admin/akun_petugas')->with('success', 'Data berhasil diubah');
        } catch(\Exception $e){
            redirect()->back()->withInput()->withErrors('Gagal diubah data pertugas. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($slug)
    {
        try{
            $officer = Officer::where('slug', $slug)->firstOrFail();

            if($officer->gambar){
                Storage::delete($officer->gambar);
            }

            $officer->delete();
            return redirect('admin/akun_petugas')->with('success', 'Data petugas berhasil dihapus');
        }catch(\Exception $e){
            return redirect()->back()->withInput()->withErrors('Gagal dihapus data petugas. Silakan coba lagi.');
        }
    }

    private function generateOfficerId(){
        $prefix = 'bcap';
        $year = date('y');
        $month = date('m');

        $last = Officer::where('id', 'like', $prefix . $year . $month . '%')->orderBy('id', 'desc')->first();
        $lastNumber = $last ? (int)substr($last->id, -4):0;
        $newNumber  = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        return $prefix . $year . $month . $newNumber;
    }

    public function editPassword() {
        return view('pages.admin.manajemen_akun.admin.editPassword',[
            'title' => 'Edit Password Anda', 'officer' => $this->officer
        ]);
    }
    
    public function updatePassword(Request $request, $id)
    {
        $validatedData = $request->validate([
            'password' => 'required|min:8|max:20|confirmed',
        ],[
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Kata sandi harus terdiri dari minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.'
        ]);
        
        try{
            $validatedData['password'] = Hash::make($validatedData['password']);

            Officer::where('id', $id)
                    ->update($validatedData);
            return redirect('admin/akun_petugas')->with('success', 'Password petugas berhasil diperbarui.');
        
        } catch(\Exception $e){
            redirect()->back()->withInput()->withErrors('Terjadi kesalahan saat memperbarui password.');
        }
    }
}