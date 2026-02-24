<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BukuController extends Controller
{
    private $buku = [
        ['id' => 1, 'judul' => 'Laravel untuk Pemula', 'penulis' => 'Ahmad'],
        ['id' => 2, 'judul' => 'Mastering Laravel 12', 'penulis' => 'Budi'],
        ['id' => 3, 'judul' => 'Pemrograman Web Lanjut', 'penulis' => 'Citra'],
    ];

    public function index()
    {
        return view('koleksi.index', [
            'buku' => $this->buku
        ]);
    }

    public function create()
    {
        return view('koleksi.create');
    }

    public function store(Request $request)
    {
        return redirect()->route('koleksi.index')
            ->with('success', 'Data buku berhasil ditambahkan');
    }

    public function show($id)
    {
        $buku = collect($this->buku)->firstWhere('id', $id);

        if (!$buku) {
            abort(404);
        }

        return view('koleksi.show', compact('buku'));
    }

    public function edit($id)
    {
        return view('koleksi.edit');
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('koleksi.index')
            ->with('success', 'Data buku berhasil diperbarui');
    }

    public function destroy($id)
    {
        return redirect()->route('koleksi.index')
            ->with('success', 'Data buku berhasil dihapus');
    }
}