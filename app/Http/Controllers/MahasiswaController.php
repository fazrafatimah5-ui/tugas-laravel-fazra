<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use App\Models\Kelas; // Sudah ditambahkan
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Menampilkan daftar semua mahasiswa (Read)
     */
    public function index() {
        // Mengambil data mahasiswa beserta relasi kelas (Eager Loading)
        $mahasiswa = Mahasiswa::with('kelas')->get();
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    /**
     * Menyimpan data mahasiswa baru (Create)
     */
    public function store(Request $request) {
        $request->validate([
            'nim' => 'required|unique:mahasiswas',
            'nama' => 'required',
            'jurusan' => 'required',
            'waktu_kuliah' => 'required|in:Pagi,Sore',
            // Tambahkan 'kelas_id' jika form tambah juga menyertakan pilihan kelas
        ]);

        Mahasiswa::create($request->all());
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil ditambah!');
    }

    /**
     * Menampilkan form edit (Update - View)
     */
    public function edit(Mahasiswa $mahasiswa) {
        // Ambil semua data kelas untuk ditampilkan di dropdown edit
        $kelas = Kelas::all(); 

        // Kirim data mahasiswa DAN data kelas ke view
        return view('mahasiswa.edit', compact('mahasiswa', 'kelas'));
    }

    /**
     * Memperbarui data mahasiswa (Update - Logic)
     */
    public function update(Request $request, Mahasiswa $mahasiswa) {
        $request->validate([
            'nama' => 'required',
            'jurusan' => 'required',
            'kelas_id' => 'required|exists:kelas,id',
            'waktu_kuliah' => 'required|in:Pagi,Sore'
        ]);

        // Melakukan update data berdasarkan semua input dari form
        $mahasiswa->update($request->all());

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    /**
     * Menghapus data mahasiswa (Delete)
     */
    public function destroy(Mahasiswa $mahasiswa) {
        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil dihapus!');
    }

    /**
     * Menampilkan halaman KRS (Relation - View)
     */
    public function show(Mahasiswa $mahasiswa) {
        // Mengambil semua matakuliah untuk pilihan KRS
        $matakuliah = Matakuliah::all(); 
        return view('mahasiswa.krs', compact('mahasiswa', 'matakuliah'));
    }

    /**
     * Menyimpan pilihan matakuliah ke tabel pivot (Relation - Logic)
     */
    public function pilihMatakuliah(Request $request, Mahasiswa $mahasiswa) {
        $request->validate([
            'matakuliah_id' => 'required|exists:matakuliahs,id'
        ]);

        // Menghubungkan matakuliah ke mahasiswa (Many-to-Many)
        $mahasiswa->matakuliah()->syncWithoutDetaching($request->matakuliah_id);
        
        return redirect()->back()->with('success', 'Matakuliah berhasil ditambahkan ke KRS!');
    }

    /**
     * Menghapus matakuliah dari KRS mahasiswa (Relation - Delete)
     */
    public function hapusMK($mahasiswaId, $matakuliahId) {
        $mahasiswa = Mahasiswa::findOrFail($mahasiswaId);
        
        // Menghapus hubungan di tabel pivot tanpa menghapus data aslinya
        $mahasiswa->matakuliah()->detach($matakuliahId);
        
        return redirect()->back()->with('success', 'Mata kuliah berhasil dihapus dari KRS.');
    }
}