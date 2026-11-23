<x-layout :title="'Resi ' . $paket->no_resi">
    <section class="max-w-3xl mx-auto py-10 px-4 space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('paket.index') }}" class="text-sm underline text-slate-600 hover:text-black">&larr; Kembali ke Daftar Paket</a>
            <a href="{{ route('paket.create') }}" class="bg-black text-white text-xs font-semibold px-4 py-2 rounded-3xl">+ Input Paket Baru</a>
        </div>

        {{-- Kartu Struk Paket --}}
        <div class="border border-black rounded-2xl bg-white p-8">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-5">
                <div>
                    <p class="text-xs uppercase tracking-widest text-slate-400">Priangan Kilat Express — Struk Pengiriman</p>
                    <h1 class="text-3xl font-bold mt-1">{{ $paket->no_resi }}</h1>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="text-xs text-slate-500">Status Layanan:</span>
                        @if (strtolower($paket->layanan) === 'express')
                            <span class="inline-block bg-purple-100 text-purple-900 border border-purple-400 px-2.5 py-0.5 rounded-full text-xs font-bold uppercase">
                                Express (+50%)
                            </span>
                        @else
                            <span class="inline-block bg-slate-100 text-slate-800 border border-slate-400 px-2.5 py-0.5 rounded-full text-xs font-bold uppercase">
                                Reguler
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Tanggal Masuk Loket: {{ $paket->tanggal_masuk->format('d M Y') }}</p>
                </div>
                <div class="text-right space-y-1">
                    <p class="text-xs text-slate-500 mb-1">Status Paket:</p>
                    @if ($paket->status === 'Terkirim')
                        <span class="inline-block border border-green-500 text-green-500 px-3 py-1 rounded-full text-xs font-bold uppercase">
                            {{ $paket->status }}
                        </span>
                    @elseif (in_array($paket->status, ['Gagal Kirim', 'Retur']))
                        <span class="inline-block border border-red-500 text-red-500 px-3 py-1 rounded-full text-xs font-bold uppercase">
                            {{ $paket->status }}
                        </span>
                    @else
                        <span class="inline-block border border-black px-3 py-1 rounded-full text-xs font-bold uppercase">
                            {{ $paket->status }}
                        </span>
                    @endif

                    @if ($paket->zona_manual)
                        <div>
                            <span class="inline-block bg-amber-100 text-amber-900 border border-amber-400 px-2.5 py-0.5 rounded-full text-[11px] font-semibold">
                                Zona Manual
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 py-5 border-b border-slate-200 text-sm">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Pengirim</p>
                    <p class="font-semibold">{{ $paket->pengirim->nama }}</p>
                    <p class="text-slate-600">{{ $paket->pengirim->telepon }}</p>
                    <p class="text-slate-500 text-xs mt-1">{{ $paket->pengirim->alamat }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Penerima</p>
                    <p class="font-semibold">{{ $paket->penerima_nama }}</p>
                    <p class="text-slate-600">{{ $paket->penerima_telepon }}</p>
                    <p class="text-slate-500 text-xs mt-1">{{ $paket->penerima_alamat }}</p>
                    <p class="font-semibold text-xs mt-1">Tujuan: {{ $paket->kota_tujuan }} (Zona {{ $paket->zona }})</p>
                </div>
            </div>

            {{-- Rincian Biaya Snapshot --}}
            <div class="py-5 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-500">Layanan / Berat Aktual / Berat Tagih</span>
                    <span class="font-medium uppercase">{{ $paket->layanan }} · {{ $paket->berat_kg ?? '-' }} kg &rarr; {{ $paket->berat_tagih ?? '-' }} kg</span>
                </div>
                @if ($paket->berat_volumetrik > 0)
                    <div class="flex justify-between">
                        <span class="text-slate-500">Dimensi &amp; Berat Volumetrik ({{ (float)$paket->panjang_cm }}&times;{{ (float)$paket->lebar_cm }}&times;{{ (float)$paket->tinggi_cm }} cm)</span>
                        <span>{{ $paket->berat_volumetrik }} kg</span>
                    </div>
                @endif
                <div class="flex justify-between">
                    <span class="text-slate-500">Tarif Zona {{ $paket->zona }} (saat transaksi)</span>
                    <span>Rp{{ number_format($paket->tarif_per_kg, 0, ',', '.') }}/kg</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Ongkos Kirim</span>
                    <span class="font-medium">Rp{{ number_format($paket->ongkir, 0, ',', '.') }}</span>
                </div>
                @if ($paket->nilai_cod > 0)
                    <div class="flex justify-between">
                        <span class="text-slate-500">Nilai COD (Ditagih ke Penerima)</span>
                        <span>Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Biaya Layanan COD (2%, min Rp2.000)</span>
                        <span class="font-medium">Rp{{ number_format($paket->biaya_cod, 0, ',', '.') }}</span>
                    </div>
                @endif
                @if ($paket->biaya_asuransi > 0)
                    <div class="flex justify-between">
                        <span class="text-slate-500">Asuransi Barang 0,5% (Nilai: Rp{{ number_format($paket->nilai_barang, 0, ',', '.') }})</span>
                        <span class="font-medium">Rp{{ number_format($paket->biaya_asuransi, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between pt-3 border-t border-black text-base font-bold">
                    <span>Total Dibayar Pengirim di Loket</span>
                    <span>Rp{{ number_format($paket->totalBayarLoket(), 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Riwayat Status --}}
        <div class="border border-black rounded-2xl bg-white p-6">
            <h2 class="text-sm font-bold uppercase mb-4">Riwayat Status Paket</h2>
            <div class="space-y-3">
                @foreach ($paket->riwayat as $log)
                    <div class="flex items-start justify-between text-sm border-b border-slate-100 pb-2">
                        <div>
                            <span class="font-bold">{{ $log->status }}</span>
                            <span class="text-xs text-slate-500 ml-2">
                                oleh {{ ucfirst($log->pelaku_peran) }} {{ $log->pelaku ? '(' . $log->pelaku->nama . ')' : '' }}
                            </span>
                            @if ($log->catatan)
                                <p class="text-xs text-slate-600 mt-0.5">{{ $log->catatan }}</p>
                            @endif
                        </div>
                        <span class="text-xs text-slate-400">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layout>