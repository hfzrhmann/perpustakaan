<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Member extends Authenticatable {
    use Sluggable;
    protected $table = 'members';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'gambar',
        'kode_anggota',
        'nama',
        'slug',
        'tempat_lahir',
        'tanggal_lahir',
        'gender_id',
        'no_hp',
        'email',
        'alamat',
        'kode_login',
        'is_member',
        'password',
    ];

    public function scopeFilter($query, array $filters){
        $query->when($filters['cari'] ?? false, function ($query, $search) {
            return $query->where('nama', 'like', '%'. $search. '%')
                ->orWhere('kode_anggota', 'like', '%'. $search. '%');
        });
    }

    public function borrows(){
        return $this->belongsTo(Borrow::class);
    }

    public function gender(){
        return $this->belongsTo(Gender::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
    
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'nama'
            ]     
        ];
    }
}