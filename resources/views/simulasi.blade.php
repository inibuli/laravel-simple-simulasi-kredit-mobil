<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulasi Kredit Mobil - Gold Premium</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-900 text-slate-100 p-6 font-sans">
    <div class="max-w-4xl mx-auto space-y-8">
        <h1 class="text-amber-500 text-4xl font-black text-center uppercase tracking-widest drop-shadow-lg">Simulasi Kredit Mobil</h1>

        <div class="bg-slate-800 rounded-2xl shadow-2xl p-8 border border-amber-600/40">
            <h2 class="text-amber-400 text-xl font-bold mb-8 border-l-4 border-amber-500 pl-3">Input Data Kredit</h2>
            <form action="{{ route('kredit.hitung') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @csrf
                <div class="space-y-2">
                    <label class="text-amber-500 font-bold text-xs uppercase">No Kontrak</label>
                    <input type="text" name="kontrak_no" value="{{ $data->kontrak_no ?? 'AGR00001' }}" class="w-full bg-slate-700 border-b-2 border-amber-600/50 p-3 outline-none focus:border-amber-400 text-white">
                </div>
                <div class="space-y-2">
                    <label class="text-amber-500 font-bold text-xs uppercase">Nama Client</label>
                    <input type="text" name="client_name" value="{{ $data->client_name ?? 'Sugus' }}" required class="w-full bg-slate-700 border-b-2 border-amber-600/50 p-3 outline-none focus:border-amber-400 text-white">
                </div>
                <div class="space-y-2">
                    <label class="text-amber-500 font-bold text-xs uppercase">Harga Mobil (OTR)</label>
                    <input type="number" name="harga_otr" value="{{ $data->harga_otr ?? '' }}" required class="w-full bg-slate-700 border-b-2 border-amber-600/50 p-3 outline-none focus:border-amber-400 text-white">
                </div>
                <div class="space-y-2">
                    <label class="text-amber-500 font-bold text-xs uppercase">Down Payment (%)</label>
                    <input type="number" name="dp" value="{{ $data->dp ?? '20' }}" required class="w-full bg-slate-700 border-b-2 border-amber-600/50 p-3 outline-none focus:border-amber-400 text-white">
                </div>
                <div class="space-y-2">
                    <label class="text-amber-500 font-bold text-xs uppercase">Tenor (Bulan)</label>
                    <input type="number" name="tenor" value="{{ $data->tenor ?? '' }}" required class="w-full bg-slate-700 border-b-2 border-amber-600/50 p-3 outline-none focus:border-amber-400 text-white">
                </div>
                <div class="space-y-2">
                    <label class="text-amber-500 font-bold text-xs uppercase">Tanggal Mulai</label>
                    <input type="date" name="tgl_mulai" value="{{ $data->tgl_mulai ?? '' }}" required class="w-full bg-slate-700 border-b-2 border-amber-600/50 p-3 outline-none focus:border-amber-400 text-white">
                </div>
                <button type="submit" class="md:col-span-2 bg-gradient-to-r from-amber-600 to-amber-400 text-slate-900 font-black py-4 rounded-xl shadow-lg hover:scale-[1.01] transition-transform uppercase">Hitung Angsuran</button>
            </form>
        </div>

        @if(isset($hasil))
        <div class="bg-slate-800 rounded-2xl p-8 border border-amber-600/40 shadow-2xl">
            <h2 class="text-amber-400 text-xl font-bold mb-6 border-l-4 border-amber-500 pl-3">Hasil Perhitungan</h2>
            <div class="grid grid-cols-1 gap-1">
                <div class="flex justify-between py-3 border-b border-slate-700/50"><span class="text-slate-400 text-xs font-bold uppercase">No Kontrak</span><span class="text-amber-200 font-semibold">{{ $data->kontrak_no }}</span></div>
                <div class="flex justify-between py-3 border-b border-slate-700/50"><span class="text-slate-400 text-xs font-bold uppercase">Client Name</span><span class="text-amber-200 font-semibold">{{ $data->client_name }}</span></div>
                <div class="flex justify-between py-3 border-b border-slate-700/50"><span class="text-slate-400 text-xs font-bold uppercase">Harga Mobil (OTR)</span><span class="text-amber-200 font-semibold">Rp {{ number_format($otr, 2, ',', '.') }}</span></div>
                <div class="flex justify-between py-3 border-b border-slate-700/50"><span class="text-slate-400 text-xs font-bold uppercase">Pokok Utang</span><span class="text-amber-200 font-semibold">Rp {{ number_format($pokok_utang, 2, ',', '.') }}</span></div>
                <div class="flex justify-between py-3 border-b border-slate-700/50"><span class="text-slate-400 text-xs font-bold uppercase">Bunga (%)</span><span class="text-amber-500 font-bold">{{ $bunga_persen }}%</span></div>
                <div class="flex justify-between py-3 border-b border-slate-700/50"><span class="text-slate-400 text-xs font-bold uppercase">Total Bunga</span><span class="text-amber-200 font-semibold">Rp {{ number_format($total_bunga, 2, ',', '.') }}</span></div>
                <div class="flex justify-between items-center bg-amber-500/10 p-6 rounded-xl border border-amber-500/30 mt-6"><span class="text-amber-500 font-black uppercase text-sm">Angsuran / Bulan</span><span class="text-amber-400 font-black text-3xl">Rp {{ number_format($angsuran_per_bulan, 2, ',', '.') }}</span></div>
            </div>
        </div>

        <div class="bg-slate-800 rounded-2xl p-8 border border-amber-600/40">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-amber-400 text-xl font-bold">Jadwal Angsuran</h2>
                <a href="{{ route('kredit.pdf', request()->all()) }}" class="bg-amber-500 text-slate-900 px-6 py-2 rounded-lg font-black text-xs uppercase transition-transform active:scale-95">Export PDF</a>
            </div>
            <div class="overflow-hidden rounded-xl border border-slate-700">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-700 text-amber-500 font-black uppercase text-[10px]">
                        <tr><th class="p-4">KONTRAK_NO</th><th class="p-4 text-center">KE</th><th class="p-4">NOMINAL</th><th class="p-4">TANGGAL</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        @foreach($jadwal as $j)
                        <tr class="hover:bg-slate-700/50">
                            <td class="p-4 text-slate-300">{{ $j['kontrak_no'] }}</td>
                            <td class="p-4 text-center font-bold text-amber-500">{{ $j['angsuran_ke'] }}</td>
                            <td class="p-4 font-bold">Rp {{ number_format($j['nominal'], 2, ',', '.') }}</td>
                            <td class="p-4 text-slate-400">{{ $j['tanggal'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-8 text-amber-500 font-bold">{{ $jadwal->appends(request()->all())->links() }}</div>
        </div>
        @endif
    </div>
</body>
</html>