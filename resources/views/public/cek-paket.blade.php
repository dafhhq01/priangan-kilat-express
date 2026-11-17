<x-layout title="Cek Resi — Priangan Kilat Express">
    <section class="max-w-3xl mx-auto py-12 px-4 space-y-8 min-h-[75vh]">
        {{-- Header & Form Pencarian --}}
        <div class="border border-black rounded-2xl bg-white p-8 space-y-5">
            <div>
                <p class="text-xs uppercase tracking-widest text-slate-400">Layanan Pelacakan Publik</p>
                <h1 class="text-3xl font-bold mt-1">Cek Status Pengiriman</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Masukkan nomor resi Priangan Kilat Express untuk melihat posisi dan riwayat paket Anda.
                </p>
            </div>

            <form action="{{ route('beranda') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <input
                    type="text"
                    name="resi"
                    value="{{ $resiInput }}"
                    placeholder="Contoh: PKE-20261117-0001"
                    required
                    class="flex-1 border border-black rounded-2xl px-4 py-3 text-sm uppercase font-medium"
                >
                <button type="submit" class="bg-black text-white text-sm font-semibold px-7 py-3 rounded-3xl cursor-pointer">
                    Lacak Paket
                </button>
            </form>
        </div>

        {{-- Jika Resi Tidak Ditemukan --}}
        @if ($tidakDitemukan)
            <div class="border border-red-500 text-red-600 rounded-2xl bg-white p-6 text-sm">
                <p class="font-bold">Nomor resi "{{ $resiInput }}" tidak ditemukan.</p>
                <p class="text-xs mt-1">Periksa kembali penulisan nomor resi Anda dan coba lagi.</p>
            </div>
        @endif

        {{-- Jika Resi Ditemukan --}}
        @if ($hasil)
            <div class="border border-black rounded-2xl bg-white p-8 space-y-6">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-5">
                    <div>
                        <p class="text-xs text-slate-400 uppercase">Nomor Resi</p>
                        <h2 class="text-2xl font-bold">{{ $hasil['no_resi'] }}</h2>
                        <p class="text-xs text-slate-500 mt-1">
                            Tanggal Masuk: {{ $hasil['tanggal_masuk'] }} &bull; Layanan: {{ $hasil['layanan'] }}
                        </p>
                    </div>

                    <div>
                        @if ($hasil['status'] === 'Terkirim')
                            <span class="inline-block border border-green-500 text-green-500 px-4 py-1.5 rounded-full text-xs font-bold uppercase">
                                {{ $hasil['status'] }}
                            </span>
                        @elseif (in_array($hasil['status'], ['Gagal Kirim', 'Retur']))
                            <span class="inline-block border border-red-500 text-red-500 px-4 py-1.5 rounded-full text-xs font-bold uppercase">
                                {{ $hasil['status'] }}
                            </span>
                        @else
                            <span class="inline-block border border-black px-4 py-1.5 rounded-full text-xs font-bold uppercase">
                                {{ $hasil['status'] }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Info Penerima & Tujuan (Terbatas) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm border-b border-slate-200 pb-5">
                    <div>
                        <span class="text-xs text-slate-400 uppercase block">Penerima</span>
                        <p class="font-semibold">{{ $hasil['penerima_nama'] }}</p>
                        <p class="text-slate-600 font-mono text-xs mt-0.5">{{ $hasil['penerima_telepon_samaran'] }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 uppercase block">Kota Tujuan</span>
                        <p class="font-semibold">{{ $hasil['kota_tujuan'] }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">Zona Pengiriman {{ $hasil['zona'] }}</p>
                    </div>
                </div>

                {{-- Timeline Riwayat Status --}}
                <div>
                    <h3 class="text-xs font-bold uppercase text-slate-500 mb-4">Riwayat Perjalanan Paket</h3>
                    <div class="space-y-3">
                        @foreach ($hasil['riwayat'] as $item)
                            <div class="flex items-start justify-between gap-4 text-sm border-b border-slate-100 pb-3 last:border-b-0">
                                <div>
                                    <span class="font-bold">{{ $item['status'] }}</span>
                                    <p class="text-xs text-slate-600 mt-0.5">{{ $item['catatan'] }}</p>
                                </div>
                                <span class="text-xs text-slate-400 whitespace-nowrap">{{ $item['waktu'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </section>
</x-layout>