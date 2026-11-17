<x-layout title="Daftar Tarif Zona">
    <section class="max-w-4xl mx-auto py-10 px-4 space-y-6">
        <div>
            <h1 class="text-2xl font-bold">Daftar Tarif Per Kilogram</h1>
            <p class="text-sm text-slate-500">Informasi tarif pengiriman aktif per zona (hanya Manajer yang dapat mengubah tarif).</p>
        </div>

        <div class="border border-black rounded-2xl bg-white overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-black text-xs uppercase">
                    <tr>
                        <th class="p-4">Zona</th>
                        <th class="p-4">Cakupan Wilayah</th>
                        <th class="p-4 text-right">Reguler / kg</th>
                        <th class="p-4 text-right">Express / kg (+50%)</th>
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
                            <td class="p-4 font-bold">Zona {{ $t->zona }}</td>
                            <td class="p-4">{{ $wilayah }}</td>
                            <td class="p-4 text-right font-semibold">Rp{{ number_format($t->harga_per_kg, 0, ',', '.') }}</td>
                            <td class="p-4 text-right text-slate-600">Rp{{ number_format((int) round($t->harga_per_kg * 1.5), 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layout>