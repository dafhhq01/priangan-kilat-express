<x-layout title="Penugasan Kurir">
    <section class="max-w-5xl mx-auto py-10 px-4 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <a href="{{ route('paket.index') }}" class="text-sm underline">&larr; Kembali ke Daftar Paket</a>
                <h1 class="text-2xl font-bold mt-1">Penugasan Kurir (Siap Kirim)</h1>
                <p class="text-sm text-slate-500">Menampilkan otomatis paket berstatus <strong>Transit</strong> dan <strong>Gagal Kirim (ke-1)</strong>.</p>
            </div>
        </div>

        <form action="{{ route('paket.penugasan.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Panel Pilih Kurir --}}
            <div class="border border-black rounded-2xl bg-white p-5 grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Pilih Kurir Aktif</label>
                    <select name="kurir_id" required class="w-full border border-black rounded-xl px-3 py-2 text-sm bg-white">
                        <option value="">Pilih Kurir</option>
                        @foreach ($kurirs as $k)
                            @php
                                $batas = $k->batas_paket ?: 20;
                                $penuh = $k->muatan_aktif_count >= $batas;
                            @endphp
                            <option value="{{ $k->id }}" @selected(old('kurir_id', $paket->kurir_id ?? null) == $k->id)>
                                {{ $k->kode }} - {{ $k->nama }} ({{ $k->muatan_aktif_count }}/{{ $batas }} aktif{{ $penuh ? ' - PENUH' : '' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Catatan (Opsional)</label>
                    <input type="text" name="catatan" value="{{ old('catatan') }}" placeholder="Contoh: Pengiriman kloter pagi..."
                           class="w-full border border-black rounded-xl px-3 py-2 text-sm">
                </div>
                <div>
                    <button type="submit" class="w-full bg-black text-white text-sm font-semibold py-2.5 px-5 rounded-3xl cursor-pointer">
                        Tugaskan Paket Terpilih
                    </button>
                </div>
            </div>

            {{-- Tabel Paket Otomatis Terfilter --}}
            <div class="border border-black rounded-2xl bg-white overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b border-black text-xs uppercase">
                        <tr>
                            <th class="p-3 w-10 text-center">Pilih</th>
                            <th class="p-3">No. Resi</th>
                            <th class="p-3">Penerima &amp; Tujuan</th>
                            <th class="p-3">Layanan</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Kurir Sebelumnya</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($pakets as $paket)
                            <tr>
                                <td class="p-3 text-center">
                                    <input type="checkbox" name="paket_ids[]" value="{{ $paket->id }}"
                                           @checked(in_array($paket->id, old('paket_ids', [])))
                                           class="w-4 h-4 accent-black cursor-pointer">
                                </td>
                                <td class="p-3 font-bold">{{ $paket->no_resi }}</td>
                                <td class="p-3">
                                    <span class="font-medium">{{ $paket->penerima_nama }}</span>
                                    <span class="block text-xs text-slate-500">{{ $paket->kota_tujuan }} (Zona {{ $paket->zona }})</span>
                                </td>
                                <td class="p-3">
                                    @if (strtolower($paket->layanan) === 'express')
                                        <span class="text-black px-2 py-0.5 rounded-full text-[11px] font-bold uppercase inline-block">
                                            Express
                                        </span>
                                    @else
                                        <span class="text-blacl px-2 py-0.5 rounded-full text-[11px] font-semibold uppercase inline-block">
                                            Reguler
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3">
                                    @if ($paket->status === 'Gagal Kirim')
                                        <span class="border border-red-500 text-red-500 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                            Gagal Kirim ({{ $paket->jumlah_gagal }}x)
                                        </span>
                                    @else
                                        <span class="border border-black px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                            {{ $paket->status }}
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3 text-xs text-slate-600">
                                    {{ $paket->kurir ? $paket->kurir->kode . ' - ' . $paket->kurir->nama : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-slate-500">
                                    Tidak ada paket berstatus Transit atau Gagal Kirim yang siap ditugaskan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>
    </section>
</x-layout>