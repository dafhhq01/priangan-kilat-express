<x-layout title="Daftar Paket">
    <section class="flex justify-center items-center w-full  py-10 px-4 h-screen">
        <div class="w-6xl">

            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold">Daftar Paket</h1>
                    <p class="text-sm text-slate-500">Kelola pengiriman, penugasan kurir, dan setoran COD.</p>
                </div>
                <a href="{{ route('paket.create') }}" class="bg-black text-white text-sm font-semibold px-5 py-2.5 rounded-3xl">
                    + Input Paket Baru
                </a>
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
                                <td class="p-3 uppercase text-xs">{{ $paket->layanan }} ({{ $paket->berat_tagih ?? '?' }} kg)</td>
                                <td class="p-3">Rp{{ number_format($paket->totalBayarLoket(), 0, ',', '.') }}</td>
                                <td class="p-3">
                                    <span class="border border-black px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                        {{ $paket->status }}
                                    </span>
                                </td>
                                <td class="p-3 text-right">
                                    <a href="{{ route('paket.show', $paket) }}" class="underline font-medium">Detail / Struk</a>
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