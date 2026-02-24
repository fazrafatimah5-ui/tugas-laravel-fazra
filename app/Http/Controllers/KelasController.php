<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::all();
        return view('kelas.index', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|unique:kelas',
            'ruangan'    => 'required',
        ]);

        Kelas::create($request->all());
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dibuat!');
    }

    public function edit(Kelas $kela) // Laravel otomatis menggunakan 'kela' untuk singular 'kelas'
    {
        return view('kelas.edit', ['kelas' => $kela]);
    }

    public function update(Request $request, Kelas $kela)
    {
        $request->validate([
            'nama_kelas' => 'required|unique:kelas,nama_kelas,'.$kela->id,
            'ruangan'    => 'required',
        ]);

        $kela->update($request->all());
        return redirect()->route('kelas.index')->with('success', 'Data kelas diperbarui!');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus!');
    }

    public function show(Kelas $kela)
{
    // Memuat data mahasiswa dan mata kuliah yang terhubung dengan kelas ini
    $kela->load(['mahasiswa', 'matakuliah']);
    return view('kelas.show', compact('kela'));
}

// Method untuk menambahkan mata kuliah ke dalam kelas (Jadwal)
public function addMatakuliah(Request $request, Kelas $kela)
{
    $kela->matakuliah()->attach($request->matakuliah_id, [
        'hari' => $request->hari,
        'jam_mulai' => $request->jam_mulai
    ]);

    return back()->with('success', 'Mata kuliah berhasil dijadwalkan di kelas ini.');
}
}