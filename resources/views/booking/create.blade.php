<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Formulir Booking - ArenaJuara</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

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

        .page-bg {
            background-image:
                radial-gradient(circle at 10% 10%, rgba(16, 185, 129, 0.10), transparent 25%),
                radial-gradient(circle at 90% 20%, rgba(20, 184, 166, 0.10), transparent 25%),
                radial-gradient(circle at 50% 100%, rgba(16, 185, 129, 0.06), transparent 30%);
        }

        .input-style {
            transition: all 0.25s ease;
        }

        .input-style:hover {
            border-color: #cbd5e1;
        }

        .input-style:focus {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.08);
        }

        .submit-btn {
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 35px rgba(16, 185, 129, 0.25);
        }

        .booking-card {
            box-shadow:
                0 25px 60px rgba(15, 23, 42, 0.08),
                0 5px 15px rgba(15, 23, 42, 0.03);
        }

        .step-line {
            background: linear-gradient(to right, #10b981, #14b8a6);
        }
    </style>
</head>


<body class="bg-slate-50 text-slate-800 min-h-screen page-bg pb-20">


    <!-- NAVBAR -->
    <nav class="sticky top-0 z-50 bg-slate-950/95 backdrop-blur-xl border-b border-white/10">

        <div class="max-w-6xl mx-auto px-6">

            <div class="h-20 flex items-center justify-between">

                <!-- Logo -->
                <a href="/" class="flex items-center gap-3">

                    <div
                        class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center shadow-lg shadow-emerald-500/20">
                        <span class="text-xl">🏆</span>
                    </div>

                    <div>
                        <h1 class="text-white font-extrabold text-lg leading-tight">
                            ArenaJuara
                        </h1>

                        <p class="text-slate-400 text-[10px] tracking-[0.2em] uppercase">
                            Booking Lapangan
                        </p>
                    </div>

                </a>


                <!-- Back -->
                <a href="/"
                    class="flex items-center gap-2 text-slate-300 hover:text-white bg-white/5 hover:bg-white/10 border border-white/10 px-4 py-2.5 rounded-xl text-sm font-semibold transition">

                    <span>←</span>
                    <span>Kembali</span>

                </a>

            </div>

        </div>

    </nav>



    <!-- MAIN -->
    <main class="max-w-5xl mx-auto px-6 pt-10 md:pt-14">


        <!-- TOP HEADER -->
        <div class="text-center max-w-2xl mx-auto mb-10">

            <div
                class="inline-flex items-center gap-2 bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-2 rounded-full text-xs font-bold mb-4">

                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>

                BOOKING ONLINE

            </div>


            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">
                Booking Lapangan
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 to-teal-500">
                    Jadi Gampang
                </span>
            </h2>


            <p class="text-slate-500 mt-3 text-sm md:text-base leading-relaxed">
                Isi data di bawah ini untuk memesan lapangan favoritmu.
                Cuma beberapa langkah, lalu siap main!
            </p>

        </div>



        <!-- STEP INDICATOR -->
        <div class="max-w-3xl mx-auto mb-8">

            <div class="flex items-center justify-center">

                <!-- Step 1 -->
                <div class="flex items-center gap-2">

                    <div
                        class="w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center font-bold shadow-lg shadow-emerald-500/20">
                        1
                    </div>

                    <div class="hidden sm:block">
                        <p class="text-xs text-slate-400">
                            Langkah 1
                        </p>

                        <p class="text-sm font-bold text-slate-700">
                            Data Booking
                        </p>
                    </div>

                </div>


                <!-- Line -->
                <div class="w-16 sm:w-28 h-1 mx-3 rounded-full step-line"></div>


                <!-- Step 2 -->
                <div class="flex items-center gap-2">

                    <div
                        class="w-10 h-10 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center font-bold">
                        2
                    </div>

                    <div class="hidden sm:block">
                        <p class="text-xs text-slate-400">
                            Langkah 2
                        </p>

                        <p class="text-sm font-semibold text-slate-400">
                            Pembayaran
                        </p>
                    </div>

                </div>

            </div>

        </div>



        <!-- FORM CARD -->
        <div class="booking-card bg-white rounded-[2rem] border border-slate-200 overflow-hidden">


            <!-- CARD HEADER -->
            <div class="bg-gradient-to-r from-slate-950 via-slate-900 to-emerald-950 px-7 md:px-10 py-7 text-white relative overflow-hidden">

                <div
                    class="absolute -right-20 -top-24 w-72 h-72 bg-emerald-400/10 rounded-full blur-3xl">
                </div>

                <div
                    class="absolute -left-20 -bottom-32 w-64 h-64 bg-teal-400/10 rounded-full blur-3xl">
                </div>


                <div class="relative flex items-center gap-4">

                    <div
                        class="w-14 h-14 rounded-2xl bg-white/10 border border-white/10 flex items-center justify-center text-2xl">
                        📝
                    </div>

                    <div>

                        <h3 class="text-xl md:text-2xl font-bold">
                            Lengkapi Data Booking
                        </h3>

                        <p class="text-slate-400 text-sm mt-1">
                            Pastikan data yang kamu masukkan sudah benar.
                        </p>

                    </div>

                </div>

            </div>



            <!-- FORM CONTENT -->
            <div class="p-7 md:p-10">

                <form action="/booking" method="POST" class="space-y-8">

                    @csrf


                    <!-- DATA DIRI -->
                    <div>

                        <div class="flex items-center gap-3 mb-5">

                            <div
                                class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                                01
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-900">
                                    Data Diri
                                </h3>

                                <p class="text-xs text-slate-400">
                                    Informasi penyewa lapangan
                                </p>
                            </div>

                        </div>


                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                            <!-- Nama -->
                            <div>

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Nama Lengkap
                                </label>

                                <div class="relative">

                                    <span
                                        class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                        👤
                                    </span>

                                    <input
                                        type="text"
                                        name="nama_pemesan"
                                        placeholder="Masukkan nama kamu"
                                        required
                                        class="input-style w-full pl-11 pr-4 py-3.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none">
                                </div>

                            </div>


                            <!-- WhatsApp -->
                            <div>

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Nomor WhatsApp
                                </label>

                                <div class="relative">

                                    <span
                                        class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                        📱
                                    </span>

                                    <input
                                        type="number"
                                        name="no_wa"
                                        placeholder="Contoh: 08123456789"
                                        required
                                        class="input-style w-full pl-11 pr-4 py-3.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none">
                                </div>

                            </div>

                        </div>


                        <!-- Alamat -->
                        <div class="mt-5">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Alamat Lengkap
                            </label>

                            <div class="relative">

                                <span class="absolute left-4 top-4 text-slate-400">
                                    📍
                                </span>

                                <textarea
                                    name="alamat"
                                    rows="3"
                                    placeholder="Masukkan alamat kamu"
                                    required
                                    class="input-style w-full pl-11 pr-4 py-3.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none resize-none"></textarea>

                            </div>

                        </div>

                    </div>



                    <!-- DIVIDER -->
                    <div class="flex items-center gap-4">

                        <div class="h-px bg-slate-100 flex-1"></div>

                        <span class="text-xs font-semibold text-slate-300">
                            DETAIL BOOKING
                        </span>

                        <div class="h-px bg-slate-100 flex-1"></div>

                    </div>



                    <!-- CABANG & LAPANGAN -->
                    <div>

                        <div class="flex items-center gap-3 mb-5">

                            <div
                                class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center font-bold">
                                02
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-900">
                                    Pilih Cabang & Lapangan
                                </h3>

                                <p class="text-xs text-slate-400">
                                    Pilih cabang terlebih dahulu, lalu tentukan lapangan yang ingin kamu gunakan
                                </p>
                            </div>

                        </div>


                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <!-- Cabang -->
                            <div>

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Cabang
                                </label>

                                <div class="relative">

                                    <span
                                        class="absolute left-4 top-1/2 -translate-y-1/2 text-lg pointer-events-none">
                                        📍
                                    </span>

                                    <select
                                        id="cabangSelect"
                                        required
                                        class="input-style w-full pl-12 pr-10 py-3.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none appearance-none">

                                        <option value="" disabled {{ empty($selected_cabang) ? 'selected' : '' }}>
                                            -- Pilih Cabang --
                                        </option>

                                        @foreach($cabangs as $cab)

                                            <option
                                                value="{{ $cab->id }}"
                                                {{ ($selected_cabang ?? null) == $cab->id ? 'selected' : '' }}>

                                                {{ $cab->nama_cabang }}

                                            </option>

                                        @endforeach

                                    </select>

                                    <span
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                        ▼
                                    </span>

                                </div>

                            </div>


                            <!-- Lapangan -->
                            <div>

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Lapangan
                                </label>

                                <div class="relative">

                                    <span
                                        class="absolute left-4 top-1/2 -translate-y-1/2 text-lg pointer-events-none">
                                        🏟️
                                    </span>

                                    <select
                                        id="lapanganSelect"
                                        name="lapangan_id"
                                        required
                                        class="input-style w-full pl-12 pr-10 py-3.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none appearance-none">

                                        <option value="" disabled {{ !$selected_lapangan ? 'selected' : '' }}>
                                            -- Pilih Lapangan --
                                        </option>

                                        @foreach($lapangans as $lap)

                                            <option
                                                value="{{ $lap->id }}"
                                                data-cabang="{{ $lap->cabang_id }}"
                                                {{ $selected_lapangan == $lap->id ? 'selected' : '' }}>

                                                {{ $lap->nama_lapangan }}
                                                ({{ $lap->jenis }})
                                                - Rp {{ number_format($lap->harga_per_jam, 0, ',', '.') }} / jam

                                            </option>

                                        @endforeach

                                    </select>


                                    <span
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                        ▼
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- DATE & DURATION -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                        <!-- Date -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Tanggal & Jam Main
                            </label>

                            <div class="relative">

                                <span
                                    class="absolute left-4 top-1/2 -translate-y-1/2 text-lg pointer-events-none">
                                    📅
                                </span>

                                <input
                                    type="datetime-local"
                                    name="jadwal_main"
                                    required
                                    class="input-style w-full pl-12 pr-4 py-3.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none">

                            </div>

                            <p class="text-xs text-slate-400 mt-2">
                                Pilih tanggal dan jam mulai bermain.
                            </p>

                        </div>


                        <!-- Duration -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Durasi Main
                            </label>

                            <div class="relative">

                                <span
                                    class="absolute left-4 top-1/2 -translate-y-1/2 text-lg pointer-events-none">
                                    ⏱️
                                </span>

                                <input
                                    type="number"
                                    name="durasi_jam"
                                    min="1"
                                    value="1"
                                    required
                                    class="input-style w-full pl-12 pr-16 py-3.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none">

                                <span
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">
                                    JAM
                                </span>

                            </div>

                            <p class="text-xs text-slate-400 mt-2">
                                Minimal pemesanan adalah 1 jam.
                            </p>

                        </div>

                    </div>



                    <!-- PAYMENT INFO -->
                    <div
                        class="relative overflow-hidden bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-100 rounded-2xl p-5 md:p-6">

                        <div class="absolute -right-10 -top-10 w-32 h-32 bg-emerald-200/30 rounded-full blur-2xl"></div>

                        <div class="relative flex items-start gap-4">

                            <div
                                class="w-12 h-12 shrink-0 rounded-xl bg-white shadow-sm flex items-center justify-center text-xl">
                                💳
                            </div>

                            <div>

                                <h4 class="font-bold text-emerald-950">
                                    Informasi Pembayaran
                                </h4>

                                <p class="text-sm text-emerald-700 mt-2 leading-relaxed">
                                    Kamu hanya perlu membayar
                                    <b>DP 50%</b>
                                    di tahap selanjutnya melalui QRIS
                                    untuk mengamankan jadwal.
                                    <span class="font-semibold">
                                        Sisa tagihan dibayarkan di lokasi lapangan.
                                    </span>
                                </p>

                            </div>

                        </div>

                    </div>



                    <!-- SUBMIT -->
                    <div class="pt-2">

                        <button
                            type="submit"
                            class="submit-btn w-full flex items-center justify-center gap-3 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-emerald-200">

                            <span>
                                Lanjutkan ke Pembayaran
                            </span>

                            <span class="text-lg">
                                →
                            </span>

                        </button>


                        <div class="flex items-center justify-center gap-2 mt-4 text-xs text-slate-400">

                            <span>🔒</span>

                            <span>
                                Data booking kamu diproses dengan aman
                            </span>

                        </div>

                    </div>


                </form>

            </div>

        </div>



        <!-- BOTTOM NOTE -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 text-center mt-8">

            <div class="flex items-center gap-2 text-sm text-slate-400">

                <span class="text-base">⚡</span>

                <span>
                    Booking cepat
                </span>

            </div>

            <span class="hidden sm:block text-slate-300">
                •
            </span>

            <div class="flex items-center gap-2 text-sm text-slate-400">

                <span class="text-base">🏟️</span>

                <span>
                    Lapangan pilihan
                </span>

            </div>

            <span class="hidden sm:block text-slate-300">
                •
            </span>

            <div class="flex items-center gap-2 text-sm text-slate-400">

                <span class="text-base">💳</span>

                <span>
                    Pembayaran mudah
                </span>

            </div>

        </div>

    </main>



    <!-- FOOTER -->
    <footer class="mt-14 border-t border-slate-200 bg-white">

        <div class="max-w-5xl mx-auto px-6 py-6 text-center">

            <p class="text-sm text-slate-400">
                © {{ date('Y') }}
                <span class="font-semibold text-slate-600">
                    ArenaJuara
                </span>
                — Booking Lapangan Jadi Lebih Mudah.
            </p>

        </div>

    </footer>


    <script>
        (function () {
            const cabangSelect = document.getElementById('cabangSelect');
            const lapanganSelect = document.getElementById('lapanganSelect');
            const options = Array.from(lapanganSelect.querySelectorAll('option[data-cabang]'));

            function filterLapangan(resetSelection = false) {
                const selectedCabangId = cabangSelect.value;
                let currentSelectedOption = lapanganSelect.selectedOptions[0];

                options.forEach(opt => {
                    const match = !selectedCabangId || opt.getAttribute('data-cabang') === selectedCabangId;
                    opt.hidden = !match;
                    opt.disabled = !match;
                });

                if (resetSelection || (currentSelectedOption && currentSelectedOption.disabled)) {
                    lapanganSelect.value = '';
                }
            }

            cabangSelect.addEventListener('change', function () {
                filterLapangan(true);
            });

            filterLapangan(false);
        })();
    </script>

</body>

</html>