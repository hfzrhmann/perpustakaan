<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gender;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DashboardMemberController extends Controller
{
    protected $officer, $member, $gender, $userMember;

    public function __construct(){
        $this->officer = Auth::guard('officer')->check() ? Auth::guard('officer')->user() : collect();
        $this->member = Member::latest()->filter(request(['cari']))->paginate(5);
        $this->userMember = Member::first();
        $this->gender = Gender::all();
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.admin.manajemen_akun.anggota.dashboard', [
            'title' => 'Akun Anggota Perpustakaan', 'officer' => $this->officer, 'akunAnggotaList' => $this->member
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.admin.manajemen_akun.anggota.tambahAnggota', [
            'title' => 'Tambah Akun Anggota Perpustakaan', 'officer' => $this->officer, 'genderList' => $this->gender, 'kodeAnggota' => $this->generateMemberId()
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
            'kode_anggota' => 'required|max:15',
            'nama' => 'required|max:255',
            'tempat_lahir' => 'required|max:255',
            'tanggal_lahir' => 'required|date',
            'gender_id' => 'required',
            'no_hp' => 'required|numeric',
            'email' => 'required|email|unique:members,email',
            'alamat' => 'required|max:255',
            'kode_login' => 'required|max:15|unique:members,kode_login',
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
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        if ($request->file('gambar')){
            $validatedData['gambar'] = $request->file('gambar')->store('gambar_anggota');
        }

        $validatedData['password'] = Hash::make($validatedData['password']);

        try{
            Member::create($validatedData);
            return redirect('admin/akun_anggota')->with('success', 'Data anggota berhasil ditambahkan');
        } catch(\Exception $e){
            return redirect()->back()->withInput()->withErrors('Gagal ditambahkan data pertugas. Silakan coba lagi.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(member $member, $slug)
    {
        $member = Member::where('slug', $slug)->firstOrFail();
        return view('pages.admin.manajemen_akun.anggota.editAnggota', [
            'title' => 'Edit Akun Anggota Perpustakaan', 'officer' => $this->officer, 'anggota' => $member, 'genderList' => $this->gender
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

        if($request->file('gambar')) {
            if($request->oldImage) {
                Storage::delete('gambar_anggota');
            }
            $validatedData['gambar'] = $request->file('gambar')->store('gambar_anggota');
        }
        try {
            Member::where('id', $id)->update($validatedData);
            return redirect('admin/akun_anggota')->with('success', 'Data berhasil diubah');
        }catch(\Exception $e){
            redirect()->back()->withInput()->withErrors('Gagal diubah data pertugas. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($slug)
    {
        try{
            $member = Member::where('slug', $slug)->firstOrFail();
            
            if($member->gambar){
                Storage::delete($member->gambar);
            }

            $member->delete();

            return redirect('admin/akun_anggota')->with('success', 'Data petugas berhasil dihapus');
        
        } catch(\Exception $e){
            return redirect()->back()->withInput()->withErrors('Gagal dihapus data petugas. Silakan coba lagi.');
        }
    }

    private function generateMemberId() {
        $prefix = 'bcaa';
        $year = date('y');
        $month = date('m');

        $last = Member::where('id', 'like', $prefix . $year . $month.'%' )
                ->orderBy('id', 'desc')->first();

        $lastNumber = $last ? (int)substr($last->id, -4):0;
        $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        
        return $prefix . $year . $month . $newNumber;
    }

    public function editPassword() {
        return view('pages.admin.manajemen_akun.anggota.editPassword',[
            'title' => 'Edit Password Anda', 'officer' => $this->officer, 'userMember' => $this->userMember,
        ]);
    }
    
    public function updatePassword(Request $request, $id)
    {
        $validatedData = $request->validate([
            'password' => 'required|min:8|max:20|confirmed',
        ],[
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Kata sandi harus terdiri dari minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);
        
        try{
            $validatedData['password'] = Hash::make($validatedData['password']);

            Member::where('id', $id)
                    ->update($validatedData);
            return redirect('admin/akun_anggota')->with('success', 'Password anggota berhasil diperbarui.');
        
        } catch(\Exception $e){
            redirect()->back()->withInput()->withErrors('Terjadi kesalahan saat memperbarui password.');
        }
    }
}