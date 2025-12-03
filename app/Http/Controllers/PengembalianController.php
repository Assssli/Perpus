<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian =  Peminjaman::with(['buku', 'anggota', 'user', 'pengembalian'])->where('status', 'kembali')
            ->latest()
            ->paginate(10);

        return view('Pengembalian', compact('pengembalian'));
    }
    public function tambah()
    {

        $peminjaman = Peminjaman::with(['buku', 'anggota'])
            ->where('status', 'dipinjam')
            ->get();

        $buku = $peminjaman->pluck('buku')->unique('id');

        $anggota = $peminjaman->pluck('anggota')->unique('id');



        return view('formtambah.TambahPengembalian', compact('buku', 'anggota'));
    }

    public function kembalikan(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'anggota_id' => 'required|exists:anggotas,id',
        ]);

        $peminjaman = Peminjaman::where('buku_id', $request->buku_id)
            ->where('anggota_id', $request->anggota_id)
            ->where('status', 'dipinjam')
            ->first();

        if (!$peminjaman) {
            return back()->with('error', 'Data peminjaman tidak ditemukan atau sudah dikembalikan.');
        }


        $hariIni = Carbon::today();
        $jatuhTempo = Carbon::parse($peminjaman->tanggal_jatuh_tempo);

        $hariTerlambat = $hariIni->greaterThan($jatuhTempo) ? $hariIni->diffInDays($jatuhTempo) : 0;
        $denda = $hariTerlambat * 1000;


        Pengembalian::create([
            'peminjaman_id' => $peminjaman->id,
            'tanggal_kembali' => $hariIni,
            'denda' => $denda,
        ]);

        $peminjaman->status = 'kembali';
        $peminjaman->save();
        $buku = Buku::find($request->buku_id);
        if ($buku) {
            $buku->stok += 1;
            $buku->save();
        }
        return redirect()->route('pengembalian')
            ->with('success', 'Buku berhasil dikembalikan. Denda: Rp ' . number_format($denda, 0, ',', '.'));
    }
}
