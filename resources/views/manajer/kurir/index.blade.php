<x-layout title="Data Kurir (Manajer)">
    <section class="max-w-5xl mx-auto py-10 px-4 space-y-6">
        <div>
            <h1 class="text-2xl font-bold">Data Kurir</h1>
            <p class="text-sm text-slate-500">Daftar kurir operasional &amp; kapasitas muatan saat ini (mode lihat saja untuk Manajer).</p>
        </div>

        <div class="border border-black rounded-2xl bg-white overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-black text-xs uppercase">
                    <tr>
                        <th class="p-3">Kode</th>
                        <th class="p-3">Nama Kurir</th>
                        <th class="p-3">Telepon</th>
                        <th class="p-3 text-center">Muatan Aktif</th>
                        <th class="p-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($kurirs as $k)
                        <tr>
                            <td class="p-3 font-bold">{{ $k->kode }}</td>
                            <td class="p-3 font-semibold">{{ $k->nama }}</td>
                            <td class="p-3 font-mono text-xs">{{ $k->telepon }}</td>
                            <td class="p-3 text-center font-semibold">{{ $k->muatan_aktif_count }} / {{ $k->batas_paket ?: 20 }}</td>
                            <td class="p-3 text-center">
                                @if ($k->aktif)
                                    <span class="border border-green-500 text-green-500 px-2.5 py-0.5 rounded-full text-xs font-semibold">Aktif</span>
                                @else
                                    <span class="border border-red-500 text-red-500 px-2.5 py-0.5 rounded-full text-xs font-semibold">Nonaktif</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-slate-500">Belum ada data kurir.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layout>