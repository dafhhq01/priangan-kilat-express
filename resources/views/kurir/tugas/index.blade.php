<x-layout title="Tugas Pengiriman Saya">
    <section class="flex justify-center w-full py-10 px-4 min-h-screen">
        <div class="w-5xl space-y-6">

            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold">Tugas Pengiriman Saya</h1>
                    <p class="text-sm text-slate-600">
                        Kurir: <strong>{{ $kurir->nama }} ({{ $kurir->kode }})</strong> &bull;
                        Muatan Aktif: <strong>{{ $pakets->count() }} / {{ $kurir->batas_paket }} paket</strong>
                    </p>
                </div>
                <a href="{{ route('kurir.cod.index') }}" class="border border-black px-4 py-2 rounded-3xl text-sm font-semibold">
                    Lihat Rekap COD Saya &rarr;
                </a>
            </div>

            <div class="border border-black rounded-2xl bg-white overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b border-black text-xs uppercase">
                        <tr>
                            <th class="p-3">No. Resi</th>
                            <th class="p-3">Layanan</th>
                            <th class="p-3">Penerima &amp; Alamat</th>
                            <th class="p-3">Tujuan</th>
                            <th class="p-3">Tagihan COD</th>
                            <th class="p-3">Gagal</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($pakets as $paket)
                            <tr>
                                <td class="p-3 font-bold">{{ $paket->no_resi }}</td>
                                <td class="p-3">
                                    @if (strtolower($paket->layanan) === 'express')
                                        <span class="text-black px-2 py-0.5 rounded-full text-[11px] font-bold uppercase">
                                            Express
                                        </span>
                                    @else
                                        <span class="text-black px-2 py-0.5 rounded-full text-[11px] font-semibold uppercase">
                                            Reguler
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3">
                                    <span class="font-semibold block">{{ $paket->penerima_nama }} ({{ $paket->penerima_telepon }})</span>
                                    <span class="text-xs text-slate-600">{{ $paket->penerima_alamat ?? '-' }}</span>
                                </td>
                                <td class="p-3">{{ $paket->kota_tujuan }}</td>
                                <td class="p-3 font-semibold">
                                    @if ($paket->nilai_cod > 0)
                                        Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}
                                    @else
                                        <span class="text-slate-400 font-normal">Non-COD</span>
                                    @endif
                                </td>
                                <td class="p-3 text-xs">{{ $paket->jumlah_gagal }}x</td>
                                <td class="p-3 text-right">
                                    <a href="{{ route('kurir.tugas.show', $paket->id) }}"
                                       class="bg-black text-white text-xs font-semibold px-3.5 py-2 rounded-2xl inline-block">
                                        Proses Paket
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-slate-500">
                                    Tidak ada paket aktif yang sedang dikirim.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Daftar Paket yang Sudah Diproses --}}
            <div class="pt-4 space-y-3">
                <h2 class="text-lg font-bold">Riwayat Pengiriman Saya (Terkirim &amp; Gagal Kirim)</h2>
                <div class="border border-black rounded-2xl bg-white overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b border-black text-xs uppercase">
                            <tr>
                                <th class="p-3">No. Resi</th>
                                <th class="p-3">Layanan</th>
                                <th class="p-3">Penerima</th>
                                <th class="p-3">Tujuan</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Gagal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($riwayatTugas as $item)
                                <tr>
                                    <td class="p-3 font-bold">{{ $item->no_resi }}</td>
                                    <td class="p-3">
                                        @if (strtolower($item->layanan) === 'express')
                                            <span class="text-black px-2 py-0.5 rounded-full text-[11px] font-bold uppercase">
                                                Express
                                            </span>
                                        @else
                                            <span class="text-black px-2 py-0.5 rounded-full text-[11px] font-semibold uppercase">
                                                Reguler
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-3">{{ $item->penerima_nama }}</td>
                                    <td class="p-3">{{ $item->kota_tujuan }}</td>
                                    <td class="p-3">
                                        @if ($item->status === 'Terkirim')
                                            <span class="border border-green-500 text-green-500 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                                {{ $item->status }}
                                            </span>
                                        @else
                                            <span class="border border-red-500 text-red-500 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                                {{ $item->status }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-xs">{{ $item->jumlah_gagal }}x</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-6 text-center text-slate-500">
                                        Belum ada paket yang selesai diproses.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
</x-layout>