<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pelunasan - ArenaJuara</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10 flex justify-center">
    <div class="bg-white p-8 rounded-2xl shadow text-center w-full max-w-sm">
        <h2 class="text-xl font-bold mb-2">Pelunasan Tagihan</h2>
        <p class="text-gray-500 mb-4">{{ $booking->nama_pemesan }} - {{ $booking->lapangan->nama_lapangan }}</p>
        
        <div class="bg-blue-50 text-blue-800 p-4 rounded-lg mb-6">
            <p class="text-sm">Sisa tagihan yang harus dibayar:</p>
            <p class="text-3xl font-extrabold">Rp {{ number_format($booking->sisa_tagihan, 0, ',', '.') }}</p>
        </div>

        <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 mb-6">
            <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg" alt="QRIS" class="w-full opacity-80 mb-2">
            <p class="font-bold text-sm">QRIS Pelunasan ArenaJuara</p>
        </div>

        <form action="/admin/proses-lunas/{{ $booking->id }}" method="POST">
            @csrf
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg">Konfirmasi Lunas & Cetak Struk</button>
        </form>
        <a href="/admin/dashboard" class="block mt-4 text-gray-500 text-sm">Kembali ke Dashboard</a>
    </div>
</body>
</html>