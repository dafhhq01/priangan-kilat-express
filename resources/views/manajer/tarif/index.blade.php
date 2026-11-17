<x-layout title="Pengaturan Tarif Zona">
    <section class="max-w-4xl mx-auto py-10 px-4 space-y-6">
        <div>
            <h1 class="text-2xl font-bold">Pengaturan Tarif Per Kilogram</h1>
            <p class="text-sm text-slate-500">
                Perubahan tarif hanya berlaku untuk paket baru yang diinput setelah perubahan. Paket lama tetap memakai tarif saat transaksi dicatat.
            </p>
        </div>

        <div class="border border-black rounded-2xl bg-white overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-black text-xs uppercase">
                    <tr>
                        <th class="p-4">Zona</th>
                        <th class="p-4">Cakupan Wilayah</th>
                        <th class="p-4">Tarif Reguler / kg (Rp)</th>
                        <th class="p-4 text-right">Simpan</th>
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
                            <td class="p-4">
                                <span class="font-semibold">{{ $wilayah }}</span>
                                <span class="block text-xs text-slate-500">Express (+50%): Rp{{ number_format((int) round($t->harga_per_kg * 1.5), 0, ',', '.') }}/kg</span>
                            </td>
                            <td class="p-4" colspan="2">
                                <form action="{{ route('manajer.tarif.update', $t->id) }}" method="POST" class="flex items-center justify-end gap-3">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="harga_per_kg" value="{{ $t->harga_per_kg }}" min="1000" step="500" required
                                           class="border border-black rounded-xl px-3 py-2 text-sm font-semibold w-40 text-right">
                                    <button type="submit" class="bg-black text-white text-xs font-semibold px-4 py-2.5 rounded-2xl cursor-pointer">
                                        Perbarui Tarif
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layout>