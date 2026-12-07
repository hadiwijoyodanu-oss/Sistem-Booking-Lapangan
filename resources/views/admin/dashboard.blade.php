<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - ArenaJuara</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            transition: background-color .3s ease, color .3s ease;
        }

        .sidebar {
            transition: all .3s ease;
        }

        .glass {
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .card {
            transition: all .3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .menu-item {
            transition: all .25s ease;
        }

        .menu-item:hover {
            transform: translateX(4px);
        }

        .stat-card {
            transition: all .3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px) scale(1.01);
        }

        .gradient-border {
            position: relative;
            overflow: hidden;
        }

        .gradient-border::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 1px;
            background: linear-gradient(
                135deg,
                rgba(16,185,129,.6),
                rgba(20,184,166,.1),
                rgba(59,130,246,.3)
            );

            -webkit-mask:
                linear-gradient(#fff 0 0) content-box,
                linear-gradient(#fff 0 0);

            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%,100% {
                opacity: 1;
            }

            50% {
                opacity: .5;
            }
        }

        .fade-up {
            animation: fadeUp .6s ease forwards;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .scrollbar::-webkit-scrollbar {
            width: 5px;
        }

        .scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 20px;
        }
    </style>
</head>

<body class="bg-[#f4f7fb] text-slate-800 dark:bg-[#0b1120] dark:text-white">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="sidebar hidden lg:flex fixed left-0 top-0 z-50 h-screen w-[260px] flex-col
        bg-[#0f172a] text-white shadow-2xl">

        <!-- LOGO -->
        <div class="flex items-center gap-3 px-7 py-7">

            <div class="flex h-11 w-11 items-center justify-center rounded-2xl
                bg-gradient-to-br from-emerald-400 to-teal-500 shadow-lg shadow-emerald-500/30">

                <span class="text-2xl">⚽</span>

            </div>

            <div>
                <h1 class="text-lg font-extrabold tracking-tight">
                    ArenaJuara
                </h1>

                <p class="text-[10px] uppercase tracking-[2px] text-slate-400">
                    Admin Panel
                </p>
            </div>

        </div>

        <!-- MENU -->
        <div class="px-4 mt-3">

            <p class="px-4 mb-3 text-[10px] font-bold uppercase tracking-[2px] text-slate-500">
                Menu Utama
            </p>

            <a href="/admin/dashboard{{ !empty($cabangId) ? '?cabang_id=' . $cabangId : '' }}"
               class="menu-item mb-2 flex items-center gap-3 rounded-xl
               bg-gradient-to-r from-emerald-500 to-teal-500
               px-4 py-3.5 font-semibold shadow-lg shadow-emerald-500/20">

                <span class="text-lg">📊</span>
                <span>Dashboard</span>

            </a>

            <a href="/admin/lapangan"
               class="menu-item mb-2 flex items-center gap-3 rounded-xl
               px-4 py-3.5 text-slate-300 hover:bg-white/10 hover:text-white">

                <span class="text-lg">🏟️</span>
                <span>Kelola Lapangan</span>

            </a>

            <a href="/admin/laporan/download{{ !empty($cabangId) ? '?cabang_id=' . $cabangId : '' }}"
               class="menu-item mb-2 flex items-center gap-3 rounded-xl
               px-4 py-3.5 text-slate-300 hover:bg-white/10 hover:text-white">

                <span class="text-lg">📈</span>
                <span>Laporan</span>

            </a>

            <div class="my-6 border-t border-white/10"></div>

            <p class="px-4 mb-3 text-[10px] font-bold uppercase tracking-[2px] text-slate-500">
                Sistem
            </p>

            <a href="/"
               class="menu-item flex items-center gap-3 rounded-xl
               px-4 py-3.5 text-slate-300 hover:bg-white/10 hover:text-white">

                <span class="text-lg">🌐</span>
                <span>Lihat Website</span>

            </a>

        </div>

        <!-- ADMIN PROFILE -->
        <div class="mt-auto p-4">

            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                <div class="flex items-center gap-3">

                    <div class="relative">

                        <div class="flex h-11 w-11 items-center justify-center
                            rounded-full bg-gradient-to-br from-emerald-400 to-teal-500
                            font-bold text-white">

                            A

                        </div>

                        <span class="absolute bottom-0 right-0 h-3 w-3
                            rounded-full border-2 border-[#0f172a] bg-emerald-400">
                        </span>

                    </div>

                    <div class="min-w-0">

                        <p class="truncate text-sm font-bold">
                            Administrator
                        </p>

                        <p class="text-xs text-slate-400">
                            Online sekarang
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </aside>


    <!-- MAIN -->
    <main class="w-full lg:ml-[260px]">

        <!-- TOPBAR -->
        <header class="sticky top-0 z-40 glass border-b border-slate-200/70
            bg-white/80 dark:border-white/10 dark:bg-[#0b1120]/80">

            <div class="flex h-[76px] items-center justify-between px-5 md:px-8">

                <div>

                    <p class="text-xs font-medium text-slate-400">
                        Admin Dashboard
                    </p>

                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                        ArenaJuara Management
                    </h2>

                </div>


                <div class="flex items-center gap-3">

                    <!-- DARK MODE -->
                    <button
                        onclick="document.documentElement.classList.toggle('dark')"
                        class="flex h-10 w-10 items-center justify-center rounded-xl
                        bg-slate-100 text-lg transition hover:bg-slate-200
                        dark:bg-white/10 dark:hover:bg-white/20">

                        🌙

                    </button>


                    <!-- NOTIFICATION -->
                    <button
                        class="relative flex h-10 w-10 items-center justify-center rounded-xl
                        bg-slate-100 text-lg transition hover:bg-slate-200
                        dark:bg-white/10 dark:hover:bg-white/20">

                        🔔

                        <span class="absolute right-2 top-2 h-2 w-2 rounded-full
                            bg-red-500 ring-2 ring-white dark:ring-[#0b1120]">
                        </span>

                    </button>


                    <!-- VIEW WEBSITE -->
                    <a href="/"
                       class="hidden sm:flex items-center gap-2 rounded-xl
                       bg-slate-900 px-4 py-2.5 text-xs font-bold text-white
                       shadow-lg transition hover:-translate-y-0.5 hover:bg-slate-800
                       dark:bg-emerald-500 dark:hover:bg-emerald-400">

                        🌐
                        Lihat Website

                    </a>

                </div>

            </div>

        </header>


        <!-- CONTENT -->
        <div class="p-5 md:p-8">


            <!-- WELCOME -->
            <section class="fade-up mb-8">

                <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">

                    <div>

                        <p class="mb-2 text-sm font-medium text-emerald-600 dark:text-emerald-400">
                            Selamat datang kembali 👋
                        </p>

                        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900
                            dark:text-white md:text-4xl">

                            Dashboard Admin

                        </h1>

                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                            Pantau booking, pendapatan, dan aktivitas ArenaJuara.
                        </p>

                        <!-- FILTER CABANG -->
                        <form action="/admin/dashboard" method="GET" class="mt-4 inline-flex items-center gap-2">
                            <select name="cabang_id"
                                    onchange="this.form.submit()"
                                    class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 shadow-sm focus:border-emerald-500 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white">
                                <option value="" class="text-slate-900">Semua Cabang</option>
                                @foreach($cabangs ?? [] as $cab)
                                    <option value="{{ $cab->id }}" class="text-slate-900" {{ ($cabangId ?? '') == $cab->id ? 'selected' : '' }}>
                                        {{ $cab->nama_cabang }}
                                    </option>
                                @endforeach
                            </select>
                        </form>

                    </div>

                    <div class="rounded-xl border border-slate-200 bg-white px-4 py-3
                        shadow-sm dark:border-white/10 dark:bg-white/5">

                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Hari ini
                        </p>

                        <p class="mt-1 text-sm font-bold">
                            {{ date('d M Y') }}
                        </p>

                    </div>

                </div>

            </section>


            <!-- STATISTICS -->
            <section class="mb-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

                <!-- STAT 1 -->
                <div class="stat-card card rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm dark:border-white/10 dark:bg-white/[0.04]">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="text-xs font-semibold text-slate-400">
                                Pendapatan Minggu Ini
                            </p>

                            <h3 class="mt-2 text-xl font-extrabold">
                                Rp {{ number_format($pendapatan_minggu_ini, 0, ',', '.') }}
                            </h3>

                            <div class="mt-3 flex items-center gap-1 text-xs font-semibold
                                text-emerald-500">

                                <span>↗</span>
                                <span>Pendapatan aktif</span>

                            </div>

                        </div>

                        <div class="flex h-11 w-11 items-center justify-center
                            rounded-xl bg-emerald-50 text-xl dark:bg-emerald-500/10">

                            💰

                        </div>

                    </div>

                </div>


                <!-- STAT 2 -->
                <div class="stat-card card rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm dark:border-white/10 dark:bg-white/[0.04]">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="text-xs font-semibold text-slate-400">
                                Aktivitas Hari Ini
                            </p>

                            <h3 class="mt-2 text-xl font-extrabold">
                                {{ count($jadwal_hari_ini) }}
                            </h3>

                            <p class="mt-3 text-xs text-slate-400">
                                Jadwal booking
                            </p>

                        </div>

                        <div class="flex h-11 w-11 items-center justify-center
                            rounded-xl bg-blue-50 text-xl dark:bg-blue-500/10">

                            📅

                        </div>

                    </div>

                </div>


                <!-- STAT 3 -->
                <div class="stat-card card rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm dark:border-white/10 dark:bg-white/[0.04]">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="text-xs font-semibold text-slate-400">
                                Total Transaksi
                            </p>

                            <h3 class="mt-2 text-xl font-extrabold">
                                {{ count($semua_booking) }}
                            </h3>

                            <p class="mt-3 text-xs text-slate-400">
                                Semua booking
                            </p>

                        </div>

                        <div class="flex h-11 w-11 items-center justify-center
                            rounded-xl bg-purple-50 text-xl dark:bg-purple-500/10">

                            💳

                        </div>

                    </div>

                </div>


                <!-- STAT 4 -->
                <div class="stat-card card rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm dark:border-white/10 dark:bg-white/[0.04]">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="text-xs font-semibold text-slate-400">
                                Status Sistem
                            </p>

                            <h3 class="mt-2 text-xl font-extrabold">
                                Aktif
                            </h3>

                            <div class="mt-3 flex items-center gap-2 text-xs font-semibold
                                text-emerald-500">

                                <span class="pulse h-2 w-2 rounded-full bg-emerald-500"></span>

                                Sistem berjalan normal

                            </div>

                        </div>

                        <div class="flex h-11 w-11 items-center justify-center
                            rounded-xl bg-orange-50 text-xl dark:bg-orange-500/10">

                            ⚡

                        </div>

                    </div>

                </div>

            </section>


            <!-- INCOME HERO -->
            <section class="gradient-border mb-8 overflow-hidden rounded-3xl">

                <div class="relative overflow-hidden rounded-3xl
                    bg-gradient-to-br from-[#0f172a] via-[#123d3a] to-[#047857]
                    p-7 text-white md:p-9">

                    <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full
                        bg-emerald-400/20 blur-3xl">
                    </div>

                    <div class="absolute -bottom-32 right-40 h-64 w-64 rounded-full
                        bg-teal-400/10 blur-3xl">
                    </div>


                    <div class="relative z-10 flex flex-col justify-between gap-8 md:flex-row
                        md:items-center">

                        <div>

                            <div class="mb-4 flex items-center gap-2">

                                <div class="flex h-8 w-8 items-center justify-center
                                    rounded-lg bg-white/10">

                                    💰

                                </div>

                                <span class="text-xs font-semibold uppercase tracking-wider
                                    text-emerald-200">

                                    Financial Overview

                                </span>

                            </div>

                            <p class="text-sm text-emerald-100">
                                Total Pendapatan Minggu Ini
                            </p>

                            <h2 class="mt-2 text-3xl font-extrabold tracking-tight md:text-5xl">

                                Rp {{ number_format($pendapatan_minggu_ini, 0, ',', '.') }}

                            </h2>

                            <p class="mt-3 max-w-xl text-xs leading-relaxed text-emerald-100/80">

                                Pendapatan dihitung berdasarkan pembayaran DP dan pelunasan
                                transaksi ArenaJuara minggu ini.

                            </p>

                        </div>


                        <a href="/admin/laporan/download{{ !empty($cabangId) ? '?cabang_id=' . $cabangId : '' }}"
                           class="group inline-flex items-center justify-center gap-3 rounded-2xl
                           bg-white px-6 py-4 text-sm font-bold text-slate-900 shadow-xl
                           transition hover:-translate-y-1 hover:shadow-2xl">

                            <span class="text-lg transition group-hover:scale-110">
                                📥
                            </span>

                            Download Laporan

                            <span class="transition group-hover:translate-x-1">
                                →
                            </span>

                        </a>

                    </div>

                </div>

            </section>


            <!-- TODAY SCHEDULE -->
            <section class="card mb-8 overflow-hidden rounded-3xl border border-slate-200
                bg-white shadow-sm dark:border-white/10 dark:bg-white/[0.04]">

                <div class="flex flex-col justify-between gap-4 border-b border-slate-100
                    p-6 dark:border-white/10 md:flex-row md:items-center">

                    <div class="flex items-center gap-4">

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl
                            bg-emerald-50 text-xl dark:bg-emerald-500/10">

                            📅

                        </div>

                        <div>

                            <h2 class="font-bold text-slate-900 dark:text-white">
                                Jadwal Lapangan Hari Ini
                            </h2>

                            <p class="text-xs text-slate-400">
                                {{ date('d M Y') }}
                            </p>

                        </div>

                    </div>

                    <div class="flex items-center gap-2">

                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>

                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">
                            {{ count($jadwal_hari_ini) }} jadwal aktif
                        </span>

                    </div>

                </div>


                <div class="scrollbar overflow-x-auto">

                    <table class="w-full min-w-[700px]">

                        <thead>

                            <tr class="bg-slate-50 text-left text-[11px] uppercase
                                tracking-wider text-slate-400 dark:bg-white/[0.02]">

                                <th class="px-6 py-4 font-bold">
                                    Jam Main
                                </th>

                                <th class="px-6 py-4 font-bold">
                                    Lapangan
                                </th>

                                <th class="px-6 py-4 font-bold">
                                    Penyewa
                                </th>

                                <th class="px-6 py-4 font-bold">
                                    Pembayaran
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($jadwal_hari_ini as $jadwal)

                                @php
                                    $jam_selesai = date(
                                        'H:i',
                                        strtotime(
                                            $jadwal->jadwal_main .
                                            ' + ' .
                                            $jadwal->durasi_jam .
                                            ' hours'
                                        )
                                    );
                                @endphp

                                <tr class="group border-t border-slate-100 transition
                                    hover:bg-emerald-50/50 dark:border-white/5
                                    dark:hover:bg-emerald-500/5">

                                    <td class="px-6 py-5">

                                        <div class="inline-flex items-center gap-2 rounded-xl
                                            bg-emerald-50 px-3 py-2 text-xs font-bold
                                            text-emerald-600 dark:bg-emerald-500/10
                                            dark:text-emerald-400">

                                            🕐

                                            {{ date('H:i', strtotime($jadwal->jadwal_main)) }}
                                            -
                                            {{ $jam_selesai }}

                                        </div>

                                    </td>


                                    <td class="px-6 py-5">

                                        <div class="flex items-center gap-3">

                                            <div class="flex h-9 w-9 items-center justify-center
                                                rounded-lg bg-slate-100 dark:bg-white/10">

                                                🏟️

                                            </div>

                                            <div>
                                                <p class="text-sm font-semibold">
                                                    {{ $jadwal->lapangan->nama_lapangan ?? '-' }}
                                                </p>
                                                <p class="text-xs font-medium text-emerald-600 dark:text-emerald-400">
                                                    📍 {{ $jadwal->lapangan->cabang->nama_cabang ?? 'Cabang Belum Diatur' }}
                                                </p>
                                            </div>

                                        </div>

                                    </td>


                                    <td class="px-6 py-5">

                                        <p class="text-sm font-semibold">
                                            {{ $jadwal->nama_pemesan }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $jadwal->no_wa }}
                                        </p>

                                    </td>


                                    <td class="px-6 py-5">

                                        @if($jadwal->status_pembayaran == 'DP Lunas')

                                            <span class="inline-flex items-center gap-2 rounded-full
                                                bg-orange-50 px-3 py-2 text-[11px] font-bold
                                                text-orange-600 dark:bg-orange-500/10
                                                dark:text-orange-400">

                                                <span class="h-1.5 w-1.5 rounded-full bg-orange-500"></span>

                                                DP LUNAS

                                            </span>

                                            <p class="mt-1 text-[10px] text-slate-400">

                                                Sisa Rp
                                                {{ number_format($jadwal->sisa_tagihan,0,',','.') }}

                                            </p>

                                        @else

                                            <span class="inline-flex items-center gap-2 rounded-full
                                                bg-emerald-50 px-3 py-2 text-[11px] font-bold
                                                text-emerald-600 dark:bg-emerald-500/10
                                                dark:text-emerald-400">

                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>

                                                LUNAS

                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4" class="px-6 py-14 text-center">

                                        <div class="mx-auto flex h-14 w-14 items-center justify-center
                                            rounded-2xl bg-slate-100 text-2xl dark:bg-white/10">

                                            📭

                                        </div>

                                        <p class="mt-4 text-sm font-semibold">
                                            Belum ada jadwal hari ini
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            Jadwal booking akan muncul di sini.
                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>


            <!-- DATA TRANSAKSI -->
            <section class="card overflow-hidden rounded-3xl border border-slate-200
                bg-white shadow-sm dark:border-white/10 dark:bg-white/[0.04]">

                <div class="flex flex-col justify-between gap-4 border-b border-slate-100
                    p-6 dark:border-white/10 md:flex-row md:items-center">

                    <div class="flex items-center gap-4">

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl
                            bg-purple-50 text-xl dark:bg-purple-500/10">

                            💳

                        </div>

                        <div>

                            <h2 class="font-bold text-slate-900 dark:text-white">
                                Data Transaksi
                            </h2>

                            <p class="text-xs text-slate-400">
                                Kelola pembayaran dan pelunasan
                            </p>

                        </div>

                    </div>

                    <div class="flex items-center gap-2">

                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>

                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">
                            {{ count($semua_booking) }} transaksi
                        </span>

                    </div>

                </div>


                <div class="scrollbar overflow-x-auto">

                    <table class="w-full min-w-[750px]">

                        <thead>

                            <tr class="bg-slate-50 text-left text-[11px] uppercase
                                tracking-wider text-slate-400 dark:bg-white/[0.02]">

                                <th class="px-6 py-4 font-bold">
                                    ID
                                </th>

                                <th class="px-6 py-4 font-bold">
                                    Nama & Cabang
                                </th>

                                <th class="px-6 py-4 font-bold">
                                    Total Tagihan
                                </th>

                                <th class="px-6 py-4 font-bold">
                                    Status
                                </th>

                                <th class="px-6 py-4 font-bold">
                                    Aksi
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($semua_booking as $trx)

                                <tr class="group border-t border-slate-100 transition
                                    hover:bg-slate-50/70 dark:border-white/5
                                    dark:hover:bg-white/[0.02]">

                                    <td class="px-6 py-4">
                                        <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-700 dark:bg-white/10 dark:text-slate-200">
                                            #AJ-{{ $trx->id }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold">
                                            {{ $trx->nama_pemesan }}
                                        </p>
                                        <p class="text-xs text-slate-400">
                                            {{ $trx->lapangan->nama_lapangan ?? '-' }} •
                                            <span class="font-semibold text-emerald-600 dark:text-emerald-400">
                                                {{ $trx->lapangan->cabang->nama_cabang ?? 'Cabang Belum Diatur' }}
                                            </span>
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-sm font-bold">
                                        Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if($trx->status_pembayaran == 'Lunas Sepenuhnya')
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                                                ✓ Lunas
                                            </span>
                                        @elseif($trx->status_pembayaran == 'DP Lunas')
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 px-3 py-1.5 text-xs font-bold text-orange-600 dark:bg-orange-500/10 dark:text-orange-400">
                                                DP Lunas
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600 dark:bg-white/10 dark:text-slate-300">
                                                {{ $trx->status_pembayaran }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        @if($trx->status_pembayaran == 'DP Lunas')
                                            <a href="/admin/lunasi/{{ $trx->id }}"
                                               class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white shadow transition hover:bg-blue-500">
                                                🧾 Tampilkan QRIS
                                            </a>
                                        @elseif($trx->status_pembayaran == 'Lunas Sepenuhnya')
                                            <a href="/admin/struk-lunas/{{ $trx->id }}"
                                               class="inline-flex items-center gap-2 rounded-xl bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100 dark:bg-emerald-500/10 dark:text-emerald-400">
                                                📄 Lihat Struk
                                            </a>
                                        @else
                                            <span class="text-xs italic text-slate-400">
                                                Belum ada pembayaran
                                            </span>
                                        @endif
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-400">
                                        Belum ada data transaksi.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

        </div>

    </main>

</div>

</body>
</html>