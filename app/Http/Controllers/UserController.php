<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

class UserController extends Controller
{

    public function index()
    {
        $users = User::all();
        $users = User::paginate(10);
        return view('user', compact('users'));
    }
    public function tambah()
    {
        return view('formtambah.tambah');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5',
            'level' => 'required|in:admin,staff',
        ]);

        $user = User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'level' => $request->level,
        ]);
        $user->assignRole($request->level);
        return redirect()->route('user')->with('success', 'Berhasil Menambahkan User');
    }
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->destroy($id);
        return redirect()->route('user')->with('success', 'user berhasil di hapus');
    }
    public function edit($id)
    {
        $data = User::findOrFail($id);
        return view('formedit.edituser',  compact('data'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'level' => 'required'
        ]);
        $user = User::findOrFail($id);
        $user->update($request->all());
        return redirect()->route('user')->with('success', 'Data berhasil diperbarui');
    }
}
