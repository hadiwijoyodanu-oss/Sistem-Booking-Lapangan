<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ArenaJuara - Booking Lapangan</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
        * {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Glass */
        .glass {
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        /* Hero */
        .hero-bg {
            background:
                radial-gradient(circle at 10% 20%, rgba(255,255,255,.14), transparent 25%),
                radial-gradient(circle at 90% 80%, rgba(255,255,255,.10), transparent 25%),
                linear-gradient(135deg, #064e3b 0%, #047857 48%, #0f766e 100%);
        }

        .hero-grid {
            background-image:
                linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* Floating */
        .float-one {
            animation: floating 6s ease-in-out infinite;
        }

        .float-two {
            animation: floating 8s ease-in-out infinite reverse;
        }

        @keyframes floating {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-15px);
            }
        }

        /* Cards */
        .court-card {
            transition:
                transform .35s ease,
                box-shadow .35s ease,
                border-color .35s ease;
        }

        .court-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 55px rgba(15, 23, 42, .12);
            border-color: rgba(16, 185, 129, .25);
        }

        .court-image {
            transition: transform .6s ease;
        }

        .court-card:hover .court-image {
            transform: scale(1.06);
        }

        .booking-btn {
            transition: all .3s ease;
        }

        .booking-btn:hover {
            transform: translateY(-2px);
        }

        .booking-btn span {
            transition: transform .3s ease;
        }

        .booking-btn:hover span {
            transform: translateX(5px);
        }

        /* CTA */
        .cta-box {
            transition: all .3s ease;
        }

        .cta-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 25px 60px rgba(16, 185, 129, .18);
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 7px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 20px;
        }
    </style>
</head>


<body class="bg-slate-50 text-slate-800">


    <!-- ================= NAVBAR ================= -->

    <nav class="fixed top-0 left-0 z-50 w-full">

        <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">

            <div class="glass flex items-center justify-between rounded-2xl
                        border border-white/60 px-4 py-3 shadow-lg shadow-slate-900/5
                        sm:px-6">

                <!-- LOGO -->

                <a href="/" class="group flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center
                                rounded-xl bg-gradient-to-br from-emerald-500 to-teal-500
                                text-xl shadow-lg shadow-emerald-500/20
                                transition group-hover:scale-105">

                        ⚽

                    </div>

                    <div>

                        <div class="text-lg font-extrabold tracking-tight text-slate-900 sm:text-xl">

                            Arena<span class="text-emerald-600">Juara</span>

                        </div>

                        <p class="hidden text-[9px] font-semibold tracking-[2px] text-slate-400 sm:block">

                            BOOKING LAPANGAN

                        </p>

                    </div>

                </a>


                <!-- NAV RIGHT -->

                <div class="flex items-center gap-2 sm:gap-3">

                    <a href="#daftar-lapangan"
                       class="hidden rounded-xl px-4 py-2.5 text-sm font-semibold
                              text-slate-600 transition hover:bg-slate-100 hover:text-emerald-600
                              md:block">

                        Lapangan

                    </a>

                    <a href="/booking/create"
                       class="group flex items-center gap-2 rounded-xl
                              bg-slate-900 px-4 py-2.5 text-xs font-bold text-white
                              shadow-lg shadow-slate-900/15 transition
                              hover:-translate-y-0.5 hover:bg-emerald-600 sm:px-5 sm:text-sm">

                        Booking Sekarang

                        <span class="transition group-hover:translate-x-1">
                            →
                        </span>

                    </a>

                </div>

            </div>

        </div>

    </nav>



    <!-- HERO -->
