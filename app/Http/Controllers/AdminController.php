<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Booking;
use App\Models\Cabang;
use App\Models\Lapangan;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $hari_ini = date('Y-m-d');
        $cabangs = Cabang::orderBy('nama_cabang')->get();
        $cabangId = $request->query('cabang_id');

        $jadwalQuery = Booking::with('lapangan.cabang')
            ->whereDate('jadwal_main', $hari_ini)
            ->orderBy('jadwal_main', 'asc');

        $transaksiQuery = Booking::with('lapangan.cabang')
            ->orderBy('created_at', 'desc');

        $awalMinggu = Carbon::now()->startOfWeek();
        $akhirMinggu = Carbon::now()->endOfWeek();

        $pendapatanQuery = Booking::with('lapangan.cabang')
            ->whereBetween('created_at', [$awalMinggu, $akhirMinggu])
            ->whereIn('status_pembayaran', ['DP Lunas', 'Lunas Sepenuhnya']);

        if (!empty($cabangId)) {
            $jadwalQuery->whereHas('lapangan', function ($q) use ($cabangId) {
                $q->where('cabang_id', $cabangId);
            });

            $transaksiQuery->whereHas('lapangan', function ($q) use ($cabangId) {
                $q->where('cabang_id', $cabangId);
            });

            $pendapatanQuery->whereHas('lapangan', function ($q) use ($cabangId) {
                $q->where('cabang_id', $cabangId);
            });
        }

        $jadwal_hari_ini = $jadwalQuery->get();
        $semua_booking = $transaksiQuery->get();
        $transaksi_minggu_ini = $pendapatanQuery->get();

        $pendapatan_minggu_ini = 0;
        foreach ($transaksi_minggu_ini as $t) {
            if ($t->status_pembayaran == 'DP Lunas') {
                $pendapatan_minggu_ini += $t->dp_dibayar;
            } else if ($t->status_pembayaran == 'Lunas Sepenuhnya') {
                $pendapatan_minggu_ini += $t->total_harga;
            }
        }

        return view('admin.dashboard', compact(
            'jadwal_hari_ini',
            'semua_booking',
            'pendapatan_minggu_ini',
            'cabangs',
            'cabangId'
        ));
    }

    public function downloadLaporan(Request $request)
    {
        $awalMinggu = Carbon::now()->startOfWeek();
        $akhirMinggu = Carbon::now()->endOfWeek();
        $cabangId = $request->query('cabang_id');

        $query = Booking::with('lapangan.cabang')
            ->whereBetween('created_at', [$awalMinggu, $akhirMinggu])
            ->whereIn('status_pembayaran', ['DP Lunas', 'Lunas Sepenuhnya']);

        $labelCabang = 'Semua Cabang';
        $namaFileSlug = 'Semua_Cabang';

        if (!empty($cabangId)) {
            $cabang = Cabang::find($cabangId);
            if ($cabang) {
                $labelCabang = $cabang->nama_cabang;
                $namaFileSlug = preg_replace('/[^A-Za-z0-9_\-]/', '_', $cabang->nama_cabang);
            }

            $query->whereHas('lapangan', function ($q) use ($cabangId) {
                $q->where('cabang_id', $cabangId);
            });
        }

        $transaksi = $query->get();
        $filename = 'Laporan_Pendapatan_ArenaJuara_' . $namaFileSlug . '.xls';

        return response(view('admin.laporan-excel', compact('transaksi', 'labelCabang')))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function lunasi($id)
    {
        $booking = Booking::with('lapangan')->findOrFail($id);
        return view('admin.lunasi', compact('booking'));
    }

    public function prosesLunas($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update([
            'status_pembayaran' => 'Lunas Sepenuhnya'
        ]);
        return redirect('/admin/struk-lunas/' . $booking->id);
    }

    public function strukLunas($id)
    {
        $booking = Booking::with('lapangan')->findOrFail($id);
        return view('admin.struk-lunas', compact('booking'));
    }

    // --- FITUR KELOLA CABANG ---

    public function kelolaCabang()
    {
        $cabangs = Cabang::withCount('lapangans')->orderBy('nama_cabang')->get();
        return view('admin.kelola-cabang', compact('cabangs'));
    }

    public function storeCabang(Request $request)
    {
        $request->validate([
            'nama_cabang' => 'required|string|max:255',
            'alamat'      => 'nullable|string|max:500',
        ]);

        Cabang::create([
            'nama_cabang' => $request->nama_cabang,
            'alamat'      => $request->alamat,
        ]);

        return redirect('/admin/cabang')->with('success', 'Cabang berhasil ditambahkan.');
    }

    public function updateCabang(Request $request, $id)
    {
        $request->validate([
            'nama_cabang' => 'required|string|max:255',
            'alamat'      => 'nullable|string|max:500',
        ]);

        $cabang = Cabang::findOrFail($id);
        $cabang->update([
            'nama_cabang' => $request->nama_cabang,
            'alamat'      => $request->alamat,
        ]);

        return redirect('/admin/cabang')->with('success', 'Data cabang berhasil diperbarui.');
    }

    public function destroyCabang($id)
    {
        $cabang = Cabang::findOrFail($id);
        $cabang->delete();

        return redirect('/admin/cabang')->with('success', 'Cabang berhasil dihapus.');
    }

    // --- FITUR KELOLA LAPANGAN ---

    public function kelolaLapangan(Request $request)
    {
        $cabangs = Cabang::orderBy('nama_cabang')->get();

        $query = Lapangan::with('cabang');
        if ($request->filled('cabang_id')) {
            $query->where('cabang_id', $request->cabang_id);
        }

        $lapangans = $query->get();

        return view('admin.kelola-lapangan', compact('lapangans', 'cabangs'));
    }

    public function createLapangan()
    {
        $cabangs = Cabang::orderBy('nama_cabang')->get();
        return view('admin.tambah-lapangan', compact('cabangs'));
    }

    public function storeLapangan(Request $request)
    {
        $request->validate([
            'cabang_id'     => 'required|exists:cabangs,id',
            'nama_lapangan' => 'required|string|max:255',
            'harga_per_jam' => 'required|numeric|min:0',
            'status'        => 'required|string',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $lapangan = new Lapangan();
        $lapangan->cabang_id = $request->cabang_id;
        $lapangan->nama_lapangan = $request->nama_lapangan;
        $lapangan->harga_per_jam = $request->harga_per_jam;
        $lapangan->status = $request->status;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('lapangan', $filename, 'public');
            $lapangan->foto = $filename;
        }

        $lapangan->save();

        return redirect('/admin/lapangan')->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function editLapangan($id)
    {
        $lapangan = Lapangan::findOrFail($id);
        $cabangs = Cabang::orderBy('nama_cabang')->get();
        return view('admin.edit-lapangan', compact('lapangan', 'cabangs'));
    }

    public function updateLapangan(Request $request, $id)
    {
        $lapangan = Lapangan::findOrFail($id);

        // Update data teks & cabang
        $lapangan->cabang_id = $request->cabang_id;
        $lapangan->nama_lapangan = $request->nama_lapangan;
        $lapangan->harga_per_jam = $request->harga_per_jam;
        $lapangan->status = $request->status;

        // Proses jika admin mengupload foto baru
        if ($request->hasFile('foto')) {
            if ($lapangan->foto && Storage::disk('public')->exists('lapangan/' . $lapangan->foto)) {
                Storage::disk('public')->delete('lapangan/' . $lapangan->foto);
            }

            $file = $request->file('foto');
            // Membuat nama file unik (waktu saat ini + nama asli)
            $filename = time() . '_' . $file->getClientOriginalName();
            // Menyimpan file ke folder public/storage/lapangan
            $file->storeAs('lapangan', $filename, 'public');
            // Menyimpan nama file ke database
            $lapangan->foto = $filename;
        }

        $lapangan->save();
        return redirect('/admin/lapangan');
    }

    public function destroyLapangan($id)
    {
        $lapangan = Lapangan::findOrFail($id);

        if ($lapangan->foto && Storage::disk('public')->exists('lapangan/' . $lapangan->foto)) {
            Storage::disk('public')->delete('lapangan/' . $lapangan->foto);
        }

        $lapangan->delete();

        return redirect('/admin/lapangan')->with('success', 'Lapangan berhasil dihapus.');
    }
}