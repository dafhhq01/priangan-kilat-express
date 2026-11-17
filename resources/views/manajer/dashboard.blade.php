<x-layout title="Dashboard Manajer">
    <section class="max-w-6xl mx-auto py-10 px-4 space-y-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">Dashboard Manajer</h1>
                <p class="text-sm text-slate-500">Ringkasan kinerja Priangan Kilat Express &amp; pengaturan tarif zona.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('manajer.laporan.index') }}" class="bg-black text-white text-sm font-semibold px-5 py-2.5 rounded-3xl">
                    Buka Laporan Lengkap
                </a>
                <a href="{{ route('manajer.tarif.index') }}" class="border border-black text-sm font-semibold px-4 py-2.5 rounded-3xl">
                    Atur Tarif Zona
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="border border-black rounded-2xl bg-white p-4">
                <p class="text-xs uppercase text-slate-500 font-semibold">Paket Masuk (Bulan Ini)</p>
                <p class="text-3xl font-bold mt-1">{{ $totalPaketBulanIni }}</p>
                <a href="{{ route('manajer.laporan.index') }}" class="text-xs underline mt-2 inline-block">Lihat Rincian &rarr;</a>
            </div>

            <div class="border border-black rounded-2xl bg-white p-4">
                <p class="text-xs uppercase text-slate-500 font-semibold">Pendapatan (Bulan Ini)</p>
                <p class="text-2xl font-bold mt-1">Rp{{ number_format($pendapatanBulanIni, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-2">Ongkir + Biaya COD</p>
            </div>

            <div class="border border-black rounded-2xl bg-white p-4">
                <p class="text-xs uppercase text-slate-500 font-semibold">COD Belum Disetor Kurir</p>
                <p class="text-2xl font-bold text-red-600 mt-1">Rp{{ number_format($codBelumDisetor, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-2">Akumulasi sampai hari ini</p>
            </div>

            <div class="border border-black rounded-2xl bg-white p-4">
                <p class="text-xs uppercase text-slate-500 font-semibold">COD Sudah Disetor</p>
                <p class="text-2xl font-bold text-green-600 mt-1">Rp{{ number_format($codSudahDisetor, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-2">Akumulasi sampai hari ini</p>
            </div>
        </div>

        <div class="border border-black rounded-2xl bg-white overflow-x-auto">
            <div class="p-4 border-b border-black flex items-center justify-between">
                <h2 class="font-bold text-base">Tarif Per Kilogram Aktif</h2>
                <a href="{{ route('manajer.tarif.index') }}" class="text-xs underline font-semibold">Ubah Tarif &rarr;</a>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="border-b border-black text-xs uppercase">
                    <tr>
                        <th class="p-3">Zona</th>
                        <th class="p-3">Wilayah Cakupan</th>
                        <th class="p-3 text-right">Tarif Reguler / kg</th>
                        <th class="p-3 text-right">Tarif Express / kg (+50%)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($tarifs as $t)
                        @php
                            $wilayah = $t->keterangan ?? $t->nama_zona ?? match ((int) $t->zona) {
                                1 => 'Bandung Raya',
                                2 => 'Jawa Barat Lainnya',
                                3 => 'Luar Jawa Barat',
                                default => 'Zona ' . $t->zona,
                            };
                        @endphp
                        <tr>
                            <td class="p-3 font-bold">Zona {{ $t->zona }}</td>
                            <td class="p-3">{{ $wilayah }}</td>
                            <td class="p-3 text-right font-semibold">Rp{{ number_format($t->harga_per_kg, 0, ',', '.') }}</td>
                            <td class="p-3 text-right text-slate-600">Rp{{ number_format((int) round($t->harga_per_kg * 1.5), 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layout>