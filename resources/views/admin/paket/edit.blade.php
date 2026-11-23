<x-layout :title="'Kelola Paket ' . $paket->no_resi">
    <section class="max-w-4xl mx-auto py-10 px-4 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('paket.index') }}" class="text-sm underline">&larr; Kembali ke Daftar Paket</a>
                <h1 class="text-2xl font-bold mt-1">Kelola Paket {{ $paket->no_resi }}</h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('paket.show', $paket->id) }}" class="border border-black text-xs font-semibold px-4 py-2 rounded-3xl hover:bg-black hover:text-white transition">
                    Lihat Struk / Detail
                </a>

                @if (strtolower($paket->layanan) === 'express')
                    <span class="bg-purple-100 text-purple-900 border border-purple-400 px-4 py-1.5 rounded-full text-xs font-bold uppercase">
                        Express (+50%)
                    </span>
                @else
                    <span class="bg-slate-100 text-slate-800 border border-slate-400 px-4 py-1.5 rounded-full text-xs font-bold uppercase">
                        Reguler
                    </span>
                @endif

                @if ($paket->status === 'Terkirim')
                    <span class="border border-green-500 text-green-500 px-4 py-1.5 rounded-full text-xs font-bold uppercase">
                        {{ $paket->status }}
                    </span>
                @elseif (in_array($paket->status, ['Gagal Kirim', 'Retur']))
                    <span class="border border-red-500 text-red-500 px-4 py-1.5 rounded-full text-xs font-bold uppercase">
                        {{ $paket->status }}
                    </span>
                @else
                    <span class="border border-black px-4 py-1.5 rounded-full text-xs font-bold uppercase">
                        {{ $paket->status }}
                    </span>
                @endif

                @if ($paket->tertahanTransit())
                    <span class="bg-red-100 text-red-700 border border-red-400 px-3 py-1.5 rounded-full text-xs font-bold uppercase">
                        Tertahan &gt; 3 Hari
                    </span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Ringkasan Paket --}}
            <div class="border border-black rounded-2xl bg-white p-6 space-y-3 text-sm">
                <h2 class="text-sm font-bold uppercase border-b border-slate-200 pb-2">Ringkasan Pengiriman</h2>
                <div>
                    <span class="text-xs text-slate-400 uppercase block">Status Layanan</span>
                    <p class="font-semibold uppercase">
                        {{ $paket->layanan }} · Berat: {{ $paket->berat_kg ?? '-' }} kg (Tagih: {{ $paket->berat_tagih ?? '-' }} kg)
                    </p>
                    @if ($paket->berat_volumetrik > 0)
                        <span class="block text-xs text-slate-500 font-normal mt-0.5">
                            Volumetrik: {{ $paket->berat_volumetrik }} kg ({{ (float)$paket->panjang_cm }}&times;{{ (float)$paket->lebar_cm }}&times;{{ (float)$paket->tinggi_cm }} cm)
                        </span>
                    @endif
                    @if ($paket->biaya_asuransi > 0)
                        <span class="block text-xs text-slate-500 font-normal mt-0.5">
                            Asuransi 0,5%: Rp{{ number_format($paket->biaya_asuransi, 0, ',', '.') }} (Nilai Rp{{ number_format($paket->nilai_barang, 0, ',', '.') }})
                        </span>
                    @endif
                </div>
                <div>
                    <span class="text-xs text-slate-400 uppercase block">Pengirim &rarr; Penerima</span>
                    <p class="font-semibold">{{ $paket->pengirim->nama }} &rarr; {{ $paket->penerima_nama }}</p>
                    <p class="text-xs text-slate-600">{{ $paket->penerima_telepon }} &bull; {{ $paket->kota_tujuan }} (Zona {{ $paket->zona }})</p>
                </div>
                <div>
                    <span class="text-xs text-slate-400 uppercase block">Kurir Saat Ini</span>
                    <p class="font-semibold">
                        {{ $paket->kurir ? $paket->kurir->kode . ' — ' . $paket->kurir->nama : 'Belum ditugaskan' }}
                    </p>
                </div>
                <div>
                    <span class="text-xs text-slate-400 uppercase block">Jumlah Gagal Kirim</span>
                    <p class="font-semibold {{ $paket->jumlah_gagal > 0 ? 'text-red-600' : '' }}">
                        {{ $paket->jumlah_gagal }} kali
                    </p>
                </div>
            </div>

            {{-- Form Tindakan Status --}}
            <div class="border border-black rounded-2xl bg-white p-6 space-y-4">
                <h2 class="text-sm font-bold uppercase border-b border-slate-200 pb-2">Ubah Status &amp; Penugasan</h2>

                @if ($paket->status === 'Diterima')
                    <form action="{{ route('paket.transit', $paket->id) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <p class="text-xs text-slate-600">Pindahkan paket dari loket penerimaan ke gudang transit sebelum ditugaskan ke kurir.</p>
                        <input type="text" name="catatan" placeholder="Catatan transit (opsional)..."
                            class="w-full border border-black rounded-xl px-3 py-2 text-sm">
                        <button type="submit" class="w-full bg-black text-white text-sm font-semibold py-2.5 rounded-3xl cursor-pointer">
                            Proses ke Transit
                        </button>
                    </form>

                @elseif ($paket->status === 'Transit' || ($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal < 2))
                    <form action="{{ route('paket.tugaskan', $paket->id) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">
                                {{ $paket->status === 'Gagal Kirim' ? 'Pilih Kurir untuk Kirim Ulang' : 'Pilih Kurir Aktif' }}
                            </label>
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
                        <input type="text" name="catatan" placeholder="Catatan penugasan (opsional)..."
                            class="w-full border border-black rounded-xl px-3 py-2 text-sm">
                        <button type="submit" class="w-full bg-black text-white text-sm font-semibold py-2.5 rounded-3xl cursor-pointer">
                            {{ $paket->status === 'Gagal Kirim' ? 'Tugaskan Kirim Ulang' : 'Tugaskan ke Kurir' }}
                        </button>
                    </form>

                @elseif ($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal >= 2)
                    <form action="{{ route('paket.retur', $paket->id) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <p class="text-xs text-red-700 font-medium">
                            Paket sudah gagal kirim 2 kali. Pengiriman ulang ditutup dan paket wajib diproses Retur.
                        </p>
                        <input type="text" name="catatan" placeholder="Catatan retur (opsional)..."
                            class="w-full border border-black rounded-xl px-3 py-2 text-sm">
                        <button type="submit" class="w-full bg-red-700 text-white text-sm font-semibold py-2.5 rounded-3xl cursor-pointer">
                            Proses Retur Paket
                        </button>
                    </form>

                @else
                    <p class="text-xs text-slate-500">
                        Paket berstatus <strong>{{ $paket->status }}</strong> tidak memiliki tindakan perubahan status lanjutan.
                    </p>
                @endif
            </div>
        </div>

        {{-- Kartu Setoran COD & Verifikasi Berat Kosong --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Panel Setoran COD --}}
            <div class="border border-black rounded-2xl bg-white p-6 space-y-3 text-sm">
                <h2 class="text-sm font-bold uppercase border-b border-slate-200 pb-2">Status Setoran COD</h2>

                @if ($paket->nilai_cod <= 0)
                    <p class="text-xs text-slate-500">Paket ini adalah pengiriman <strong>Non-COD</strong>.</p>
                @else
                    <div class="flex justify-between items-center">
                        <span class="text-slate-600">Nilai Tagihan COD</span>
                        <span class="font-bold text-base">Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</span>
                    </div>

                    @if ($paket->disetor_at)
                        <div class="p-3 rounded-xl border border-green-500 text-green-600 text-xs font-semibold">
                            Sudah Disetor pada {{ $paket->disetor_at->format('d/m/Y H:i') }}
                        </div>
                    @elseif ($paket->status === 'Terkirim')
                        <form action="{{ route('paket.setor-cod', $paket->id) }}" method="POST" class="pt-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full bg-black text-white text-sm font-semibold py-2.5 rounded-3xl cursor-pointer">
                                Terima Setoran COD dari Kurir
                            </button>
                        </form>
                    @else
                        <p class="text-xs text-amber-700">
                            Setoran COD baru dapat diterima setelah paket berstatus <strong>Terkirim</strong>.
                        </p>
                    @endif
                @endif
            </div>

            {{-- Panel Verifikasi Berat Kosong Hasil Impor CSV --}}
            <div class="border border-black rounded-2xl bg-white p-6 space-y-3 text-sm">
                <h2 class="text-sm font-bold uppercase border-b border-slate-200 pb-2">Verifikasi Berat Paket</h2>

                @if ($paket->perlu_verifikasi || $paket->berat_kg === null)
                    <p class="text-xs text-red-500 font-medium">
                        Paket hasil impor ini belum memiliki data berat. Isi berat aktual untuk menghitung ulang ongkir.
                    </p>
                    <form action="{{ route('paket.lengkapi-berat', $paket->id) }}" method="POST" class="flex gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="number" step="0.1" min="0.1" name="berat_kg" required placeholder="Berat (kg)..."
                               class="flex-1 border border-black rounded-xl px-3 py-2 text-sm">
                        <button type="submit" class="bg-black text-white text-xs font-semibold px-4 py-2 rounded-3xl cursor-pointer">
                            Simpan Berat
                        </button>
                    </form>
                @else
                    <div class="flex justify-between">
                        <span class="text-slate-600">Berat Aktual / Tagih</span>
                        <span class="font-semibold">{{ $paket->berat_kg }} kg &rarr; {{ $paket->berat_tagih }} kg</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Ongkos Kirim</span>
                        <span class="font-bold">Rp{{ number_format($paket->ongkir, 0, ',', '.') }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Log Riwayat Lengkap --}}
        <div class="border border-black rounded-2xl bg-white p-6">
            <h2 class="text-sm font-bold uppercase mb-4">Log Riwayat Perubahan Status</h2>
            <div class="space-y-3">
                @foreach ($paket->riwayat as $log)
                    <div class="flex items-start justify-between text-sm border-b border-slate-100 pb-2">
                        <div>
                            <span class="font-bold">
                                {{ $log->status_dari ? $log->status_dari . ' -> ' : '' }}{{ $log->status }}
                            </span>
                            <span class="text-xs text-slate-500 ml-2">
                                oleh {{ ucfirst($log->pelaku_peran) }} {{ $log->pelaku ? '(' . $log->pelaku->nama . ')' : '' }}
                                @if ($log->kurirTujuan)
                                    &bull; Kurir: {{ $log->kurirTujuan->kode }} ({{ $log->kurirTujuan->nama }})
                                @endif
                            </span>
                            @if ($log->catatan)
                                <p class="text-xs text-slate-600 mt-0.5">{{ $log->catatan }}</p>
                            @endif
                        </div>
                        <span class="text-xs text-slate-400">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layout>