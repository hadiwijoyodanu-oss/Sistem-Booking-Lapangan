<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; font-family: sans-serif;">
    <thead>
        <!-- Judul Besar -->
        <tr>
            <th colspan="7" style="font-size: 16px; font-weight: bold; text-align: center; background-color: #d1fae5;">
                LAPORAN PENDAPATAN ARENAJUARA MINGGU INI - {{ strtoupper($labelCabang ?? 'SEMUA CABANG') }}
            </th>
        </tr>
        <!-- Header Kolom -->
        <tr style="background-color: #059669; color: white; font-weight: bold;">
            <th width="120">ID Booking</th>
            <th width="150">Tanggal Transaksi</th>
            <th width="200">Nama Pemesan</th>
            <th width="150">Cabang</th>
            <th width="150">Lapangan</th>
            <th width="150">Status</th>
            <th width="150">Uang Masuk (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @php $total_semua = 0; @endphp
        
        @foreach($transaksi as $t)
            @php 
                // Kalkulasi hanya uang yang riil masuk (DP atau Lunas)
                $uang_masuk = ($t->status_pembayaran == 'DP Lunas') ? $t->dp_dibayar : $t->total_harga; 
                $total_semua += $uang_masuk;
            @endphp
            <tr>
                <td align="center">#AJ-{{ $t->id }}</td>
                <td align="center">{{ $t->created_at->format('d-m-Y H:i') }}</td>
                <td>{{ $t->nama_pemesan }}</td>
                <td align="center">{{ $t->lapangan->cabang->nama_cabang ?? 'Cabang Belum Diatur' }}</td>
                <td align="center">{{ $t->lapangan->nama_lapangan }}</td>
                <td align="center">{{ $t->status_pembayaran }}</td>
                <td align="right">{{ $uang_masuk }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <!-- Baris Total di paling bawah -->
        <tr style="background-color: #f3f4f6; font-weight: bold;">
            <td colspan="6" align="right">TOTAL PENDAPATAN MINGGU INI ({{ $labelCabang ?? 'Semua Cabang' }}): </td>
            <td align="right" style="color: #059669;">{{ $total_semua }}</td>
        </tr>
    </tfoot>
</table>