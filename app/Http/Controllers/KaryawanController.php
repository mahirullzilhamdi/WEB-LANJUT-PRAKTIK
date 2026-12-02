<?php

namespace App\Http\Controllers;

use App\Models\KaryawanModel;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    // Menampilkan daftar karyawan
    public function index()
    {
        $karyawan = KaryawanModel::latest()->paginate(5);

        return view('karyawan.index', compact('karyawan'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    // Menampilkan form tambah karyawan
    public function create()
    {
        return view('karyawan.create');
    }

    // Menyimpan data karyawan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'tmp_lahir' => 'required',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        KaryawanModel::create($validated);

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan Success Ditambahkan');
    }

    // Menampilkan detail karyawan
    public function show($id)
    {
        $karyawan = KaryawanModel::findOrFail($id);

        return view('karyawan.detail', compact('karyawan'));
    }

    // Menampilkan form edit karyawan
    public function edit($id)
    {
        $karyawan = KaryawanModel::findOrFail($id);

        return view('karyawan.edit', compact('karyawan'));
    }

    // Memperbarui data karyawan
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'tmp_lahir' => 'required',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        $karyawan = KaryawanModel::findOrFail($id);
        $karyawan->update($validated);

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan Success Diupdate');
    }

    // Menghapus data karyawan
    public function destroy($id)
    {
        $karyawan = KaryawanModel::findOrFail($id);
        $karyawan->delete();

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan Berhasil Dihapus');
    }
}
