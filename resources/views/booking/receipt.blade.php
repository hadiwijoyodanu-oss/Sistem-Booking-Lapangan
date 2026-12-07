<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket ArenaJuara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-slate-100 text-gray-800 py-10 flex justify-center items-center min-h-screen">

    <main class="w-full max-w-md px-6">
        <!-- Bagian Tiket -->
        <div class="bg-white rounded-3xl shadow-lg overflow-hidden border border-gray-200">
            
            <!-- Header Tiket -->
            <div class="bg-emerald-600 text-white text-center py-6 px-4">
                <div class="text-2xl font-bold mb-1">🏆 ArenaJuara</div>
                <div class="text-emerald-100 text-sm">E-Ticket & Bukti Pembayaran</div>
            </div>

            <!-- Body Tiket -->
            <div class="p-6">
                <div class="text-center mb-6">
                    <span class="inline-block bg-emerald-100 text-emerald-700 px-4 py-1.5 rounded-full text-sm font-bold tracking-wide">
                        STATUS: {{ strtoupper($booking->status_pembayaran) }}
                    </span>
                </div>

                <div class="space-y-4 text-sm">
                    <div class="flex justify-between border-b border-dashed border-gray-200 pb-3">
                        <span class="text-gray-500">ID Booking</span>
                        <span class="font-bold text-gray-900">#AJ-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex justify-between border-b border-dashed border-gray-200 pb-3">
                        <span class="text-gray-500">Nama Pemesan</span>
                        <span class="font-bold text-gray-900">{{ $booking->nama_pemesan }}</span>
                    </div>
                    <div class="flex justify-between border-b border-dashed border-gray-200 pb-3">
                        <span class="text-gray-500">Lapangan</span>
                        <span class="font-bold text-gray-900">{{ $lapangan->nama_lapangan }}</span>
                    </div>
                    <div class="flex justify-between border-b border-dashed border-gray-200 pb-3">
                        <span class="text-gray-500">Jadwal Main</span>
                        <span class="font-bold text-emerald-600">{{ date('d M Y, H:i', strtotime($booking->jadwal_main)) }}</span>
                    </div>
                    <div class="flex justify-between border-b border-dashed border-gray-200 pb-3">
                        <span class="text-gray-500">Durasi</span>
                        <span class="font-bold text-gray-900">{{ $booking->durasi_jam }} Jam</span>
                    </div>
                </div>

                <!-- Box Sisa Pembayaran -->
                <div class="mt-6 bg-gray-50 p-4 rounded-xl border border-gray-200 text-center">
                    <p class="text-xs text-gray-500 mb-1">Sisa Tagihan (Bayar di Kasir):</p>
                    <p class="text-xl font-extrabold text-red-600">Rp {{ number_format($booking->sisa_tagihan, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Footer Tiket -->
            <div class="bg-gray-50 py-4 text-center border-t border-dashed border-gray-300">
                <p class="text-xs text-gray-500">Tunjukkan struk ini kepada admin lapangan.</p>
                <button onclick="window.print()" class="mt-3 text-emerald-600 text-sm font-bold hover:underline">
                    🖨️ Cetak / Simpan PDF
                </button>
            </div>

        </div>

        <div class="text-center mt-6">
            <a href="/" class="text-gray-500 text-sm font-medium hover:text-emerald-600 transition">← Kembali ke Halaman Utama</a>
        </div>
    </main>

</body>
</html>