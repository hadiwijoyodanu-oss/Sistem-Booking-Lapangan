<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Cabang - ArenaJuara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">

    <nav class="sticky top-0 z-50 bg-slate-950/95 backdrop-blur-xl border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center shadow-lg shadow-emerald-500/20">
                    <span class="text-xl">🏆</span>
                </div>
                <div>
                    <h1 class="text-white font-extrabold text-lg leading-tight">ArenaJuara</h1>
                    <p class="text-slate-400 text-[10px] tracking-[0.2em] uppercase">Kelola Cabang</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="/admin/dashboard" class="bg-white/10 hover:bg-white/15 border border-white/10 text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition">
                    ← Dashboard
                </a>
                <a href="/admin/lapangan" class="bg-emerald-500 hover:bg-emerald-400 text-slate-950 px-4 py-2.5 rounded-xl text-sm font-bold transition">
                    Kelola Lapangan
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">

        @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3.5 rounded-2xl text-sm font-semibold">
            {{ session('success') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-5 py-3.5 rounded-2xl text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- FORM TAMBAH / EDIT CABANG -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm h-fit">
                <h2 id="formTitle" class="text-xl font-extrabold text-slate-900 mb-1">Tambah Cabang</h2>
                <p id="formSubtitle" class="text-xs text-slate-400 mb-5">Tambahkan lokasi cabang baru ArenaJuara.</p>

                <form id="cabangForm" action="{{ route('admin.cabang.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Nama Cabang</label>
                        <input type="text" id="namaCabang" name="nama_cabang" required placeholder="Contoh: Bekasi / Depok"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Alamat Cabang</label>
                        <textarea id="alamatCabang" name="alamat" rows="3" placeholder="Alamat lengkap cabang (opsional)"
                                  class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 resize-none"></textarea>
                    </div>

                    <div class="pt-2 flex items-center gap-2">
                        <button type="submit" id="submitBtn"
                                class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3 rounded-xl text-sm transition">
                            Simpan Cabang
                        </button>
                        <button type="button" id="cancelEditBtn" onclick="resetForm()"
                                class="hidden px-4 py-3 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-sm transition">
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            <!-- DAFTAR CABANG -->
            <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-lg text-slate-900">Daftar Cabang</h3>
                        <p class="text-xs text-slate-400">Total {{ count($cabangs) }} cabang terdaftar</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[560px]">
                        <thead>
                            <tr class="bg-slate-50 text-left text-[11px] uppercase tracking-wider text-slate-400">
                                <th class="px-6 py-4 font-bold">Cabang</th>
                                <th class="px-6 py-4 font-bold">Alamat</th>
                                <th class="px-6 py-4 font-bold">Jumlah Lapangan</th>
                                <th class="px-6 py-4 font-bold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cabangs as $cab)
                            <tr class="border-t border-slate-100 hover:bg-slate-50/70">
                                <td class="px-6 py-4 font-bold text-slate-900">
                                    📍 {{ $cab->nama_cabang }}
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500">
                                    {{ $cab->alamat ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-emerald-700">
                                    {{ $cab->lapangans_count }} Lapangan
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button"
                                                onclick="editCabang({{ $cab->id }}, @js($cab->nama_cabang), @js($cab->alamat ?? ''))"
                                                class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-emerald-600 text-white text-xs font-bold transition">
                                            ✏️ Edit
                                        </button>

                                        <form action="{{ route('admin.cabang.destroy', $cab->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus cabang {{ $cab->nama_cabang }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3.5 py-2 rounded-xl bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 text-xs font-bold transition">
                                                🗑️ Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-400">
                                    Belum ada data cabang. Silakan tambahkan cabang di form sebelah kiri.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <script>
        function editCabang(id, nama, alamat) {
            document.getElementById('formTitle').textContent = 'Edit Cabang';
            document.getElementById('formSubtitle').textContent = 'Perbarui nama atau alamat cabang.';
            document.getElementById('cabangForm').action = '/admin/cabang/' + id;
            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('namaCabang').value = nama;
            document.getElementById('alamatCabang').value = alamat;
            document.getElementById('submitBtn').textContent = 'Update Cabang';
            document.getElementById('cancelEditBtn').classList.remove('hidden');
        }

        function resetForm() {
            document.getElementById('formTitle').textContent = 'Tambah Cabang';
            document.getElementById('formSubtitle').textContent = 'Tambahkan lokasi cabang baru ArenaJuara.';
            document.getElementById('cabangForm').action = "{{ route('admin.cabang.store') }}";
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('namaCabang').value = '';
            document.getElementById('alamatCabang').value = '';
            document.getElementById('submitBtn').textContent = 'Simpan Cabang';
            document.getElementById('cancelEditBtn').classList.add('hidden');
        }
    </script>

</body>
</html>