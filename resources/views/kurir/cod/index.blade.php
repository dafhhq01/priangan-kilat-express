<x-layout title="Rekap COD Saya">
    <section class="flex justify-center w-full py-10 px-4 min-h-screen">
        <div class="w-5xl space-y-6">

            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold">Rekap COD Saya</h1>
                    <p class="text-sm text-slate-600">Daftar paket COD yang telah Terkirim oleh {{ $kurir->nama }} ({{ $kurir->kode }}).</p>
                </div>
                <a href="{{ route('kurir.tugas.index') }}" class="border border-black px-4 py-2 rounded-3xl text-sm font-semibold">
                    &larr; Kembali ke Tugas Saya
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="border border-black rounded-2xl bg-black p-5">
                    <span class="text-xs uppercase font-semibold text-white block">Total COD Belum Disetor ke Admin</span>
                    <span class="text-2xl font-bold text-white mt-1 block">
                        Rp{{ number_format($totalBelumDisetor, 0, ',', '.') }}
                    </span>
                </div>
                <div class="border border-black rounded-2xl bg-white p-5">
                    <span class="text-xs uppercase font-semibold text-slate-500 block">Total COD Sudah Disetor</span>
                    <span class="text-2xl font-bold text-slate-800 mt-1 block">
                        Rp{{ number_format($totalSudahDisetor, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="border border-black rounded-2xl bg-white overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b border-black text-xs uppercase">
                        <tr>
                            <th class="p-3">No. Resi</th>
                            <th class="p-3">Penerima</th>
                            <th class="p-3">Nilai COD</th>
                            <th class="p-3">Status Setoran</th>
                            <th class="p-3">Waktu Setor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($paketCod as $paket)
                            <tr>
                                <td class="p-3 font-bold">{{ $paket->no_resi }}</td>
                                <td class="p-3">{{ $paket->penerima_nama }} ({{ $paket->kota_tujuan }})</td>
                                <td class="p-3 font-semibold">Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</td>
                                <td class="p-3">
                                    @if ($paket->disetor_at)
                                        <span class="border border-green-500 text-green-500 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                            Sudah Disetor
                                        </span>
                                    @else
                                        <span class="border border-red-500 text-red-500 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                            Belum Disetor
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3 text-xs text-slate-600">{{ $paket->disetor_at ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-slate-500">Belum ada riwayat paket COD terkirim.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </section>
</x-layout>