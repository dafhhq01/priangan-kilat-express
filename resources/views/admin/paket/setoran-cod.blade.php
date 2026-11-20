<x-layout title="Setoran COD & Verifikasi Berat">
    <section class="max-w-5xl mx-auto py-10 px-4 space-y-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <a href="{{ route('paket.index') }}" class="text-sm underline">&larr; Kembali ke Daftar Paket</a>
                <h1 class="text-2xl font-bold mt-1">Setoran COD &amp; Tindakan Paket</h1>
                <p class="text-sm text-slate-500">Terima setoran uang COD dari kurir secara massal dan lengkapi paket yang belum memiliki berat.</p>
            </div>
        </div>

        {{-- SETORAN COD MASSAL --}}
        <div class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-bold">1. Setoran COD Belum Diterima ({{ $paketCod->count() }} Paket)</h2>

                {{-- Filter per Kurir --}}
                <form method="GET" class="flex items-center gap-2">
                    <select name="kurir_id" class="border border-black rounded-xl px-3 py-1.5 text-sm bg-white">
                        <option value="">Semua Kurir</option>
                        @foreach ($kurirs as $k)
                            <option value="{{ $k->id }}" @selected(request('kurir_id') == $k->id)>
                                {{ $k->kode }} - {{ $k->nama }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-black text-white text-xs font-semibold px-4 py-2 rounded-xl cursor-pointer">
                        Filter
                    </button>
                </form>
            </div>

            <form action="{{ route('paket.setoran-cod.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="border border-black rounded-2xl bg-white overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b border-black text-xs uppercase">
                            <tr>
                                <th class="p-3 w-10 text-center">Pilih</th>
                                <th class="p-3">No. Resi</th>
                                <th class="p-3">Kurir Pembawa</th>
                                <th class="p-3">Penerima</th>
                                <th class="p-3 text-right">Nilai COD</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($paketCod as $paket)
                                <tr>
                                    <td class="p-3 text-center">
                                        <input type="checkbox" name="paket_ids[]" value="{{ $paket->id }}"
                                               @checked(in_array($paket->id, old('paket_ids', [])))
                                               class="w-4 h-4 accent-black cursor-pointer">
                                    </td>
                                    <td class="p-3 font-bold">
                                        {{ $paket->no_resi }}
                                        <span class="block text-[11px] font-normal uppercase text-slate-500">{{ $paket->layanan }}</span>
                                    </td>
                                    <td class="p-3 text-xs">
                                        {{ $paket->kurir ? $paket->kurir->kode . ' - ' . $paket->kurir->nama : '-' }}
                                    </td>
                                    <td class="p-3">{{ $paket->penerima_nama }} ({{ $paket->kota_tujuan }})</td>
                                    <td class="p-3 text-right font-bold">
                                        Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-6 text-center text-slate-500">
                                        Semua paket COD yang sudah terkirim telah disetor.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($paketCod->isNotEmpty())
                    <div class="flex justify-between items-center border border-black rounded-2xl bg-white p-4">
                        <span class="text-sm text-slate-600">
                            Total COD belum disetor pada tampilan ini:
                            <strong class="text-black">Rp{{ number_format($paketCod->sum('nilai_cod'), 0, ',', '.') }}</strong>
                        </span>
                        <button type="submit" class="bg-black text-white text-sm font-semibold px-6 py-2.5 rounded-3xl cursor-pointer">
                            Terima Setoran Terpilih
                        </button>
                    </div>
                @endif
            </form>
        </div>

        {{-- Verifikasi berat satu satu --}}
        <div class="pt-4 space-y-3">
            <h2 class="text-lg font-bold">2. Paket Perlu Lengkapi Berat ({{ $paketPerluBerat->count() }} Paket)</h2>
            <div class="border border-black rounded-2xl bg-white overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b border-black text-xs uppercase">
                        <tr>
                            <th class="p-3">No. Resi</th>
                            <th class="p-3">Pengirim &rarr; Penerima</th>
                            <th class="p-3">Tujuan</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($paketPerluBerat as $item)
                            <tr>
                                <td class="p-3 font-bold">{{ $item->no_resi }}</td>
                                <td class="p-3">{{ $item->pengirim->nama ?? '-' }} &rarr; {{ $item->penerima_nama }}</td>
                                <td class="p-3">{{ $item->kota_tujuan }} (Zona {{ $item->zona }})</td>
                                <td class="p-3">
                                    @if ($item->status === 'Terkirim')
                                        <span class="border border-green-500 text-green-500 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                            {{ $item->status }}
                                        </span>
                                    @elseif (in_array($item->status, ['Gagal Kirim', 'Retur']))
                                        <span class="border border-red-500 text-red-500 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                            {{ $item->status }}
                                        </span>
                                    @else
                                        <span class="border border-black px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                            {{ $item->status }}
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3 text-right">
                                    <a href="{{ route('paket.edit', $item->id) }}" class="bg-black text-white text-xs font-semibold px-3.5 py-1.5 rounded-2xl">
                                        Isi Berat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-slate-500">
                                    Tidak ada paket yang menunggu verifikasi berat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-layout>