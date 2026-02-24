<div class="max-w-7xl mx-auto py-10 px-4">
    <h2 class="text-3xl font-extrabold text-slate-900">Detail Kelas: {{ $kela->nama_kelas }}</h2>
    <p class="text-slate-500">Ruangan: {{ $kela->ruangan }}</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-10">
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
            <h3 class="font-bold text-lg mb-4 text-blue-600">Daftar Mahasiswa ({{ $kela->mahasiswa->count() }})</h3>
            <ul class="divide-y">
                @foreach($kela->mahasiswa as $m)
                    <li class="py-2 flex justify-between">
                        <span class="font-medium">{{ $m->nama }}</span>
                        <span class="text-slate-400 text-sm font-mono">{{ $m->nim }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
            <h3 class="font-bold text-lg mb-4 text-emerald-600">Jadwal Mata Kuliah</h3>
            <table class="w-full text-sm">
                @foreach($kela->matakuliah as $mk)
                <tr>
                    <td class="py-2"><strong>{{ $mk->nama_mk }}</strong></td>
                    <td>{{ $mk->pivot->hari }}</td>
                    <td>{{ $mk->pivot->jam_mulai }}</td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
</div>