<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Edit Mahasiswa</title>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow-lg border border-gray-200">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-4">Edit Data Mahasiswa</h2>

        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1 font-semibold text-gray-700">NIM</label>
                <input type="text" name="nim" value="{{ $mahasiswa->nim }}" class="w-full border p-2.5 rounded bg-gray-50 text-gray-500 cursor-not-allowed" readonly>
            </div>

            <div>
                <label class="block mb-1 font-semibold text-gray-700">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ $mahasiswa->nama }}" class="w-full border p-2.5 rounded focus:ring-2 focus:ring-indigo-500 outline-none transition-all" required>
            </div>

            <div>
                <label class="block mb-1 font-semibold text-gray-700">Jurusan</label>
                <input type="text" name="jurusan" value="{{ $mahasiswa->jurusan }}" class="w-full border p-2.5 rounded focus:ring-2 focus:ring-indigo-500 outline-none transition-all" required>
            </div>
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Waktu Kuliah</label>
                <select name="waktu_kuliah" class="w-full border p-2.5 rounded focus:ring-2 focus:ring-indigo-500 outline-none transition-all" required>
                    <option value="Pagi" {{ $mahasiswa->waktu_kuliah == 'Pagi' ? 'selected' : '' }}>Pagi</option>
                    <option value="Sore" {{ $mahasiswa->waktu_kuliah == 'Sore' ? 'selected' : '' }}>Sore</option>
                </select>
            </div>
            
            <div class="flex gap-3 pt-4">
                <button type="submit" class="bg-green-600 text-white px-6 py-2.5 rounded-lg hover:bg-green-700 w-full font-bold shadow-md transition-all active:scale-95">
                    Simpan Perubahan
                </button>
                <a href="{{ route('mahasiswa.index') }}" class="bg-gray-500 text-white px-6 py-2.5 rounded-lg hover:bg-gray-600 w-full text-center font-bold shadow-md transition-all flex items-center justify-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</body>
</html>