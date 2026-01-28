<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Absensi extends Model
{
    use HasFactory;

    /**
     * Nama tabel
     */
    protected $table = 'absensis';

    /**
     * Kolom yang boleh diisi (wajib untuk Absensi::create)
     */
    protected $fillable = [
        'user_id',
        'tanggal',
        'waktu_masuk',
        'waktu_keluar',
        'status',
        'keterangan',
        'lokasi',
        'device',
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'tanggal' => 'date',
        'waktu_masuk' => 'datetime:H:i',
        'waktu_keluar' => 'datetime:H:i',
    ];

    /* =====================================================
     | RELATIONSHIP
     ===================================================== */

    /**
     * Absensi milik satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /* =====================================================
     | QUERY SCOPE (BIAR CONTROLLER RAPI)
     ===================================================== */

    /**
     * Scope: data sesuai role
     * Admin => semua
     * User  => milik sendiri
     */
    public function scopeByRole($query)
    {
        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        return $query;
    }

    /**
     * Scope: absensi hari ini
     */
    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal', now()->toDateString());
    }

    /* =====================================================
     | HELPER & BUSINESS LOGIC
     ===================================================== */

    /**
     * Sudah absen masuk?
     */
    public function isSudahMasuk()
    {
        return !is_null($this->waktu_masuk);
    }

    /**
     * Sudah absen keluar?
     */
    public function isSudahKeluar()
    {
        return !is_null($this->waktu_keluar);
    }

    /**
     * Hitung durasi kerja (menit)
     */
    public function durasiKerja()
    {
        if ($this->waktu_masuk && $this->waktu_keluar) {
            return Carbon::parse($this->waktu_masuk)
                ->diffInMinutes(Carbon::parse($this->waktu_keluar));
        }

        return 0;
    }

    /**
     * Format durasi kerja (jam & menit)
     */
    public function durasiKerjaFormat()
    {
        $menit = $this->durasiKerja();
        $jam = floor($menit / 60);
        $sisaMenit = $menit % 60;

        return sprintf('%02d jam %02d menit', $jam, $sisaMenit);
    }
}