<section class="relative overflow-hidden bg-slate-950 text-white">

    <!-- Background Glow -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl"></div>
        <div class="absolute top-20 right-0 w-[500px] h-[500px] bg-teal-500/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-1/3 w-80 h-80 bg-cyan-500/10 rounded-full blur-3xl"></div>
    </div>

    <!-- Grid Pattern -->
    <div class="absolute inset-0 opacity-[0.07]"
         style="
         background-image:
         linear-gradient(rgba(255,255,255,.3) 1px, transparent 1px),
         linear-gradient(90deg, rgba(255,255,255,.3) 1px, transparent 1px);
         background-size: 45px 45px;">
    </div>

    <!-- Decorative Circles -->
    <div class="absolute top-24 left-[8%] w-4 h-4 bg-emerald-400 rounded-full animate-pulse"></div>
    <div class="absolute top-40 right-[12%] w-3 h-3 bg-teal-300 rounded-full animate-ping"></div>
    <div class="absolute bottom-24 right-[35%] w-5 h-5 bg-cyan-300/50 rounded-full animate-pulse"></div>

    <div class="relative max-w-7xl mx-auto px-6 pt-32 pb-24 lg:pt-40 lg:pb-32">

        <div class="grid lg:grid-cols-2 gap-14 lg:gap-20 items-center">

            <!-- LEFT CONTENT -->
            <div>

                <!-- Badge -->
                <div class="inline-flex items-center gap-2 bg-white/10 border border-white/10 backdrop-blur-md px-4 py-2 rounded-full mb-7 shadow-lg">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-400"></span>
                    </span>

                    <span class="text-sm font-medium text-emerald-100">
                        Lapangan siap digunakan
                    </span>
                </div>

                <!-- Heading -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-extrabold leading-[1.08] tracking-tight">
                    Main Lebih Seru,
                    <span class="block mt-2">
                        Booking Lebih
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-300 via-teal-300 to-cyan-300">
                            Gampang.
                        </span>
                    </span>
                </h1>

                <!-- Description -->
                <p class="mt-7 text-base sm:text-lg text-slate-300 max-w-xl leading-relaxed">
                    Cari lapangan favoritmu, pilih jadwal yang tersedia,
                    lalu booking dengan mudah. Nggak perlu ribet,
                    tinggal pilih dan langsung main!
                </p>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 mt-9">

                    <a href="#daftar-lapangan"
                       class="group inline-flex items-center justify-center gap-3 bg-gradient-to-r from-emerald-400 to-teal-400 text-slate-950 font-bold px-7 py-4 rounded-2xl shadow-xl shadow-emerald-500/20 hover:shadow-emerald-400/40 hover:-translate-y-1 transition duration-300">

                        <span>Lihat Lapangan</span>

                        <span class="group-hover:translate-y-1 transition">
                            ↓
                        </span>
                    </a>

                    <a href="/booking/create"
                       class="inline-flex items-center justify-center gap-3 bg-white/10 hover:bg-white/15 border border-white/10 backdrop-blur-md text-white font-bold px-7 py-4 rounded-2xl transition duration-300">

                        <span>⚡</span>
                        <span>Booking Sekarang</span>

                    </a>

                </div>

                <!-- Mini Stats -->
                <div class="flex flex-wrap gap-8 mt-12 pt-8 border-t border-white/10">

                    <div>
                        <div class="text-2xl font-bold">⚽</div>
                        <p class="text-sm text-slate-400 mt-1">Futsal</p>
                    </div>

                    <div>
                        <div class="text-2xl font-bold">🏸</div>
                        <p class="text-sm text-slate-400 mt-1">Badminton</p>
                    </div>

                    <div>
                        <div class="text-2xl font-bold">⚡</div>
                        <p class="text-sm text-slate-400 mt-1">Booking Mudah</p>
                    </div>

                </div>

            </div>


            <!-- RIGHT VISUAL -->
            <div class="relative hidden lg:block">

                <!-- Main Card -->
                <div class="relative">

                    <!-- Glow -->
                    <div class="absolute -inset-5 bg-gradient-to-r from-emerald-500/30 to-teal-500/20 rounded-[3rem] blur-2xl"></div>

                    <!-- Card -->
                    <div class="relative bg-white/10 backdrop-blur-xl border border-white/15 rounded-[2.5rem] p-5 shadow-2xl">

                        <!-- Fake Image / Court Visual -->
                        <div class="relative h-[420px] rounded-[2rem] overflow-hidden bg-gradient-to-br from-emerald-500 via-teal-500 to-cyan-600">

                            <!-- Court Lines -->
                            <div class="absolute inset-8 border-2 border-white/40 rounded-2xl"></div>

                            <div class="absolute top-1/2 left-8 right-8 border-t-2 border-white/40"></div>

                            <div class="absolute top-8 bottom-8 left-1/2 border-l-2 border-white/40"></div>

                            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-28 h-28 border-2 border-white/40 rounded-full"></div>

                            <!-- Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>

                            <!-- Court Text -->
                            <div class="absolute bottom-7 left-7 right-7">

                                <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md px-3 py-1.5 rounded-full text-xs font-semibold mb-3">
                                    <span class="w-2 h-2 bg-emerald-300 rounded-full"></span>
                                    Lapangan Tersedia
                                </div>

                                <h3 class="text-3xl font-bold">
                                    ArenaJuara
                                </h3>

                                <p class="text-white/70 text-sm mt-1">
                                    Tempat seru buat olahraga bareng
                                </p>

                            </div>

                        </div>

                        <!-- Booking Info -->
                        <div class="grid grid-cols-2 gap-3 mt-4">

                            <div class="bg-white/10 rounded-2xl p-4">
                                <p class="text-xs text-slate-400">
                                    Mulai dari
                                </p>

                                <p class="text-lg font-bold mt-1">
                                    Harga Terjangkau
                                </p>
                            </div>

                            <div class="bg-white/10 rounded-2xl p-4">
                                <p class="text-xs text-slate-400">
                                    Booking
                                </p>

                                <p class="text-lg font-bold mt-1">
                                    Online ⚡
                                </p>
                            </div>

                        </div>

                    </div>

                    <!-- Floating Card -->
                    <div class="absolute -left-10 top-16 bg-white text-slate-800 rounded-2xl shadow-2xl p-4 w-48 animate-bounce"
                         style="animation-duration: 3s;">

                        <div class="flex items-center gap-3">

                            <div class="w-11 h-11 rounded-xl bg-emerald-100 flex items-center justify-center text-xl">
                                📅
                            </div>

                            <div>
                                <p class="text-xs text-slate-400">
                                    Jadwal
                                </p>

                                <p class="font-bold text-sm">
                                    Mudah Dipilih
                                </p>
                            </div>

                        </div>

                    </div>

                    <!-- Floating Card 2 -->
                    <div class="absolute -right-8 bottom-24 bg-white text-slate-800 rounded-2xl shadow-2xl p-4 w-52">

                        <div class="flex items-center gap-3">

                            <div class="w-11 h-11 rounded-xl bg-teal-100 flex items-center justify-center text-xl">
                                ⚡
                            </div>

                            <div>
                                <p class="text-xs text-slate-400">
                                    Proses
                                </p>

                                <p class="font-bold text-sm">
                                    Cepat & Praktis
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Bottom Curve -->
    <div class="absolute bottom-0 left-0 right-0 h-10 bg-white rounded-t-[50%]"></div>

