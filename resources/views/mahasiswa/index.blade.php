<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <title>Sistem Akademik - Manajemen Mahasiswa</title>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
        .animate-bounce-short { animation: bounce 1s ease-in-out 1; }
        @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
    </style>
</head>
<body class="bg-slate-50 min-h-screen text-slate-900">

    <div class="max-w-7xl mx-auto px-4 py-10">
        
        <header class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
            <div>
                <h1 class="text-4xl font-black tracking-tight text-slate-800">Sistem <span class="text-indigo-600">Akademik</span></h1>
                <p class="text-slate-500 mt-1 font-medium">Manajemen data mahasiswa dan mata kuliah secara efisien.</p>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="hidden sm:flex items-center gap-3 bg-white p-2 pr-4 rounded-2xl border border-slate-200 shadow-sm">
                <div class="h-10 w-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-bold">
                {{ Auth::check() ? substr(Auth::user()->nama, 0, 1) : '?' }}
               

                <a href="{{ route('matakuliah.index') }}" class="inline-flex items-center justify-center gap-2 bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200 group">
                    Kelola Matakuliah 
                    <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>
        </header>

        @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-r-xl mb-8 shadow-sm animate-bounce-short">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <aside class="lg:col-span-4">
                <div class="glass sticky top-8 p-6 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="h-8 w-2 bg-indigo-600 rounded-full"></div>
                        <h3 class="text-lg font-bold text-slate-800">Tambah Mahasiswa</h3>
                    </div>
                    
                    <form action="{{ route('mahasiswa.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-500 uppercase ml-1 tracking-wider">Nomor Induk (NIM)</label>
                            <input type="text" name="nim" placeholder="Contoh: 31242358" class="w-full border-slate-200 border p-3 rounded-xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all placeholder:text-slate-300 font-medium" required>
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-500 uppercase ml-1 tracking-wider">Nama Lengkap</label>
                            <input type="text" name="nama" placeholder="Masukkan nama mahasiswa" class="w-full border-slate-200 border p-3 rounded-xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all placeholder:text-slate-300 font-medium" required>
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-500 uppercase ml-1 tracking-wider">Program Studi / Jurusan</label>
                            <input type="text" name="jurusan" placeholder="Contoh: Manajemen Informatika" class="w-full border-slate-200 border p-3 rounded-xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all placeholder:text-slate-300 font-medium" required>
                        </div>
                        <div class="space-y-1">
    <label class="text-xs font-bold text-slate-500 uppercase ml-1">Waktu Kuliah</label>
    <select name="waktu_kuliah" class="w-full border-slate-200 border p-3 rounded-xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all" required>
        <option value="Pagi">Pagi</option>
        <option value="Sore">Sore</option>
    </select>
</div>
                        
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-xl transition-all duration-300 shadow-lg shadow-indigo-200 active:scale-[0.98] mt-4 flex justify-center items-center gap-2 uppercase text-sm tracking-widest">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            Simpan Mahasiswa
                        </button>
                    </form>
                </div>
            </aside>

            <main class="lg:col-span-8">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 font-black text-[10px] uppercase tracking-[0.2em]">
                                    <th class="px-6 py-4">Informasi Mahasiswa</th>
                                    <th class="px-6 py-4">Jurusan</th>
                                    <th class="px-6 py-4">Kelas</th> 
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($mahasiswa as $m)
                                <tr class="hover:bg-indigo-50/30 transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm border border-indigo-100 group-hover:bg-indigo-600 group-hover:text-white transition-all shadow-sm">
                                                {{ substr($m->nama, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-800 text-sm leading-tight">{{ $m->nama }}</div>
                                                <div class="text-xs font-mono text-indigo-500 font-bold mt-0.5">{{ $m->nim }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200 group-hover:bg-white transition-colors">
                                            {{ $m->jurusan }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
    <div class="flex flex-col gap-1">
        <span class="text-sm font-bold text-indigo-600">
            {{ $m->kelas?->nama_kelas}}
        </span>
        
        @if($m->waktu_kuliah == 'Pagi')
            <span class="w-fit flex items-center gap-1 text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md bg-amber-50 text-amber-600 border border-amber-100">
        {{ $m->waktu_kuliah }}
            </span>
        @elseif($m->waktu_kuliah == 'Sore')
            <span class="w-fit flex items-center gap-1 text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md bg-slate-800 text-slate-200 border border-slate-700">
            {{ $m->waktu_kuliah }}
            </span>
        @else
            <span class="text-[9px] text-slate-400 italic">Waktu belum diatur</span>
        @endif
    </div>
</td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-center items-center gap-1">
                                            <a href="{{ route('mahasiswa.krs', $m->id) }}" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-xl transition-all" title="Ambil KRS">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                </svg>
                                            </a>
                                            <a href="{{ route('mahasiswa.edit', $m->id) }}" class="p-2 text-amber-500 hover:bg-amber-50 rounded-xl transition-all" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" onclick="return confirm('Hapus mahasiswa ini?')" class="p-2 text-rose-500 hover:bg-rose-50 rounded-xl transition-all" title="Hapus">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-24 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="h-20 w-20 bg-slate-50 rounded-3xl flex items-center justify-center mb-4 border border-slate-100">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                                </svg>
                                            </div>
                                            <p class="text-slate-400 font-bold uppercase text-[10px] tracking-[0.3em]">Pangkalan data kosong</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <footer class="mt-8 text-center">
                    <p class="text-[10px] font-black uppercase tracking-[0.5em] text-slate-300 italic">SiAlim v1.0 &bull; STMIK IKMI Cirebon</p>
                </footer>
            </main>
        </div>
    </div>

</body>
</html>