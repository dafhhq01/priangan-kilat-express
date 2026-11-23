<x-layout title="Dashboard Admin">
    <section class="max-w-6xl mx-auto py-10 px-4 space-y-8">
        {{-- Header & Pintasan Cepat --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">Dashboard Loket Admin</h1>
                <p class="text-sm text-slate-500">Ringkasan operasional harian Priangan Kilat Express.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('paket.create') }}" class="bg-black text-white text-sm font-semibold px-5 py-2.5 rounded-3xl">
                    + Input Paket Baru
                </a>
                <a href="{{ route('paket.penugasan') }}" class="border border-black text-sm font-semibold px-4 py-2.5 rounded-3xl">
                    Penugasan Kurir
                </a>
                <a href="{{ route('paket.setoran-cod') }}" class="border border-black text-sm font-semibold px-4 py-2.5 rounded-3xl">
                    Setoran COD
                </a>
            </div>
        </div>

        {{-- Kartu Status Operasional --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="border border-black rounded-2xl bg-white p-4">
                <p class="text-xs uppercase text-slate-500 font-semibold">Diterima (Loket)</p>
                <p class="text-3xl font-bold mt-1">{{ $ringkasan['diterima'] }}</p>
                <a href="{{ route('paket.index', ['status' => 'Diterima']) }}" class="text-xs underline mt-2 inline-block">Proses ke Transit &rarr;</a>
            </div>

            <div class="border border-black rounded-2xl bg-white p-4">
                <p class="text-xs uppercase text-slate-500 font-semibold">Siap Ditugaskan (Transit)</p>
                <p class="text-3xl font-bold mt-1">{{ $ringkasan['transit'] }}</p>
                @if ($ringkasan['transit_tertahan'] > 0)
                    <a href="{{ route('paket.index', ['filter' => 'tertahan']) }}" class="block text-xs font-bold text-red-600 underline mt-1">
                        {{ $ringkasan['transit_tertahan'] }} tertahan &gt; 3 hari &rarr;
                    </a>
                @endif
                <a href="{{ route('paket.penugasan') }}" class="text-xs underline mt-2 inline-block">Tugaskan Kurir &rarr;</a>
            </div>

            <div class="border border-black rounded-2xl bg-white p-4">
                <p class="text-xs uppercase text-slate-500 font-semibold">Sedang Dikirim</p>
                <p class="text-3xl font-bold mt-1">{{ $ringkasan['dikirim'] }}</p>
                <p class="text-xs text-slate-500 mt-2">{{ $ringkasan['kurir_aktif'] }} kurir aktif</p>
            </div>

            <div class="border border-black rounded-2xl bg-white p-4">
                <p class="text-xs uppercase text-slate-500 font-semibold">Gagal Kirim</p>
                <p class="text-3xl font-bold mt-1">{{ $ringkasan['gagal_kirim'] }}</p>
                <a href="{{ route('paket.index', ['status' => 'Gagal Kirim']) }}" class="text-xs underline mt-2 inline-block">Kirim Ulang / Retur &rarr;</a>
            </div>
        </div>

        {{-- Kartu Perhatian Khusus & COD --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="border border-black rounded-2xl bg-white p-5">
                <p class="text-xs uppercase text-slate-500 font-semibold">COD Belum Disetor</p>
                <p class="text-2xl font-bold mt-1">Rp{{ number_format($ringkasan['cod_belum_setor_nominal'], 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $ringkasan['cod_belum_setor_paket'] }} paket Terkirim menunggu setoran</p>
                <a href="{{ route('paket.setoran-cod') }}" class="text-xs underline font-semibold mt-3 inline-block">Catat Setoran &rarr;</a>
            </div>

            <div class="border border-black rounded-2xl bg-white p-5">
                <p class="text-xs uppercase text-slate-500 font-semibold">Perlu Verifikasi Berat</p>
                <p class="text-2xl font-bold mt-1">{{ $ringkasan['perlu_verifikasi'] }} paket</p>
                <p class="text-xs text-slate-500 mt-1">Data awal tanpa berat aktual</p>
                <a href="{{ route('paket.index') }}" class="text-xs underline font-semibold mt-3 inline-block">Lihat Daftar Paket &rarr;</a>
            </div>

            <div class="border border-black rounded-2xl bg-white p-5">
                <p class="text-xs uppercase text-slate-500 font-semibold">Data Master</p>
                <p class="text-2xl font-bold mt-1">{{ $ringkasan['total_pelanggan'] }} pelanggan</p>
                <p class="text-xs text-slate-500 mt-1">{{ $ringkasan['kurir_aktif'] }} kurir siap bertugas</p>
                <div class="flex gap-3 mt-3 text-xs font-semibold underline">
                    <a href="{{ route('admin.pelanggan.index') }}">Pelanggan</a>
                    <a href="{{ route('admin.kurir.index') }}">Kurir</a>
                    <a href="{{ route('admin.impor.index') }}">Impor CSV</a>
                </div>
            </div>
        </div>

        {{-- Tabel paket perlu tindak lanjut --}}
        <div class="border border-black rounded-2xl bg-white overflow-x-auto">
            <div class="p-4 border-b border-black flex items-center justify-between">
                <h2 class="font-bold text-base">Paket Perlu Tindak Lanjut</h2>
                <a href="{{ route('paket.index') }}" class="text-xs underline">Semua Paket &rarr;</a>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="border-b border-black text-xs uppercase">
                    <tr>
                        <th class="p-3">No. Resi</th>
                        <th class="p-3">Penerima &amp; Tujuan</th>
                        <th class="p-3">Keterangan</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($paketPerluTindakan as $p)
                        <tr>
                            <td class="p-3 font-mono font-bold text-xs">{{ $p->no_resi }}</td>
                            <td class="p-3">
                                <span class="font-semibold">{{ $p->penerima_nama }}</span>
                                <span class="block text-xs text-slate-500">{{ $p->kota_tujuan }} (Zona {{ $p->zona }})</span>
                            </td>
                            <td class="p-3 text-xs space-y-1">
                                @if ($p->perlu_verifikasi)
                                    <span class="inline-block border border-red-500 text-red-500 px-2 py-0.5 rounded-full font-semibold">Perlu Verifikasi Berat</span>
                                @endif
                                @if ($p->status === 'Gagal Kirim')
                                    <span class="inline-block border border-red-500 text-red-500 px-2 py-0.5 rounded-full font-semibold">
                                        Gagal Kirim ({{ $p->jumlah_gagal }}x){{ $p->jumlah_gagal >= 2 ? ' - Wajib Retur' : '' }}
                                    </span>
                                @endif
                                @if ($p->tertahanTransit())
                                    <span class="inline-block bg-red-100 text-red-700 border border-red-400 px-2 py-0.5 rounded-full font-semibold">
                                        Tertahan Transit &gt; 3 Hari
                                    </span>
                                @endif
                            </td>
                            <td class="p-3 text-right">
                                <a href="{{ route('paket.edit', $p->id) }}" class="border border-black text-xs font-semibold px-3 py-1 rounded-2xl">
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-slate-500">Tidak ada paket yang tertunda saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layout>