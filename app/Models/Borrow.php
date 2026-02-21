<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrow extends Model
{
    protected $table = 'borrows';

    protected $fillable = [
        'officer_id',
        'member_id',
        'book_id',
        'peminjaman',
        'pengembalian'
    ];

    public function scopeFilter($query, array $filters) {
        $query->when($filters['cari'] ?? false, function($query, $search) {
            $query->where(function($q) use ($search) {
                $q->whereHas('member', function($q2) use ($search) {
                    $q2->where('nama', 'like', '%'. $search. '%');
                })->orWhereHas('member', function($q3) use ($search){
                    $q3->where('kode_anggota', 'like', '%'. $search. '%');
                })
                ->orWhereHas('book', function($q4) use ($search) {
                    $q4->where('judul_buku', 'like', '%' . $search . '%');
                })->orWhereHas('officers', function($q5) use ($search){
                    $q5->where('nama', 'like', '%'. $search. '%');
                });
        });
    });
}

    public function book(){
        return $this->belongsTo(Book::class);
    }

    public function officers(){
        return $this->belongsTo(Officer::class, 'officer_id');
    }
    // public function officers() {
    //     return $this->belongsToMany(Officer::class, 'borrow_officer');
    // }

    public function member(){
        return $this->belongsTo(Member::class);
    }
}