<x-layout title="Input Paket Baru">
    <section class="max-w-3xl mx-auto py-10 px-4">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold">Input Paket Loket</h1>
                <p class="text-sm text-slate-500">Nomor resi dan ongkos kirim dihitung otomatis oleh sistem.</p>
            </div>
            <a href="{{ route('paket.index') }}" class="text-sm underline">Daftar Paket</a>
        </div>

        <form action="{{ route('paket.store') }}" method="POST" class="border border-black rounded-2xl bg-white p-8 space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold mb-1">PENGIRIM (PELANGGAN)</label>
                <select name="pelanggan_id" class="w-full border border-black rounded-xl px-3 py-2.5 text-sm">
                    <option value="">Pilih Pengirim</option>
                    @foreach ($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}" @selected(old('pelanggan_id') == $pelanggan->id)>
                            {{ $pelanggan->nama }} ({{ $pelanggan->telepon }})
                        </option>
                    @endforeach
                </select>
                @error('pelanggan_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="NAMA PENERIMA" name="penerima_nama" :value="old('penerima_nama')" />
                <x-input label="TELEPON PENERIMA" name="penerima_telepon" :value="old('penerima_telepon')" placeholder="0812..." />
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">ALAMAT LENGKAP PENERIMA</label>
                <textarea name="penerima_alamat" rows="2" class="w-full border border-black rounded-xl px-3 py-2 text-sm">{{ old('penerima_alamat') }}</textarea>
                @error('penerima_alamat') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="KOTA / KABUPATEN TUJUAN" name="kota_tujuan" :value="old('kota_tujuan')" placeholder="Contoh: Bandung / Bogor" />
                <x-input label="BERAT AKTUAL (KG)" name="berat_kg" type="number" step="0.01" :value="old('berat_kg')" placeholder="Contoh: 1.5" />
            </div>

            {{-- Dimensi volumetrik opsional (P x L x T / 6000) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-input label="PANJANG (CM) — OPSIONAL" name="panjang_cm" type="number" step="0.1" :value="old('panjang_cm')" placeholder="0" />
                <x-input label="LEBAR (CM) — OPSIONAL" name="lebar_cm" type="number" step="0.1" :value="old('lebar_cm')" placeholder="0" />
                <x-input label="TINGGI (CM) — OPSIONAL" name="tinggi_cm" type="number" step="0.1" :value="old('tinggi_cm')" placeholder="0" />
            </div>

            {{-- API mati atau kota tidak dikenal --}}
            @if (session('perlu_zona_manual') || old('zona_manual'))
                <div class="p-4 rounded-xl border border-1">
                    <label class="block text-xs font-bold text-black mb-1">
                        PILIH ZONA MANUAL (PAKET AKAN DITANDAI ZONA MANUAL)
                    </label>
                    <select name="zona_manual" class="w-full border border-black rounded-xl px-3 py-2 text-sm bg-white">
                        <option value="">Pilih Zona Tarif</option>
                        <option value="1" @selected(old('zona_manual') == '1')>Zona 1 — Bandung Raya</option>
                        <option value="2" @selected(old('zona_manual') == '2')>Zona 2 — Jawa Barat Lainnya</option>
                        <option value="3" @selected(old('zona_manual') == '3')>Zona 3 — Luar Jawa Barat</option>
                    </select>
                    @error('zona_manual') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1">LAYANAN</label>
                    <select name="layanan" class="w-full border border-black rounded-xl px-3 py-2.5 text-sm">
                        <option value="reguler" @selected(old('layanan') === 'reguler')>Reguler</option>
                        <option value="express" @selected(old('layanan') === 'express')>Express (+50%)</option>
                    </select>
                </div>

                <x-input label="NILAI COD (RP) — ISI 0 JIKA NON-COD" name="nilai_cod" type="number" :value="old('nilai_cod', 0)" />
            </div>

            {{-- Asuransi opsional 0,5% dari nilai barang --}}
            <div class="p-4 rounded-xl border border-slate-300 space-y-3">
                <label class="flex items-center gap-2 text-xs font-bold cursor-pointer">
                    <input type="checkbox" name="pakai_asuransi" value="1" @checked(old('pakai_asuransi')) class="rounded border-black">
                    <span>TAMBAH ASURANSI PENGIRIMAN (0,5% DARI NILAI BARANG)</span>
                </label>
                <x-input label="NILAI BARANG (RP) — WAJIB DIISI JIKA PAKAI ASURANSI" name="nilai_barang" type="number" :value="old('nilai_barang', 0)" />
            </div>

            <button type="submit" class="w-full bg-black hover:bg-neutral-800 text-white font-semibold py-3 rounded-4xl cursor-pointer transition mt-2">
                SIMPAN PAKET & CETAK RESI
            </button>
        </form>
    </section>
</x-layout>