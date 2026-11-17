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
                </div>
            </div>
        @endif

        <form action="{{ route('admin.impor.store') }}" method="POST" enctype="multipart/form-data"
              class="border border-black rounded-2xl bg-white p-6 space-y-5">
            @csrf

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