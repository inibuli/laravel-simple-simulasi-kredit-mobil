<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #b8860b; margin-bottom: 20px; }
        .header h1 { color: #b8860b; text-transform: uppercase; margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f9f9f9; color: #b8860b; font-size: 9px; }
        .summary { margin-bottom: 20px; line-height: 1.6; }
    </style>
</head>
<body>
    <div class="header"><h1>Jadwal Angsuran Kredit Mobil</h1></div>
    <div class="summary">
        <p><strong>Nomor Kontrak:</strong> {{ $kontrak_no }} | <strong>Nama Client:</strong> {{ $client_name }}</p>
        <p><strong>Pokok Utang:</strong> Rp {{ number_format($pokok_utang, 2, ',', '.') }} | <strong>Bunga:</strong> {{ $bunga_persen }}%</p>
        <p><strong>Angsuran Per Bulan:</strong> Rp {{ number_format($angsuran_per_bulan, 2, ',', '.') }}</p>
    </div>
    <table>
        <thead><tr><th>KONTRAK_NO</th><th>KE</th><th>NOMINAL ANGSURAN</th><th>JATUH TEMPO</th></tr></thead>
        <tbody>
            @foreach($jadwal as $j)
            <tr><td>{{ $j['kontrak_no'] }}</td><td style="text-align:center">{{ $j['angsuran_ke'] }}</td><td>Rp {{ number_format($j['nominal'], 2, ',', '.') }}</td><td>{{ $j['tanggal'] }}</td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>