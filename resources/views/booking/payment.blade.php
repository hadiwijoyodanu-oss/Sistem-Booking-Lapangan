<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran DP - ArenaJuara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-slate-50 text-gray-800 py-10">

    <main class="max-w-xl mx-auto px-6">
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 text-center">
            
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Selesaikan Pembayaran</h2>
            <p class="text-gray-500 text-sm mb-6">Scan QRIS di bawah ini untuk membayar DP 50% dan mengamankan jadwal Anda.</p>

            <!-- Detail Tagihan -->
            <div class="bg-gray-50 rounded-2xl p-5 mb-6 text-left border border-gray-100">
                <div class="flex justify-between mb-2">
                    <span class="text-gray-500 text-sm">Nama</span>
                    <span class="font-semibold">{{ $booking->nama_pemesan }}</span>
                </div>
                <div class="flex justify-between mb-2">
                    <span class="text-gray-500 text-sm">Lapangan</span>
                    <span class="font-semibold">{{ $lapangan->nama_lapangan }} ({{ $booking->durasi_jam }} Jam)</span>
                </div>
                <div class="flex justify-between mb-2">
                    <span class="text-gray-500 text-sm">Jadwal</span>
                    <span class="font-semibold">{{ date('d M Y - H:i', strtotime($booking->jadwal_main)) }}</span>
                </div>
                <hr class="my-3 border-gray-200">
                <div class="flex justify-between items-center text-lg">
                    <span class="font-bold text-gray-700">Total DP (50%)</span>
                    <span class="font-extrabold text-emerald-600">Rp {{ number_format($booking->dp_dibayar, 0, ',', '.') }}</span>
                </div>
                <div class="text-right text-xs text-red-500 mt-1">Sisa tagihan Rp {{ number_format($booking->sisa_tagihan, 0, ',', '.') }} dibayar di lokasi.</div>
            </div>

            <!-- Dummy QRIS -->
            <div class="border-2 border-dashed border-gray-300 rounded-2xl p-6 mb-6 flex flex-col items-center justify-center">
                <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg" alt="QRIS" class="w-48 h-48 mb-3 opacity-80">
                <p class="font-bold text-gray-700">QRIS ArenaJuara</p>
                <p class="text-xs text-gray-500">Gunakan GoPay, OVO, Dana, atau Mobile Banking</p>
            </div>

            <!-- Tombol Lanjut (Diubah menjadi Form) -->
            <form action="/booking/payment/{{ $booking->id }}/confirm" method="POST">
                @csrf
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-4 rounded-xl transition shadow-lg">
                    Konfirmasi & Cetak Struk
                </button>
            </form>

        </div>
    </main>

</body>
</html>