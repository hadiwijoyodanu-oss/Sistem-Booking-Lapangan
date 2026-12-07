<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Lapangan - ArenaJuara</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10 px-6 flex justify-center">
    <div class="bg-white p-8 rounded-2xl shadow w-full max-w-lg">
        <h2 class="text-2xl font-bold mb-6">Edit {{ $lapangan->nama_lapangan }}</h2>

        <!-- HARUS ADA enctype="multipart/form-data" AGAR BISA UPLOAD FOTO -->
        <form action="/admin/lapangan/{{ $lapangan->id }}/update" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            
            <div>
                <label class="block font-semibold mb-1">Nama Lapangan</label>
                <input type="text" name="nama_lapangan" value="{{ $lapangan->nama_lapangan }}" required class="w-full border border-gray-300 p-2 rounded-lg">
            </div>

            <div>
                <label class="block font-semibold mb-1">Harga Sewa per Jam</label>
                <input type="number" name="harga_per_jam" value="{{ $lapangan->harga_per_jam }}" required class="w-full border border-gray-300 p-2 rounded-lg">
            </div>

            <div>
                <label class="block font-semibold mb-1">Status Lapangan</label>
                <select name="status" class="w-full border border-gray-300 p-2 rounded-lg">
                    <option value="Tersedia" {{ $lapangan->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Tidak Tersedia" {{ $lapangan->status == 'Tidak Tersedia' ? 'selected' : '' }}>Tidak Tersedia (Sedang Direnovasi)</option>
                </select>
            </div>

            <div>
                <label class="block font-semibold mb-1">Foto Lapangan</label>
                <input type="file" name="foto" accept="image/*" class="w-full border border-gray-300 p-2 rounded-lg bg-gray-50">
                <p class="text-xs text-gray-500 mt-1">*Biarkan kosong jika tidak ingin mengubah foto</p>
            </div>

            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-lg mt-4">Simpan Perubahan</button>
            <a href="/admin/lapangan" class="block text-center mt-3 text-gray-500 text-sm">Batal</a>
        <div>
    <label class="block text-sm font-bold text-slate-700 mb-2">Cabang Lapangan</label>
    <select name="cabang_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm">
        <option value="">-- Pilih Cabang --</option>
        @foreach($cabangs as $c)
            <option value="{{ $c->id }}" {{ old('cabang_id', $lapangan->cabang_id) == $c->id ? 'selected' : '' }}>
                {{ $c->nama_cabang }}
            </option>
        @endforeach
    </select>
        </div>
        </form>
    </div>
</body>
</html>