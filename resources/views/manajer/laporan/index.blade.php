<x-layout title="Laporan Manajer">
    <section class="max-w-6xl mx-auto py-10 px-4 space-y-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">Laporan Operasional &amp; Keuangan</h1>
                <p class="text-sm text-slate-500">Periode tanggal masuk loket: <strong>{{ \Carbon\Carbon::parse($dari)->format('d M Y') }}</strong> s.d. <strong>{{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}</strong></p>
            </div>

            <form method="GET" class="flex flex-wrap items-end gap-3 border border-black rounded-2xl bg-white p-3 text-sm">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500">Dari Tanggal</label>
                    <input type="date" name="dari" value="{{ $dari }}" class="border border-black rounded-xl px-3 py-1.5 text-sm">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500">Sampai Tanggal</label>
                    <input type="date" name="sampai" value="{{ $sampai }}" class="border border-black rounded-xl px-3 py-1.5 text-sm">
                </div>
                <button type="submit" class="bg-black text-white font-semibold px-4 py-2 rounded-xl cursor-pointer">
                    Tampilkan
                </button>
            </form>
        </div>

        {{-- Laporan Pengiriman per Status --}}
        <div class="border border-black rounded-2xl bg-white p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold">1. Laporan Pengiriman per Status</h2>
                    <p class="text-xs text-slate-500">Jumlah paket yang masuk loket pada periode terpilih, dikelompokkan berdasarkan status saat ini.</p>
                </div>
                <span class="text-sm font-bold border border-black px-3 py-1 rounded-full">Total: {{ $totalPaketPeriode }} paket</span>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-6 gap-3">
                @foreach ($laporanStatus as $status => $jumlah)
                    <div class="border border-black rounded-xl p-3">
                        <p class="text-xs text-slate-500 font-semibold">{{ $status }}</p>
                        <p class="text-2xl font-bold mt-1">{{ $jumlah }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Pendapatan per Zona --}}
        <div class="border border-black rounded-2xl bg-white overflow-x-auto">
            <div class="p-6 border-b border-black">
                <h2 class="text-lg font-bold">2. Laporan Pendapatan per Zona</h2>
                <p class="text-xs text-slate-500">Akumulasi ongkos kirim dan biaya layanan COD (2%, min. Rp2.000) dari seluruh paket masuk pada periode terpilih, apa pun status akhirnya.</p>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="border-b border-black text-xs uppercase">
                    <tr>
                        <th class="p-4">Zona Tujuan</th>
                        <th class="p-4 text-center">Jumlah Paket</th>
                        <th class="p-4 text-right">Total Ongkos Kirim</th>
                        <th class="p-4 text-right">Total Biaya COD</th>
                        <th class="p-4 text-right">Total Asuransi</th>
                        <th class="p-4 text-right">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($laporanZona as $z)
                        <tr>
                            <td class="p-4 font-bold">{{ $z['label'] }}</td>
                            <td class="p-4 text-center">{{ $z['total_paket'] }}</td>
                            <td class="p-4 text-right">Rp{{ number_format($z['total_ongkir'], 0, ',', '.') }}</td>
                            <td class="p-4 text-right">Rp{{ number_format($z['total_biaya_cod'], 0, ',', '.') }}</td>
                            <td class="p-4 text-right">Rp{{ number_format($z['total_asuransi'], 0, ',', '.') }}</td>
                            <td class="p-4 text-right font-bold">Rp{{ number_format($z['total_pendapatan'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="border-t-2 border-black font-bold bg-slate-50">
                    <tr>
                        <td class="p-4">TOTAL KESELURUHAN</td>
                        <td class="p-4 text-center">{{ $grandPaketZona }}</td>
                        <td class="p-4 text-right">Rp{{ number_format($grandOngkir, 0, ',', '.') }}</td>
                        <td class="p-4 text-right">Rp{{ number_format($grandBiayaCod, 0, ',', '.') }}</td>
                        <td class="p-4 text-right">Rp{{ number_format($grandAsuransi, 0, ',', '.') }}</td>
                        <td class="p-4 text-right">Rp{{ number_format($grandPendapatan, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Rekap COD per Kurir (Tidak dibatasi periode laporan) --}}
        <div class="border border-black rounded-2xl bg-white overflow-x-auto">
            <div class="p-6 border-b border-black">
                <h2 class="text-lg font-bold">3. Rekap Setoran COD per Kurir (Sampai Hari Ini)</h2>
                <p class="text-xs text-slate-500">Total nilai COD dari semua paket berstatus <strong>Terkirim</strong> akumulatif sampai hari ini (tidak dibatasi filter periode tanggal).</p>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="border-b border-black text-xs uppercase">
                    <tr>
                        <th class="p-4">Kode</th>
                        <th class="p-4">Nama Kurir</th>
                        <th class="p-4 text-center">Status Kurir</th>
                        <th class="p-4 text-right">COD Belum Disetor</th>
                        <th class="p-4 text-right">COD Sudah Disetor</th>
                        <th class="p-4 text-right">Total Nilai COD</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($rekapCodKurir as $k)
                        @php
                            $belum = (int) ($k->cod_belum_setor ?? 0);
                            $sudah = (int) ($k->cod_sudah_setor ?? 0);
                        @endphp
                        <tr>
                            <td class="p-4 font-bold">{{ $k->kode }}</td>
                            <td class="p-4">{{ $k->nama }}</td>
                            <td class="p-4 text-center">
                                @if ($k->aktif)
                                    <span class="border border-green-500 text-green-500 px-2 py-0.5 rounded-full text-xs font-semibold">Aktif</span>
                                @else
                                    <span class="border border-red-500 text-red-500 px-2 py-0.5 rounded-full text-xs font-semibold">Nonaktif</span>
                                @endif
                            </td>
                            <td class="p-4 text-right font-bold {{ $belum > 0 ? 'text-red-600' : 'text-slate-500' }}">
                                Rp{{ number_format($belum, 0, ',', '.') }}
                                <span class="block text-[11px] font-normal text-slate-500">({{ $k->paket_cod_belum_count }} paket)</span>
                            </td>
                            <td class="p-4 text-right text-green-700 font-semibold">
                                Rp{{ number_format($sudah, 0, ',', '.') }}
                                <span class="block text-[11px] font-normal text-slate-500">({{ $k->paket_cod_sudah_count }} paket)</span>
                            </td>
                            <td class="p-4 text-right font-bold">Rp{{ number_format($belum + $sudah, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="border-t-2 border-black font-bold bg-slate-50">
                    <tr>
                        <td colspan="3" class="p-4">TOTAL COD SELURUH KURIR</td>
                        <td class="p-4 text-right text-red-600">Rp{{ number_format($totalCodBelum, 0, ',', '.') }}</td>
                        <td class="p-4 text-right text-green-700">Rp{{ number_format($totalCodSudah, 0, ',', '.') }}</td>
                        <td class="p-4 text-right">Rp{{ number_format($totalCodBelum + $totalCodSudah, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>


        {{-- Laporan peforma kurir --}}
        <div class="border border-black rounded-2xl bg-white overflow-x-auto">
            <div class="p-6 border-b border-black">
                <h2 class="text-lg font-bold">4. Laporan Performa Kurir (Periode Terpilih)</h2>
                <p class="text-xs text-slate-500">Persentase keberhasilan pengantaran (Terkirim vs Gagal Kirim) dari paket masuk pada periode terpilih.</p>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="border-b border-black text-xs uppercase">
                    <tr>
                        <th class="p-4">Kode</th>
                        <th class="p-4">Nama Kurir</th>
                        <th class="p-4 text-center">Sedang Dikirim</th>
                        <th class="p-4 text-center">Terkirim</th>
                        <th class="p-4 text-center">Gagal Kirim</th>
                        <th class="p-4 text-right">% Terkirim</th>
                        <th class="p-4 text-right">% Gagal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($performaKurir as $k)
                        <tr>
                            <td class="p-4 font-bold">{{ $k->kode }}</td>
                            <td class="p-4">{{ $k->nama }}</td>
                            <td class="p-4 text-center">{{ $k->jml_dikirim }}</td>
                            <td class="p-4 text-center text-green-700 font-semibold">{{ $k->jml_terkirim }}</td>
                            <td class="p-4 text-center text-red-600 font-semibold">{{ $k->jml_gagal }}</td>
                            <td class="p-4 text-right font-bold text-green-700">{{ $k->persen_terkirim }}%</td>
                            <td class="p-4 text-right font-bold {{ $k->persen_gagal > 0 ? 'text-red-600' : 'text-slate-500' }}">{{ $k->persen_gagal }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </section>
</x-layout>