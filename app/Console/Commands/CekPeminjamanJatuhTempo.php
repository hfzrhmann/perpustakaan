<?php

namespace App\Console\Commands;

use App\Models\Borrow;
use App\Notifications\JatuhTempoPeminjaman;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class CekPeminjamanJatuhTempo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:cek-peminjaman-jatuh-tempo';
    
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mengirim notifikasi jika peminjaman buku hampir jatuh tempo';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $batasHari = 2; // Misal: notifikasi H-2
        $targetTanggal = Carbon::now()->addDays($batasHari)->toDateString();

        $peminjaman = Borrow::whereDate('tanggal_kembali', $targetTanggal)->with('members')->get();

        foreach ($peminjaman as $pinjam) {
            $pinjam->user->notify(new JatuhTempoPeminjaman($pinjam->book->judul_buku, $pinjam->tanggal_kembali));
        }

        $this->info('Notifikasi jatuh tempo dikirim.');
    }
}
