<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cabang;
use App\Models\Lapangan;
use App\Models\Booking;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $cabangs = Cabang::orderBy('nama_cabang')->get();
        $lapangans = Lapangan::with('cabang')->get();
        $selected_lapangan = $request->query('lapangan');

        $selected_cabang = null;
        if ($selected_lapangan) {
            $found = $lapangans->firstWhere('id', (int) $selected_lapangan);
            if ($found) {
                $selected_cabang = $found->cabang_id;
            }
        }

        return view('booking.create', compact('cabangs', 'lapangans', 'selected_lapangan', 'selected_cabang'));
    }

    public function store(Request $request)
    {
        $lapangan = Lapangan::findOrFail($request->lapangan_id);

        $total_harga = $lapangan->harga_per_jam * $request->durasi_jam;
        $dp_dibayar = $total_harga / 2; 
        $sisa_tagihan = $total_harga - $dp_dibayar;

        $booking = Booking::create([
            'lapangan_id' => $request->lapangan_id,
            'nama_pemesan' => $request->nama_pemesan,
            'no_wa' => $request->no_wa,
            'alamat' => $request->alamat,
            'jadwal_main' => $request->jadwal_main,
            'durasi_jam' => $request->durasi_jam,
            'total_harga' => $total_harga,
            'dp_dibayar' => $dp_dibayar,
            'sisa_tagihan' => $sisa_tagihan,
            'status_pembayaran' => 'Belum Bayar'
        ]);

        return redirect('/booking/payment/' . $booking->id);
    }

    public function payment($id)
    {
        $booking = Booking::findOrFail($id);
        $lapangan = Lapangan::findOrFail($booking->lapangan_id);
        
        return view('booking.payment', compact('booking', 'lapangan'));
    }

    // (BARU) Fungsi untuk mengubah status bayar
    public function confirmPayment($id)
    {
        $booking = Booking::findOrFail($id);
        
        // Ubah status di database
        $booking->update([
            'status_pembayaran' => 'DP Lunas'
        ]);

        // Arahkan ke halaman struk
        return redirect('/booking/receipt/' . $booking->id);
    }

    // (BARU) Fungsi untuk menampilkan struk
    public function receipt($id)
    {
        $booking = Booking::findOrFail($id);
        $lapangan = Lapangan::findOrFail($booking->lapangan_id);
        
        return view('booking.receipt', compact('booking', 'lapangan'));
    }
}