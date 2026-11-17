<x-layout :title="'Kelola Paket ' . $paket->no_resi">
    <section class="max-w-4xl mx-auto py-10 px-4 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('paket.index') }}" class="text-sm underline">&larr; Kembali ke Daftar Paket</a>
                <h1 class="text-2xl font-bold mt-1">Kelola Paket {{ $paket->no_resi }}</h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('paket.show', $paket->id) }}" class="border border-black text-xs font-semibold px-4 py-2 rounded-3xl">
                    Lihat Struk
                </a>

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
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Ringkasan Paket --}}
            <div class="border border-black rounded-2xl bg-white p-6 space-y-3 text-sm">
                <h2 class="text-sm font-bold uppercase border-b border-slate-200 pb-2">Ringkasan Pengiriman</h2>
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
                                    <option value="{{ $k->id }}" @selected(old('kurir_id', $paket->kurir_id) == $k->id)>
                                        {{ $k->kode }} - {{ $k->nama }} ({{ $k->muatan_aktif_count }}/20 aktif)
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