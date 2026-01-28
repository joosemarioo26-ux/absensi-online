<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\User;

class AbsensiController extends Controller
{
    /**
     * Semua method wajib login
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Tampilkan data absensi
     * Admin : semua data
     * User  : data milik sendiri
     */
    public function index()
    {
        $absensis = auth()->user()->role === 'admin'
            ? Absensi::with('user')->latest()->get()
            : Absensi::with('user')
                ->where('user_id', auth()->id())
                ->latest()
                ->get();

        return view('absensis.index', compact('absensis'));
    }

    /**
     * Form tambah absensi
     */
    public function create()
    {
        $users = auth()->user()->role === 'admin'
            ? User::all()
            : User::where('id', auth()->id())->get();

        return view('absensis.create', compact('users'));
    }

    /**
     * Simpan data absensi
     */
    public function store(Request $request)
    {
        // Tentukan user (ADMIN bisa pilih, USER otomatis)
        $userId = auth()->user()->role === 'admin'
            ? $request->user_id
            : auth()->id();

        // Validasi
        $request->validate([
            'user_id' => auth()->user()->role === 'admin'
                ? 'required|exists:users,id'
                : 'nullable',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Sakit,Izin,Alpha',
            'waktu_masuk' => 'nullable|date_format:H:i',
            'waktu_keluar' => 'nullable|date_format:H:i|after:waktu_masuk',
            'keterangan' => 'nullable|string|max:255',
            'lokasi' => 'nullable|string|max:100',
            'device' => 'nullable|string|max:50',
        ], [
            'status.in' => 'Status tidak valid',
            'waktu_keluar.after' => 'Waktu keluar harus setelah waktu masuk',
        ]);

        // Cek duplikasi absensi per hari
        $sudahAbsen = Absensi::where('user_id', $userId)
            ->whereDate('tanggal', $request->tanggal)
            ->exists();

        if ($sudahAbsen) {
            return back()->with('error', 'Anda sudah melakukan absensi pada tanggal tersebut');
        }

        // Simpan data
        Absensi::create([
            'user_id' => $userId,
            'tanggal' => $request->tanggal,
            'waktu_masuk' => $request->waktu_masuk,
            'waktu_keluar' => $request->waktu_keluar,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
            'lokasi' => $request->lokasi,
            'device' => $request->device ?? 'Web',
        ]);

        return redirect()
            ->route('absensis.index')
            ->with('success', 'Absensi berhasil ditambahkan');
    }

    /**
     * Form edit absensi
     */
    public function edit(Absensi $absensi)
    {
        if (
            auth()->user()->role !== 'admin' &&
            $absensi->user_id !== auth()->id()
        ) {
            abort(403, 'Tidak punya akses');
        }

        $users = auth()->user()->role === 'admin'
            ? User::all()
            : User::where('id', auth()->id())->get();

        return view('absensis.edit', compact('absensi', 'users'));
    }

    /**
     * Update data absensi
     */
    public function update(Request $request, Absensi $absensi)
    {
        if (
            auth()->user()->role !== 'admin' &&
            $absensi->user_id !== auth()->id()
        ) {
            abort(403);
        }

        $request->validate([
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Sakit,Izin,Alpha',
            'waktu_masuk' => 'nullable|date_format:H:i',
            'waktu_keluar' => 'nullable|date_format:H:i|after:waktu_masuk',
            'keterangan' => 'nullable|string|max:255',
            'lokasi' => 'nullable|string|max:100',
            'device' => 'nullable|string|max:50',
        ]);

        $absensi->update([
            'tanggal' => $request->tanggal,
            'waktu_masuk' => $request->waktu_masuk,
            'waktu_keluar' => $request->waktu_keluar,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
            'lokasi' => $request->lokasi,
            'device' => $request->device ?? $absensi->device,
        ]);

        return redirect()
            ->route('absensis.index')
            ->with('success', 'Absensi berhasil diperbarui');
    }

    /**
     * Hapus absensi
     */
    public function destroy(Absensi $absensi)
    {
        if (
            auth()->user()->role !== 'admin' &&
            $absensi->user_id !== auth()->id()
        ) {
            abort(403);
        }

        $absensi->delete();

        return redirect()
            ->route('absensis.index')
            ->with('success', 'Absensi berhasil dihapus');
    }
}
