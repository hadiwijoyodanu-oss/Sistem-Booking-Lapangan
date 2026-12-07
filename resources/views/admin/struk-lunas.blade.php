<!DOCTYPE html>
<html lang="id">
<head>
    <title>Struk Lunas - ArenaJuara</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10 flex justify-center">
    <div class="bg-white p-8 rounded-2xl shadow w-full max-w-sm border-t-8 border-emerald-500">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold">ArenaJuara</h1>
            <p class="text-gray-500 text-sm">Struk Pembayaran Lunas</p>
        </div>

        <div class="space-y-2 text-sm mb-6">
            <div class="flex justify-between border-b pb-2"><span class="text-gray-500">ID:</span> <strong>#AJ-{{ $booking->id }}</strong></div>
            <div class="flex justify-between border-b pb-2"><span class="text-gray-500">Nama:</span> <strong>{{ $booking->nama_pemesan }}</strong></div>
            <div class="flex justify-between border-b pb-2"><span class="text-gray-500">Jadwal:</span> <strong>{{ date('d M Y, H:i', strtotime($booking->jadwal_main)) }}</strong></div>
        </div>

        <div class="bg-emerald-50 p-4 rounded-lg text-center mb-6">
            <p class="text-emerald-700 font-bold text-lg mb-1">✓ LUNAS SEPENUHNYA</p>
            <p class="text-sm text-gray-600">Total Harga: Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</p>
        </div>

        <button onclick="window.print()" class="w-full bg-gray-900 text-white py-3 rounded-lg mb-2 font-bold hover:bg-gray-800">🖨️ Cetak Struk Fisik</button>
        <a href="/admin/dashboard" class="block text-center text-blue-600 text-sm mt-3 hover:underline">Kembali ke Dashboard Admin</a>
    </div>
</body>
</html>