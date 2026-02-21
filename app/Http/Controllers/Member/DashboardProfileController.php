<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Gender;
use App\Models\Member;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DashboardProfileController extends Controller
{
    protected $member, $gender;

    public function __construct(){
        $this->member = Auth::guard('member')->check() ? Auth::guard('member')->user() : collect();
        $this->gender = Gender::all();
        }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.member.profile.dashboard', [
            'title' => 'Profil Anda', 'userMember' => $this->member, 'akunAnggotaList' => Member::all()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(member $member)
    {
        return view('pages.member.profile.editProfile', [
            'title' => 'Edit Profil Anda', 'userMember' => $this->member, 'genderList' => $this->gender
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

        
        try{
            $validatedData['slug'] = Str::slug($validatedData['nama'] . '-' . $id);
            
            if($request->file('gambar')) {
                if($request->oldImage){
                    Storage::delete($request->oldImage);
                }
                $validatedData['gambar'] = $request->file('gambar')->store('gambar_anggota');
            }
            
            Member::where('id', $id)
                    ->update($validatedData);
            return redirect('anggota/profil')->with('success', 'Profile anda berhasil diubah');
        
        } catch(\Exception $e){
            redirect()->back()->withInput()->withErrors('Gagal diubah data pertugas. Silakan coba lagi.');
        }
    }

    public function editPassword()
    {
        return view('pages.member.profile.editPassword',[
            'title' => 'Edit Password Anda', 'userMember' => $this->member,
        ]);
    }
    
    public function updatePassword(Request $request, $id)
    {
        $validatedData = $request->validate([
            'password' => 'required|min:8|confirmed'
        ],[
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Kata sandi harus terdiri dari minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.'
        ]);
        
        try{
            $validatedData['password'] = Hash::make($validatedData['password']);

            Member::where('id', $id)
                    ->update($validatedData);
            return redirect('anggota/profil')->with('success', 'Password anda berhasil diperbarui.');
        
        } catch(\Exception $e){
            redirect()->back()->withInput()->withErrors('Terjadi kesalahan saat memperbarui password.');
        }
    }
}