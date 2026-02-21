<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Categorie;
use App\Models\Category;
use App\Models\Gender;
use App\Models\Member;
use App\Models\Officer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserDummySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $officer = [
            [
                'id' => 'bcap25080001',
                'nama' => 'petugas',
                'slug' => 'petugas',
                'tempat_lahir' => 'bengkulu',
                'tanggal_lahir' => '2002-03-10',
                'gender_id' => 1,
                'no_hp' => 0642442131,
                'email' => 'petugas@mail.com',
                'alamat' => 'bengkulu',
                'kode_login' => 'bcap25080001',
                'role' => 'petugas',
                'password' => bcrypt('12345678'),
            ]
            ];

        $book = [
                [
                    'id' => $this->generateBookId(),
                    'category_id' => 1,
                    'kode_buku' => '12345643',
                    'judul_buku' => 'Ensiklopedia Komputer Dan Teknologi Informasi',
                    'slug' => 'ensiklopedia-komputer-dan-teknologi-informasi',
                    'stok' => 1,
                    'tahun_terbit' => '2017',
                    'pengarang' => 'Bimo Sunarfri Hantono, Erik R. Prabowo, Sintha Setyaningrum, Triasmana Wirasta, Relevantiana Juniarti',
                    'kota_penerbit' => 'Yogyakarta : PT Skripta Media Creative',
                ]
            ];

        $categorie = [
            [
                'nama' => 'Karya umum & Informatika',
                'slug' => 'karya-umum-&-informatika',
            ],
            [
                'nama' => 'Filsafat & Psikologi',
                'slug' => 'filsafat-&-psikologi'
            ],
            [
                'nama' => 'agama',
                'slug' => 'Agama'
            ],
            [
                'nama' => 'Ilmu Sosial',
                'slug' => 'ilmu-sosial'
            ],
            [
                'nama' => 'Bahasa',
                'slug' => 'bahasa'
            ],
            [
                'nama' => 'Ilmu Alam (Sains)',
                'slug' => 'ilmu-alam-sains'
            ],
            [
                'nama' => 'Teknologi & Ilmu Terapan',
                'slug' => 'teknologi-&-ilmu-terapan'
            ],
            [
                'nama' => 'Seni & Rekreasi',
                'slug' => 'seni-&-rekreasi'
            ],
            [
                'nama' => 'Sastra',
                'slug' => 'sastra'
            ],
            [
                'nama' => 'Sejarah & Geografi',
                'slug' => 'sejarah-&-geografi'
            ]
        ];

        $gender = [
            [
                'nama' => 'laki-laki',
                'slug' => 'laki-laki'
            ],
            [
                'nama' => 'perempuan',
                'slug' => 'perempuan'
            ]
            ];

        Officer::insert($officer);
        Book::insert($book);
        Category::insert($categorie);
        Gender::insert($gender);
    }
    
    private function generateBookId(){
        $prefix = 'bcab';
        $year = date('y');
        $month = date('m');

        $last = Book::where('id', 'like', $prefix . $year . $month . '%')->orderBy('id', 'desc')->first();
        $lastNumber = $last ? (int)substr($last->id, -4): 0;
        $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        return $prefix . $year . $month . $newNumber; 
    
    }
}
