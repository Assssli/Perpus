<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');
        $query = Peminjaman::with(['user', 'anggota', 'buku'])->where('status', 'dipinjam');

        if ($cari) {
            $query->where(function ($data) use ($cari) {
                $data->whereHas('anggota', function ($sub) use ($cari) {
                    $sub->where('nama', 'LIKE', "%{$cari}%");
                })
                    ->orWhereHas('buku', function ($sub) use ($cari) {
                        $sub->where('judul_buku', 'LIKE', "%{$cari}%");
                    })
                    ->orWhereHas('user', function ($sub) use ($cari) {
                        $sub->where('name', 'LIKE', "%{$cari}%");
                    });
            });
        }
        $peminjaman = $query->paginate(10);



        return view('Peminjaman', compact('peminjaman'));
    }
    public function tambah()
    {
        $buku = Buku::withoutTrashed()->orderBy('judul_buku')->get();
        $anggota = Anggota::withoutTrashed()->orderBy('nama')->get();

        return view('formtambah.TambahPeminjaman',  compact(['buku', 'anggota']));
    }
    public function create()
    {
        $buku = Buku::orderBy('judul_buku', 'asc')->get();
        $anggota = Anggota::orderBy('nama', 'asc')->get();

        return view('home', compact('buku', 'anggota'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'anggota_id' => 'required|exists:anggotas,id',
        ]);

        // Cek stok buku
        $buku = Buku::findOrFail($request->buku_id);
        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku "' . $buku->judul_buku . '" habis.');
        }

        $jumlahDipinjam = Peminjaman::where('anggota_id', $request->anggota_id)
            ->where('status', 'dipinjam')
            ->count();

        if ($jumlahDipinjam >= 3) {
            $anggota = Anggota::find($request->anggota_id);
            return back()->with('error', $anggota->nama . ' sudah meminjam 3 buku.');
        }

        $buku->stok -= 1;
        $buku->save();

        Peminjaman::create([
            'buku_id' => $request->buku_id,
            'anggota_id' => $request->anggota_id,
            'user_id' => Auth::id(),
            'tanggal_pinjam' => Carbon::today(),
            'tanggal_jatuh_tempo' => Carbon::today()->addWeeks(2),
            'status' => 'dipinjam',
        ]);
        return redirect()->route('TambahPeminjaman')
            ->with('success', 'Data peminjaman berhasil ditambahkan');
    }
}