</section>



    <!-- ================= COURTS ================= -->

    <main id="daftar-lapangan" class="mx-auto max-w-7xl px-6 py-24">


        <!-- Section Heading -->

        <div class="mb-12 flex flex-col justify-between gap-5 md:flex-row md:items-end">

            <div>

                <div class="mb-4 inline-flex items-center gap-2 rounded-full
                            bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-600">

                    🏟️
                    Pilihan Lapangan

                </div>


                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900
                           sm:text-4xl md:text-5xl">

                    Pilih Lapanganmu.

                </h2>


                <p class="mt-3 max-w-xl text-sm leading-6 text-slate-500">

                    Pilih lapangan yang paling cocok untuk pertandinganmu.
                    Booking sekarang sebelum slot favoritmu penuh.

                </p>

                @if(isset($cabangs) && count($cabangs) > 0)
                <form action="/#daftar-lapangan" method="GET" class="mt-5 flex flex-wrap items-center gap-2">
                    <select name="cabang_id"
                            onchange="this.form.submit()"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm focus:border-emerald-500 focus:outline-none">
                        <option value="">Semua Cabang</option>
                        @foreach($cabangs as $c)
                            <option value="{{ $c->id }}" {{ request('cabang_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                </form>
                @endif

            </div>


            <div class="hidden rounded-xl border border-slate-200 bg-white px-4 py-3
                        shadow-sm md:block">

                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Tersedia
                </p>

                <p class="mt-1 text-sm font-bold text-slate-800">
                    Siap untuk dibooking ⚡
                </p>

            </div>

        </div>



        <!-- GRID -->

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">


            @foreach($lapangans as $lapangan)

            <!-- CARD -->

            <div class="court-card group flex flex-col justify-between overflow-hidden rounded-3xl border
                        border-slate-200/80 bg-white shadow-sm">

                <div>

                    <!-- IMAGE -->

                    <div class="relative m-3 overflow-hidden rounded-2xl">


                        @if($lapangan->foto)

                            <div class="h-52 overflow-hidden">

                                <img
                                    src="{{ asset('storage/lapangan/' . $lapangan->foto) }}"
                                    alt="{{ $lapangan->nama_lapangan }}"
                                    class="court-image h-full w-full object-cover"
                                >

                            </div>

                        @else

                            <div class="h-52 flex items-center justify-center text-7xl
                                {{ $lapangan->jenis == 'Futsal'
                                    ? 'bg-gradient-to-br from-blue-50 via-blue-100 to-blue-200 text-blue-500'
                                    : 'bg-gradient-to-br from-orange-50 via-orange-100 to-orange-200 text-orange-500' }}">

                                {{ $lapangan->jenis == 'Futsal' ? '⚽' : '🏸' }}

                            </div>

                        @endif


                        <!-- Overlay -->

                        <div class="pointer-events-none absolute inset-0
                                    bg-gradient-to-t from-black/30 via-transparent to-transparent">
                        </div>


                        <!-- Sport Badge -->

                        <div class="absolute left-4 top-4">

                            <span class="inline-flex items-center gap-1.5 rounded-full
                                         border border-white/60 bg-white/90 px-3 py-1.5
                                         text-[10px] font-extrabold uppercase tracking-wide
                                         shadow-lg backdrop-blur-md
                                {{ $lapangan->jenis == 'Futsal'
                                    ? 'text-blue-600'
                                    : 'text-orange-600' }}">

                                {{ $lapangan->jenis == 'Futsal' ? '⚽' : '🏸' }}

                                {{ $lapangan->jenis }}

                            </span>

                        </div>


                        <!-- Status -->

                        <div class="absolute right-4 top-4">

                            @if($lapangan->status == 'Tersedia')

                                <span class="inline-flex items-center gap-1.5 rounded-full
                                             bg-emerald-500 px-3 py-1.5 text-[10px]
                                             font-bold text-white shadow-lg">

                                    <span class="h-1.5 w-1.5 rounded-full bg-white"></span>

                                    Tersedia

                                </span>

                            @else

                                <span class="inline-flex items-center gap-1.5 rounded-full
                                             bg-slate-800/80 px-3 py-1.5 text-[10px]
                                             font-bold text-white backdrop-blur">

                                    Tidak tersedia

                                </span>

                            @endif

                        </div>


                    </div>



                    <!-- CONTENT -->

                    <div class="px-5 pt-2">


                        <h3 class="truncate text-lg font-extrabold text-slate-900">

                            {{ $lapangan->nama_lapangan }}

                        </h3>


                        <div class="mt-2 flex items-center gap-2 text-xs font-semibold text-emerald-700">

                            <span class="flex h-6 w-6 items-center justify-center
                                         rounded-lg bg-emerald-50">

                                📍

                            </span>

                            <span>
                                {{ $lapangan->cabang->nama_cabang ?? 'Cabang Belum Diatur' }}
                            </span>

                        </div>


                    </div>

                </div>


                <div class="px-5 pb-5">

                    <!-- PRICE -->

                    <div class="my-5 border-t border-slate-100 pt-5">

                        <p class="mb-1 text-[10px] font-semibold uppercase
                                  tracking-wider text-slate-400">

                            Harga sewa

                        </p>


                        <div class="flex items-end gap-1">

                            <span class="text-2xl font-extrabold tracking-tight
                                         text-slate-900">

                                Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}

                            </span>

                            <span class="mb-1 text-xs text-slate-400">
                                / jam
                            </span>

                        </div>

                    </div>



                    <!-- BUTTON -->

                    @if($lapangan->status == 'Tersedia')

                        <a href="/booking/create?lapangan={{ $lapangan->id }}"
                           class="booking-btn flex w-full items-center justify-center
                                  gap-2 rounded-xl bg-slate-900 py-3.5 text-xs
                                  font-bold text-white shadow-lg shadow-slate-900/10
                                  hover:bg-emerald-600">

                            Pilih Lapangan

                            <span>→</span>

                        </a>

                    @else

                        <button disabled
                            class="flex w-full cursor-not-allowed items-center
                                   justify-center gap-2 rounded-xl bg-slate-100
                                   py-3.5 text-xs font-bold text-slate-400">

                            🚧
                            Tidak Tersedia

                        </button>

                    @endif


                </div>

            </div>


            @endforeach

        </div>

    </main>



    <!-- ================= WHY ARENAJUARA ================= -->

    <section class="border-y border-slate-200 bg-white py-20">

        <div class="mx-auto max-w-7xl px-6">

            <div class="mx-auto mb-12 max-w-2xl text-center">

                <p class="mb-3 text-xs font-bold uppercase tracking-[2px] text-emerald-600">
                    Kenapa ArenaJuara?
                </p>

                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900">
                    Main olahraga tanpa ribet.
                </h2>

            </div>


            <div class="grid gap-6 md:grid-cols-3">


                <div class="rounded-3xl border border-slate-100 bg-slate-50 p-7
                            transition hover:-translate-y-1 hover:shadow-xl">

                    <div class="mb-5 flex h-12 w-12 items-center justify-center
                                rounded-2xl bg-emerald-100 text-xl">

                        ⚡

                    </div>

                    <h3 class="font-bold text-slate-900">
                        Booking Cepat
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Pilih lapangan dan waktu bermain tanpa proses yang ribet.
                    </p>

                </div>


                <div class="rounded-3xl border border-slate-100 bg-slate-50 p-7
                            transition hover:-translate-y-1 hover:shadow-xl">

                    <div class="mb-5 flex h-12 w-12 items-center justify-center
                                rounded-2xl bg-blue-100 text-xl">

                        🏟️

                    </div>

                    <h3 class="font-bold text-slate-900">
                        Pilihan Lapangan
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Temukan lapangan futsal dan badminton sesuai kebutuhanmu.
                    </p>

                </div>


                <div class="rounded-3xl border border-slate-100 bg-slate-50 p-7
                            transition hover:-translate-y-1 hover:shadow-xl">

                    <div class="mb-5 flex h-12 w-12 items-center justify-center
                                rounded-2xl bg-yellow-100 text-xl">

                        🛡️

                    </div>

                    <h3 class="font-bold text-slate-900">
                        Jadwal Lebih Jelas
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Cek ketersediaan lapangan sebelum melakukan booking.
                    </p>

                </div>


            </div>

        </div>

    </section>



    <!-- ================= CTA ================= -->

    <section class="px-6 py-20">

        <div class="cta-box relative mx-auto max-w-6xl overflow-hidden
                    rounded-[2rem] bg-gradient-to-br from-emerald-600
                    via-emerald-500 to-teal-500 p-8 text-white
                    shadow-xl md:p-12">


            <!-- Decoration -->

            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full
                        bg-white/10">
            </div>

            <div class="absolute -bottom-28 -left-20 h-64 w-64 rounded-full
                        bg-black/10">
            </div>


            <div class="relative flex flex-col justify-between gap-8 md:flex-row
                        md:items-center">

                <div>

                    <p class="mb-2 text-xs font-bold uppercase tracking-[2px]
                              text-emerald-100">

                        SIAP BERMAIN?

                    </p>

                    <h2 class="max-w-xl text-2xl font-extrabold tracking-tight
                               sm:text-3xl md:text-4xl">

                        Waktunya ajak timmu dan mulai pertandingan!

                    </h2>

                    <p class="mt-3 max-w-lg text-sm leading-6 text-emerald-50">

                        Pilih lapangan favoritmu dan amankan jadwal bermain
                        sebelum slotnya diambil orang lain.

                    </p>

                </div>


                <a href="/booking/create"
                   class="group flex shrink-0 items-center justify-center gap-3
                          rounded-xl bg-white px-7 py-4 text-sm font-extrabold
                          text-emerald-600 shadow-xl transition
                          hover:-translate-y-1 hover:bg-emerald-50">

                    Booking Sekarang

                    <span class="transition group-hover:translate-x-1">
                        →
                    </span>

                </a>

            </div>

        </div>

    </section>



    <!-- ================= FOOTER ================= -->

    <footer class="bg-[#0b1120] text-slate-400">

        <div class="mx-auto max-w-7xl px-6 py-12">

            <div class="grid gap-10 md:grid-cols-3">


                <!-- BRAND -->

                <div>

                    <div class="flex items-center gap-3">

                        <div class="flex h-10 w-10 items-center justify-center
                                    rounded-xl bg-emerald-500 text-lg">

                            ⚽

                        </div>

                        <div class="text-xl font-extrabold text-white">

                            Arena<span class="text-emerald-500">Juara</span>

                        </div>

                    </div>

                    <p class="mt-4 max-w-sm text-sm leading-6 text-slate-500">

                        Sistem informasi booking lapangan olahraga
                        yang simpel, cepat, dan nyaman digunakan.

                    </p>

                </div>


                <!-- QUICK MENU -->

                <div>

                    <h3 class="mb-4 text-sm font-bold text-white">
                        Quick Menu
                    </h3>

                    <div class="space-y-3 text-sm">

                        <a href="/" class="block transition hover:text-emerald-400">
                            Home
                        </a>

                        <a href="#daftar-lapangan" class="block transition hover:text-emerald-400">
                            Daftar Lapangan
                        </a>

                        <a href="/booking/create" class="block transition hover:text-emerald-400">
                            Booking
                        </a>

                    </div>

                </div>


                <!-- INFO -->

                <div>

                    <h3 class="mb-4 text-sm font-bold text-white">
                        ArenaJuara
                    </h3>

                    <p class="text-sm leading-6 text-slate-500">
                        Main bareng lebih seru.
                        Booking lapangan lebih gampang.
                    </p>

                </div>

            </div>


            <div class="mt-10 border-t border-white/10 pt-6 text-center
                        text-xs text-slate-600">

                &copy; 2026 ArenaJuara. All rights reserved.

            </div>

        </div>

    </footer>


</body>
</html>