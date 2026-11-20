<x-layout title="Proses Paket {{ $paket->no_resi }}">
    <section class="flex justify-center w-full py-10 px-4 min-h-screen">
        <div class="w-4xl space-y-6">

            <div>
                <a href="{{ route('kurir.tugas.index') }}" class="text-sm underline text-slate-600">&larr; Kembali ke Tugas Saya</a>
                <div class="flex items-center justify-between mt-2">
                    <h1 class="text-2xl font-bold">{{ $paket->no_resi }}</h1>

                    <div class="flex items-center gap-2">
                        @if (strtolower($paket->layanan) === 'express')
                            <span class="text-black border-1 px-3 py-1 rounded-full text-xs font-bold uppercase">
                                Express (+50%)
                            </span>
                        @else
                            <span class="text-black border-1 px-3 py-1 rounded-full text-xs font-bold uppercase">
                                Reguler
                            </span>
                        @endif

                        @if ($paket->status === 'Terkirim')
                            <span class="border border-green-500 text-green-500 px-3 py-1 rounded-full text-xs font-bold">
                                {{ $paket->status }}
                            </span>
                        @elseif (in_array($paket->status, ['Gagal Kirim', 'Retur']))
                            <span class="border border-red-500 text-red-500 px-3 py-1 rounded-full text-xs font-bold">
                                {{ $paket->status }}
                            </span>
                        @else
                            <span class="border border-black px-3 py-1 rounded-full text-xs font-bold">
                                {{ $paket->status }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="border border-black rounded-2xl bg-white p-5 space-y-3 text-sm">
                <h2 class="font-bold text-base border-b border-black pb-2">Detail Tujuan, Layanan &amp; Tagihan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <span class="text-xs text-slate-500 block">Penerima</span>
                        <span class="font-bold text-base">{{ $paket->penerima_nama }}</span>
                        <span class="block text-slate-700">{{ $paket->penerima_telepon }}</span>
                        <p class="text-slate-600 mt-1">{{ $paket->penerima_alamat ?? '-' }}, {{ $paket->kota_tujuan }}</p>

                        <div class="mt-3 text-xs text-slate-600">
                            <span class="font-semibold text-slate-900">Status Layanan:</span> 
                            <span class="uppercase font-bold">{{ $paket->layanan }}</span> 
                            ({{ $paket->berat_tagih ?? $paket->berat_kg ?? 1 }} kg)
                        </div>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 block">Pengirim</span>
                        <span class="font-medium">{{ $paket->pengirim->nama ?? '-' }}</span>

                        <div class="mt-3 p-3 rounded-xl border border-black">
                            <span class="text-xs text-slate-500 block">Uang COD yang Wajib Ditagih ke Penerima</span>
                            <span class="text-lg font-bold">
                                {{ $paket->nilai_cod > 0 ? 'Rp' . number_format($paket->nilai_cod, 0, ',', '.') : 'Rp0 (Non-COD)' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            @if ($paket->status === 'Dikirim')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Form Terkirim --}}
                    <form action="{{ route('kurir.tugas.terkirim', $paket->id) }}" method="POST"
                          class="border border-black rounded-2xl bg-white p-5 space-y-3">
                        @csrf
                        @method('PATCH')
                        <h3 class="font-bold text-base text-emerald-800">Konfirmasi Terkirim</h3>
                        <p class="text-xs text-slate-600">
                            Pilih jika paket sudah diterima penerima{{ $paket->nilai_cod > 0 ? ' dan uang COD sudah diterima' : '' }}.
                        </p>
                        <input type="text" name="catatan" placeholder="Nama penerima langsung / catatan (opsional)..."
                               class="w-full border border-black rounded-xl px-3 py-2 text-sm">
                        <button type="submit" class="w-full bg-black text-white text-sm font-semibold py-2.5 rounded-3xl cursor-pointer">
                            Tandai Terkirim
                        </button>
                    </form>

                    {{-- Form Gagal Kirim --}}
                    <form action="{{ route('kurir.tugas.gagal', $paket->id) }}" method="POST"
                          class="border border-black rounded-2xl bg-white p-5 space-y-3">
                        @csrf
                        @method('PATCH')
                        <h3 class="font-bold text-base text-red-700">Laporkan Gagal Kirim</h3>
                        <p class="text-xs text-slate-600">
                            Catatan alasan wajib diisi (contoh: rumah kosong, alamat tidak ditemukan). Gagal ke-{{ $paket->jumlah_gagal + 1 }} dari maks 2.
                        </p>
                        <input type="text" name="catatan" required placeholder="Tulis alasan gagal kirim (wajib)..."
                               class="w-full border border-black rounded-xl px-3 py-2 text-sm">
                        <button type="submit" class="w-full bg-red-700 text-white text-sm font-semibold py-2.5 rounded-3xl cursor-pointer">
                            Tandai Gagal Kirim
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </section>
</x-layout>