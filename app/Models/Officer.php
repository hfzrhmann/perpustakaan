<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Officer extends Authenticatable
{
    use Sluggable;
    protected $guard = 'officer';
    protected $table = 'officers';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
            'id',
            'gambar',
            'nama',
            'slug',
            'tempat_lahir',
            'tanggal_lahir',
            'gender_id',
            'no_hp',
            'email',
            'alamat',
            'kode_login',
            'is_admin',
            'password',
    ];

    public function scopeFilter($query, array $filter){
        $query->when($filter['cari'] ?? false, function($query, $search){
            return $query->where('nama', 'like', '%'. $search. '%')
                    ->orWhere('kode_login', 'like', '%'. $search. '%');
        });
    }

    public function borrows() {
        return $this->belongsToMany(Borrow::class);
    }
    
    public function gender(){
        return $this->belongsTo(Gender::class);
    }

    public function getRouteKeyName(){
        return 'slug';
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'nama',
                'onUpdate' => true
            ]
        ];
    }
}