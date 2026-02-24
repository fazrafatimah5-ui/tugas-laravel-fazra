<div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm mb-8">
    <h3 class="text-lg font-bold text-slate-800 mb-4">Tambah Kelas Baru</h3>
    <form action="{{ route('kelas.store') }}" method="POST" class="flex flex-wrap gap-4">
        @csrf
        <input type="text" name="nama_kelas" placeholder="Nama Kelas (MI-23-A)" class="border p-3 rounded-xl focus:ring-blue-500 outline-none flex-1" required>
        <input type="text" name="ruangan" placeholder="Ruangan (Lab 1)" class="border p-3 rounded-xl focus:ring-blue-500 outline-none flex-1" required>
        <button type="submit" class="bg-blue-600 text-white font-bold px-6 py-3 rounded-xl hover:bg-blue-700 transition-all">
            Simpan Kelas
        </button>
    </form>
</div>

<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 border-b">
            <tr>
                <th class="p-5 text-xs font-bold text-slate-400 uppercase">Nama Kelas</th>
                <th class="p-5 text-xs font-bold text-slate-400 uppercase">Ruangan</th>
                <th class="p-5 text-xs font-bold text-slate-400 uppercase text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($kelas as $k)
            <tr class="hover:bg-slate-50 transition">
                <td class="p-5 font-bold text-slate-800">{{ $k->nama_kelas }}</td>
                <td class="p-5 text-slate-600">{{ $k->ruangan }}</td>
                <td class="p-5 flex justify-center gap-2">
                    <a href="{{ route('kelas.edit', $k->id) }}" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-500 hover:text-white transition">Edit</a>
                    <form action="{{ route('kelas.destroy', $k->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="p-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>