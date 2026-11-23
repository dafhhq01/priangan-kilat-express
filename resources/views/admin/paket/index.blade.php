<x-layout title="Daftar Paket">
    <section class="flex justify-center items-center w-full  py-10 px-4 h-screen">
        <div class="w-6xl">

            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold">Daftar Paket</h1>
                    <p class="text-sm text-slate-500">Kelola pengiriman, penugasan kurir, dan setoran COD.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('paket.penugasan') }}" class="border border-black text-sm font-semibold px-5 py-2.5 rounded-3xl">
                        Penugasan Kurir
                    </a>
                    <a href="{{ route('paket.create') }}" class="bg-black text-white text-sm font-semibold px-5 py-2.5 rounded-3xl">
                        + Input Paket Baru
                    </a>
                </div>
            </div>

            <form method="GET" class="flex flex-wrap gap-3 mb-5">
                <input type="text" name="resi" value="{{ request('resi') }}" placeholder="Cari nomor resi..."
                    class="border border-black rounded-xl px-3 py-2 text-sm">
                <select name="status" class="border border-black rounded-xl px-3 py-2 text-sm">
                    <option value="">Semua Status</option>
                    @foreach (['Diterima', 'Transit', 'Dikirim', 'Terkirim', 'Gagal Kirim', 'Retur'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
                <select name="filter" class="border border-black rounded-xl px-3 py-2 text-sm">
                    <option value="">Semua Kondisi</option>
                    <option value="tertahan" @selected(request('filter') === 'tertahan')>Tertahan Transit &gt; 3 Hari</option>
                </select>
                <button type="submit" class="bg-black text-white text-sm px-4 py-2 rounded-xl cursor-pointer">Filter</button>
            </form>

            <div class="border border-black rounded-2xl bg-white">
                <table class="w-full text-sm text-left">
                    <thead class="border-b border-black text-xs uppercase">
                        <tr>
                            <th class="p-3">No. Resi</th>
                            <th class="p-3">Pengirim &rarr; Penerima</th>
                            <th class="p-3">Tujuan</th>
                            <th class="p-3">Layanan</th>
                            <th class="p-3">Total Loket</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($pakets as $paket)
                            <tr>
                                <td class="p-3 font-bold">
                                    {{ $paket->no_resi }}
                                    @if ($paket->zona_manual)
                                        <span class="block text-[10px] text-amber-700 font-normal">Zona Manual</span>
                                    @endif
                                </td>
                                <td class="p-3">
                                    <span class="font-medium">{{ $paket->pengirim->nama ?? '-' }}</span>
                                    <span class="text-slate-400">&rarr;</span>
                                    <span>{{ $paket->penerima_nama }}</span>
                                </td>
                                <td class="p-3">{{ $paket->kota_tujuan }} (Z{{ $paket->zona }})</td>
                                <td class="p-3 text-xs">
                                    @if (strtolower($paket->layanan) === 'express')
                                        <span class="text-black py-0.5 rounded-full text-[11px] font-bold uppercase inline-block">
                                            Express
                                        </span>
                                    @else
                                        <span class="text-black py-0.5 rounded-full text-[11px] font-semibold uppercase inline-block">
                                            Reguler
                                        </span>
                                    @endif
                                    <span class="block text-slate-500 text-[11px] mt-0.5">{{ $paket->berat_tagih ?? '?' }} kg</span>
                                </td>
                                <td class="p-3 font-semibold">Rp{{ number_format($paket->totalBayarLoket(), 0, ',', '.') }}</td>
                                <td class="p-3">
                                    @if ($paket->status === 'Terkirim')
                                        <span class="border border-green-500 text-green-500 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                            {{ $paket->status }}
                                        </span>
                                    @elseif (in_array($paket->status, ['Gagal Kirim', 'Retur']))
                                        <span class="border border-red-500 text-red-500 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                            {{ $paket->status }}
                                        </span>
                                    @else
                                        <span class="border border-black px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                            {{ $paket->status }}
                                        </span>
                                    @endif
                                </td>
                                @if ($paket->tertahanTransit())
                                        <span class="block mt-1 text-[10px] font-bold text-red-600">
                                            Tertahan &gt; 3 Hari
                                        </span>
                                    @endif
                                <td class="p-3 text-right">
                                    <a href="{{ route('paket.show', $paket) }}" class="underline font-medium"> Struk</a>
                                    <a href="{{ route('paket.edit', $paket->id) }}" class="bg-black text-white text-xs font-semibold px-3 py-1.5 rounded-2xl">Kelola</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-slate-500">Belum ada data paket.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $pakets->links() }}
            </div>

        </div>
    </section>
</x-layout>