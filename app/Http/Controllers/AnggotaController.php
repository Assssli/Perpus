<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');
        $query = Anggota::query();

        if ($cari) {
            $query->where('nama', 'LIKE', "%{$cari}%")
                ->orWhere('alamat', 'LIKE', "%{$cari}%")
                ->orWhere('nomor_hp', 'LIKE', "%{$cari}%");
        }
        $anggota = $query->paginate(10);
        return view('Anggota', compact('anggota'));
    }
    public function tambah()
    {
        return view('formtambah.TambahAnggota');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:300',
            'nomor_hp' => 'required',

        ]);

        $anggota = Anggota::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'nomor_hp' => $request->nomor_hp,
        ]);

        return redirect()->route('anggota')->with('success', 'Berhasil Menambahkan Anggota');
    }
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->destroy($id);
        return redirect()->route('anggota')->with('success', 'anggota berhasil di hapus');
    }
    public function edit($id)
    {
        $data = Anggota::findOrFail($id);
        return view('formedit.editanggota',  compact('data'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:300',
            'nomor_hp' => 'required',
        ]);
        $anggota = Anggota::findOrFail($id);
        $anggota->update($request->all());
        return redirect()->route('anggota')->with('success', 'Data berhasil diperbarui');
    }
}
