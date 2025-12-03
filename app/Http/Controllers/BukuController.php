<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');
        $query = Buku::query();

        if ($cari) {
            $query->where('judul_buku', 'LIKE', "%{$cari}%")
                ->orWhere('pengarang', 'LIKE', "%{$cari}%")
                ->orWhere('penerbit', 'LIKE', "%{$cari}%")
                ->orWhere('tahun_terbit', 'LIKE', "%{$cari}%");
        }
        $buku = $query->paginate(10);
        return view('Buku', compact('buku'));
    }
    public function tambah()
    {
        return view('formtambah.TambahBuku');
    }
    public function store(Request $request)
    {
        $request->validate([
            'judul_buku'   => 'required|string|max:255',
            'pengarang'    => 'required|string|max:300',
            'penerbit'     => 'required|string',
            'tahun_terbit' => 'required|integer',
            'stok'         => 'required|integer|min:1',
        ], [
            'judul_buku.required' => 'Judul buku tidak boleh kosong',
        ]);

        // Cek buku duplikat berdasarkan judul & pengarang
        $buku = Buku::where('judul_buku', $request->judul_buku)
            ->where('pengarang', $request->pengarang)
            ->first();

        if ($buku) {
            // Jika buku sudah ada → tambahkan stok
            $buku->stok += $request->stok;
            $buku->save();

            return redirect()->route('buku')->with('success', 'Stok buku berhasil ditambah');
        } else {
            // Jika belum ada → buat baru
            Buku::create([
                'judul_buku'   => $request->judul_buku,
                'pengarang'    => $request->pengarang,
                'penerbit'     => $request->penerbit,
                'tahun_terbit' => $request->tahun_terbit,
                'stok'         => $request->stok,
            ]);

            return redirect()->route('buku')->with('success', 'Buku baru berhasil ditambahkan');
        }
    }
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->destroy($id);
        return redirect()->route('buku')->with('success', 'buku berhasil di hapus');
    }
    public function edit($id)
    {
        $data = Buku::findOrFail($id);
        return view('formedit.editbuku',  compact('data'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_buku' => 'required|string|max:255',
            'pengarang' => 'required|string|max:300',
            'penerbit' => 'required',
            'tahun_terbit' => 'required',
        ]);
        $buku = Buku::findOrFail($id);
        $buku->update($request->all());
        return redirect()->route('buku')->with('success', 'Data berhasil diperbarui');
    }
}
