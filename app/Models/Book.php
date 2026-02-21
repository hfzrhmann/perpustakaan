<?php

namespace App\Models;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use Sluggable;
    protected $table = 'books';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'gambar',
        'category_id',
        'kode_buku',
        'judul_buku',
        'slug',
        'stok',
        'tahun_terbit',
        'pengarang',
        'kota_penerbit',
    ];

    public function scopeFilter($query, array $filters) {
        $query->when($filters['cari'] ?? false, function ($query, $search) {
            return $query->where('judul_buku', 'like', '%' . $search . '%')
                    ->orwhere('pengarang', 'like', '%'. $search. '%')
                    ->orWhere('kode_buku', 'like', '%'. $search . '%');
        });
    }
    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function getRouteKeyName(){
        return 'slug';
    }
    
    public function sluggable(): array{
        return [
            'slug' => [
                'source' => 'judul_buku'
            ]
        ];
    }
}