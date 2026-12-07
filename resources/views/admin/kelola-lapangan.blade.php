<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Lapangan - ArenaJuara</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .bg-pattern {
            background-image:
                radial-gradient(circle at 10% 20%, rgba(16, 185, 129, 0.10) 0, transparent 25%),
                radial-gradient(circle at 90% 10%, rgba(20, 184, 166, 0.10) 0, transparent 25%),
                radial-gradient(circle at 50% 100%, rgba(16, 185, 129, 0.06) 0, transparent 30%);
        }

        .court-card {
            transition: all 0.35s ease;
        }

        .court-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 25px 50px rgba(15, 23, 42, 0.12);
        }

        .court-image {
            transition: transform 0.6s ease;
        }

        .court-card:hover .court-image {
            transform: scale(1.06);
        }

        .edit-btn {
            transition: all 0.25s ease;
        }

        .edit-btn:hover {
            transform: translateY(-2px);
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen bg-pattern">

    <!-- TOP NAV -->
    <nav class="sticky top-0 z-50 bg-slate-950/95 backdrop-blur-xl border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6">

            <div class="h-20 flex items-center justify-between">

                <!-- Logo -->
                <div class="flex items-center gap-3">

                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center shadow-lg shadow-emerald-500/20">
                        <span class="text-xl">🏆</span>
                    </div>

                    <div>
                        <h1 class="text-white font-extrabold text-lg leading-tight">
                            ArenaJuara
                        </h1>

                        <p class="text-slate-400 text-[10px] tracking-[0.2em] uppercase">
                            Admin Panel
                        </p>
                    </div>

                </div>

                <!-- Right -->
                <div class="flex items-center gap-3">

                    <a href="/admin/dashboard"
                       class="hidden sm:flex items-center gap-2 bg-white/10 hover:bg-white/15 border border-white/10 text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition">

                        <span>←</span>
                        <span>Kembali ke Dashboard</span>

                    </a>

                    <a href="/"
                       class="flex items-center gap-2 bg-emerald-500 hover:bg-emerald-400 text-slate-950 px-4 py-2.5 rounded-xl text-sm font-bold transition">

                        <span>🌐</span>
                        <span class="hidden sm:inline">Website</span>

                    </a>

                </div>

            </div>

        </div>
    </nav>


    <!-- MAIN -->
    <main class="max-w-7xl mx-auto px-6 py-10 lg:py-14">

        @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3.5 rounded-2xl text-sm font-semibold">
            {{ session('success') }}
        </div>
        @endif

        <!-- PAGE HEADER -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">

            <div>

                <!-- Small Label -->
                <div class="inline-flex items-center gap-2 bg-emerald-50 border border-emerald-100 text-emerald-700 px-3 py-1.5 rounded-full text-xs font-bold mb-4">

                    <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>

                    MANAGEMENT LAPANGAN

                </div>

                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Kelola Lapangan
                </h2>

                <p class="text-slate-500 mt-2 max-w-xl">
                    Atur informasi, harga, foto, dan status lapangan
                    yang tersedia di ArenaJuara.
                </p>

                <!-- Filter Cabang -->
                <form action="/admin/lapangan" method="GET" class="mt-5 flex flex-wrap items-center gap-2">
                    <select name="cabang_id"
                            onchange="this.form.submit()"
                            class="bg-white border border-slate-200 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm focus:outline-none focus:border-emerald-500">
                        <option value="">Semua Cabang</option>
                        @foreach($cabangs as $c)
                            <option value="{{ $c->id }}" {{ request('cabang_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                </form>

            </div>


            <!-- Info & Tombol Aksi -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">

                <a href="/admin/cabang"
                   class="flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-5 py-3.5 rounded-2xl text-sm font-bold shadow-sm transition">
                    <span>📍</span>
                    <span>Kelola Cabang</span>
                </a>

                <a href="/admin/lapangan/create"
                   class="flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-3.5 rounded-2xl text-sm font-bold shadow-sm transition">
                    <span>+</span>
                    <span>Tambah Lapangan</span>
                </a>

                <div class="bg-white border border-slate-200 rounded-2xl px-5 py-4 shadow-sm">

                    <p class="text-xs text-slate-400 font-medium">
                        Total Lapangan
                    </p>

                    <p class="text-2xl font-extrabold text-slate-900 mt-1">
                        {{ count($lapangans) }}
                        <span class="text-sm font-semibold text-slate-400">
                            Lapangan
                        </span>
                    </p>

                </div>

            </div>

        </div>


        <!-- COURT GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-7">

            @foreach($lapangans as $lap)

            <!-- COURT CARD -->
            <div class="court-card bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">

                <!-- IMAGE -->
                <div class="relative h-56 overflow-hidden bg-slate-100">

                    @if($lap->foto)

                        <img
                            src="{{ asset('storage/lapangan/' . $lap->foto) }}"
                            class="court-image w-full h-full object-cover"
                            alt="Foto Lapangan">

                    @else

                        <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200">

                            <div class="w-16 h-16 rounded-2xl bg-white flex items-center justify-center shadow-sm mb-3">
                                <span class="text-3xl">
                                    🏟️
                                </span>
                            </div>

                            <p class="text-sm font-semibold text-slate-400">
                                Belum ada foto
                            </p>

                            <p class="text-xs text-slate-400 mt-1">
                                Tambahkan foto lapangan
                            </p>

                        </div>

                    @endif


                    <!-- Dark Gradient -->
                    <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/50 to-transparent pointer-events-none"></div>


                    <!-- Status -->
                    <div class="absolute top-4 right-4">

                        @if($lap->status == 'Tersedia')

                            <span class="inline-flex items-center gap-2 bg-white/95 backdrop-blur-md text-emerald-700 px-3 py-2 rounded-xl text-xs font-bold shadow-lg">

                                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>

                                Tersedia

                            </span>

                        @else

                            <span class="inline-flex items-center gap-2 bg-white/95 backdrop-blur-md text-red-600 px-3 py-2 rounded-xl text-xs font-bold shadow-lg">

                                <span class="w-2 h-2 bg-red-500 rounded-full"></span>

                                Tidak Tersedia

                            </span>

                        @endif

                    </div>


                    <!-- ID -->
                    <div class="absolute bottom-4 left-4">

                        <span class="bg-black/40 backdrop-blur-md text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                            ID #{{ $lap->id }}
                        </span>

                    </div>

                </div>


                <!-- CONTENT -->
                <div class="p-6">

                    <!-- Cabang -->
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-600 mb-1">
                        📍 {{ $lap->cabang->nama_cabang ?? 'Cabang Belum Diatur' }}
                    </p>

                    <!-- Name -->
                    <h3 class="text-xl font-extrabold text-slate-900">
                        {{ $lap->nama_lapangan }}
                    </h3>


                    <!-- Price -->
                    <div class="flex items-end gap-2 mt-2 mb-5">

                        <span class="text-2xl font-extrabold text-emerald-600">
                            Rp {{ number_format($lap->harga_per_jam, 0, ',', '.') }}
                        </span>

                        <span class="text-sm text-slate-400 mb-1">
                            / jam
                        </span>

                    </div>


                    <!-- Divider -->
                    <div class="border-t border-slate-100 pt-4">

                        <div class="flex items-center justify-between mb-4">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
                                    <span class="text-lg">
                                        💰
                                    </span>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-400">
                                        Tarif
                                    </p>

                                    <p class="text-sm font-bold text-slate-700">
                                        Per Jam
                                    </p>
                                </div>

                            </div>


                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-xl bg-teal-50 flex items-center justify-center">
                                    <span class="text-lg">
                                        🏟️
                                    </span>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-400">
                                        Status
                                    </p>

                                    <p class="text-sm font-bold text-slate-700">
                                        {{ $lap->status }}
                                    </p>
                                </div>

                            </div>

                        </div>


                        <!-- Edit Button -->
                        <a
                            href="/admin/lapangan/{{ $lap->id }}/edit"
                            class="edit-btn w-full flex items-center justify-center gap-2 bg-slate-950 hover:bg-emerald-600 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-slate-900/10">

                            <span>✏️</span>

                            <span>
                                Edit Lapangan
                            </span>

                            <span class="ml-1">
                                →
                            </span>

                        </a>

                        <!-- Delete Button -->
                        <form action="{{ route('admin.lapangan.destroy', $lap->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus lapangan {{ $lap->nama_lapangan }}?')"
                              class="mt-2.5">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full flex items-center justify-center gap-2 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 font-bold py-3 rounded-xl transition">
                                <span>🗑️</span>
                                <span>Hapus Lapangan</span>
                            </button>
                        </form>

                    </div>

                </div>

            </div>

            @endforeach

        </div>


        <!-- EMPTY STATE -->
        @if(count($lapangans) == 0)

        <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center shadow-sm">

            <div class="w-20 h-20 mx-auto rounded-3xl bg-slate-100 flex items-center justify-center text-4xl mb-5">
                🏟️
            </div>

            <h3 class="text-xl font-bold text-slate-900">
                Belum ada lapangan
            </h3>

            <p class="text-slate-500 mt-2">
                Data lapangan belum tersedia.
            </p>

        </div>

        @endif


        <!-- BOTTOM INFO -->
        <div class="mt-12 bg-gradient-to-r from-slate-950 via-slate-900 to-emerald-950 rounded-3xl p-7 md:p-8 text-white relative overflow-hidden">

            <!-- Glow -->
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-emerald-400/10 rounded-full blur-3xl"></div>

            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6">

                <div>

                    <div class="flex items-center gap-2 mb-2">

                        <span class="text-xl">
                            💡
                        </span>

                        <h3 class="font-bold text-lg">
                            Tips Pengelolaan
                        </h3>

                    </div>

                    <p class="text-slate-400 text-sm max-w-2xl leading-relaxed">
                        Pastikan informasi harga, foto, dan status lapangan
                        selalu diperbarui agar pelanggan mendapatkan informasi
                        yang akurat saat melakukan booking.
                    </p>

                </div>

                <a href="/admin/dashboard"
                   class="shrink-0 bg-white text-slate-900 hover:bg-emerald-50 px-5 py-3 rounded-xl font-bold text-sm transition">

                    ← Dashboard

                </a>

            </div>

        </div>

    </main>


    <!-- FOOTER -->
    <footer class="border-t border-slate-200 mt-8 bg-white">

        <div class="max-w-7xl mx-auto px-6 py-6">

            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">

                <p class="text-sm text-slate-400">
                    © {{ date('Y') }}
                    <span class="font-semibold text-slate-600">
                        ArenaJuara
                    </span>
                    — Admin Panel
                </p>

                <div class="flex items-center gap-2 text-xs text-slate-400">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                    Sistem berjalan normal
                </div>

            </div>

        </div>

    </footer>

</body>
</html>