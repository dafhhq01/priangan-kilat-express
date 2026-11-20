<x-layout title="Impor Data Awal">
    <div class="max-w-3xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold mb-2">Impor Data Awal (CSV)</h1>
        <p class="text-sm text-slate-600 mb-6">
            Unggah berkas <code>kurir.csv</code>, <code>pelanggan.csv</code>, dan <code>paket_historis.csv</code>.
        </p>

        @if (session('laporan_impor'))
            @php $laporan = session('laporan_impor'); @endphp
            <div class="m-2 p-4 border-1 border-green-500 text-green-500 mb-6">
                <p class="text-sm font-bold mb-3">Rincian Hasil Impor:</p>
                <div class="grid grid-cols-3 gap-3 text-sm">
                    <div class="p-3 border-1 border-green-500">
                        <span class="block">Kurir Diproses</span>
                        <span class="text-lg font-bold">{{ $laporan['kurir_diproses'] }}</span>
                    </div>
                    <div class="p-3 border-1 border-green-500">
                        <span class="block">Pelanggan Diproses</span>
                        <span class="text-lg font-bold">{{ $laporan['pelanggan_diproses'] }}</span>
                    </div>
                    <div class="p-3 border-1 border-green-500">
                        <span class="block">Paket Tersimpan</span>
                        <span class="text-lg font-bold">{{ $laporan['paket_tersimpan'] }}</span>
                    </div>
                    <div class="p-3 border-1 border-green-500">
                        <span class="block">Duplikat Dilewati</span>
                        <span class="text-lg font-bold">{{ $laporan['duplikat_dilewati'] }}</span>
                    </div>
                    <div class="p-3 border-1 border-green-500">
                        <span class="block">Perlu Verifikasi Berat</span>
                        <span class="text-lg font-bold">{{ $laporan['perlu_verifikasi'] }}</span>
                    </div>
                    <div class="p-3 border-1 border-green-500">
                        <span class="block">Kurir Dikosongkan</span>
                        <span class="text-lg font-bold">{{ $laporan['kurir_dikosongkan'] }}</span>
                    </div>
                    @if (!empty($laporan['zona_manual']))
                        <div class="p-3 border-1 border-green-500">
                            <span class="block">Paket Zona Manual</span>
                            <span class="text-lg font-bold">{{ $laporan['zona_manual'] }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <form action="{{ route('admin.impor.store') }}" method="POST" enctype="multipart/form-data"
              class="border border-black rounded-2xl bg-white p-6 space-y-5">
            @csrf

            {{-- Fallback zona manual per-kota jika API wilayah mati / kota belum dikenal --}}
            @php
                $kotaPerluZona = session('kota_perlu_zona', old('zona_kota') ? array_keys(old('zona_kota')) : []);
            @endphp

            @if (! empty($kotaPerluZona))
                <div class="p-5 rounded-2xl border border-1 space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-bold text-black uppercase">
                                Penentuan Zona Manual Per Kota Tujuan
                            </h3>
                            <p class="text-xs text-slate-500 mt-1">
                                Layanan Pusat Wilayah tidak dapat menentukan zona untuk kota tujuan berikut. Silakan tentukan zona masing-masing kota secara terpisah agar perhitungan tarif dan laporan per zona akurat.
                            </p>
                        </div>
                        <span class="text-xs bg-red-500 text-white font-bold px-3 py-1 rounded-full">
                            {{ count($kotaPerluZona) }} Kota Perlu Zona
                        </span>
                    </div>

                    @error('zona_kota')
                        <p class="text-xs text-red-600 font-semibold">{{ $message }}</p>
                    @enderror

                    <div class="bg-white rounded-xl border border-red-500 divide-y divide-slate-200 overflow-hidden">
                        @foreach ($kotaPerluZona as $kota)
                            <div class="p-3 flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <span class="font-bold text-sm text-slate-900 block">{{ $kota }}</span>
                                    <span class="text-[11px] text-slate-500">Pilih zona pengiriman untuk tujuan ini:</span>
                                </div>
                                <div class="w-full sm:w-80">
                                    <select name="zona_kota[{{ $kota }}]" required
                                            class="w-full border border-black rounded-xl px-3 py-2 text-xs bg-white font-medium">
                                        <option value="">Pilih Zona Tujuan</option>
                                        <option value="1" @selected(old("zona_kota.{$kota}") == '1')>Zona 1 — Bandung Raya (Rp8.000/kg)</option>
                                        <option value="2" @selected(old("zona_kota.{$kota}") == '2')>Zona 2 — Jawa Barat Lainnya (Rp12.000/kg)</option>
                                        <option value="3" @selected(old("zona_kota.{$kota}") == '3')>Zona 3 — Luar Jawa Barat (Rp20.000/kg)</option>
                                    </select>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if (session('has_temp_files') || !empty($hasTempFiles))
                        <div class="flex items-center justify-between pt-1 text-xs text-slate-600">
                            <span>Berkas CSV Anda sudah tersimpan sementara. Klik tombol proses di bawah setelah memilih zona.</span>
                            <button type="submit" name="reset_impor" value="1" formnovalidate
                                    class="text-red-600 underline font-semibold hover:text-red-800 ml-2">
                                Batalkan &amp; Unggah Ulang
                            </button>
                        </div>
                    @endif
                </div>
            @endif

            @if (session('has_temp_files') || !empty($hasTempFiles))
                <div class="p-3 rounded-xl border border-1 text-xs text-black">
                    Berkas CSV sebelumnya telah tersimpan di sistem. Anda dapat langsung memilih zona kota di atas dan menekan tombol <strong>Proses Impor CSV</strong>, atau pilih berkas baru di bawah jika ingin mengganti berkas.
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium mb-1">1. Berkas Kurir (<code>kurir.csv</code>)</label>
                <input type="file" name="file_kurir" accept=".csv,text/csv"
                       class="block w-full text-sm border border-black rounded-xl p-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">2. Berkas Pelanggan (<code>pelanggan.csv</code>)</label>
                <input type="file" name="file_pelanggan" accept=".csv,text/csv"
                       class="block w-full text-sm border border-black rounded-xl p-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">3. Berkas Paket Historis (<code>paket_historis.csv</code>)</label>
                <input type="file" name="file_paket" accept=".csv,text/csv"
                       class="block w-full text-sm border border-black rounded-xl p-2">
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="bg-black text-white font-semibold text-sm px-5 py-2.5 rounded-3xl cursor-pointer">
                    Proses Impor CSV
                </button>
            </div>
        </form>
    </div>
</x-layout>