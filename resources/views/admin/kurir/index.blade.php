<x-layout title="Manajemen Kurir">
    <section class="max-w-6xl mx-auto py-10 px-4 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">Manajemen Kurir &amp; Akun Login</h1>
                <p class="text-sm text-slate-500">Kelola profil kurir, status aktif, kapasitas muatan, serta reset password sementara.</p>
            </div>
            <a href="{{ route('admin.kurir.create') }}" class="bg-black text-white text-sm font-semibold px-5 py-2.5 rounded-3xl">
                + Tambah Kurir Baru
            </a>
        </div>

        <div class="border border-black rounded-2xl bg-white overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-black text-xs uppercase">
                    <tr>
                        <th class="p-3">Kode</th>
                        <th class="p-3">Nama &amp; Telepon</th>
                        <th class="p-3">Email Login</th>
                        <th class="p-3 text-center">Muatan Aktif</th>
                        <th class="p-3 text-center">Status</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($kurirs as $k)
                        <tr>
                            <td class="p-3 font-bold">{{ $k->kode }}</td>
                            <td class="p-3">
                                <span class="font-semibold">{{ $k->nama }}</span>
                                <span class="block font-mono text-xs text-slate-500">{{ $k->telepon }}</span>
                            </td>
                            <td class="p-3 text-xs">
                                {{ $k->user->email ?? '-' }}
                                @if ($k->user?->wajib_ganti_password)
                                    <span class="block text-[10px] text-red-500 font-semibold">Wajib ganti password</span>
                                @endif
                            </td>
                            <td class="p-3 text-center font-semibold">
                                {{ $k->muatan_aktif_count }} / {{ $k->batas_paket ?: 20 }}
                            </td>
                            <td class="p-3 text-center">
                                @if ($k->aktif)
                                    <span class="border border-green-500 text-green-500 px-2.5 py-0.5 rounded-full text-xs font-semibold">Aktif</span>
                                @else
                                    <span class="border border-red-500 text-red-500 px-2.5 py-0.5 rounded-full text-xs font-semibold">Nonaktif</span>
                                @endif
                            </td>
                            <td class="p-3 text-right">
                                <div class="inline-flex flex-wrap justify-end gap-1.5">
                                    <a href="{{ route('admin.kurir.edit', $k->id) }}" class="border border-black text-xs font-semibold px-3 py-1 rounded-2xl">
                                        Ubah
                                    </a>

                                    <form action="{{ route('admin.kurir.reset-password', $k->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="border border-black text-xs font-semibold px-3 py-1 rounded-2xl cursor-pointer">
                                            Reset Password
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.kurir.toggle-status', $k->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="{{ $k->aktif ? 'border border-red-500 text-red-500' : 'bg-black text-white' }} text-xs font-semibold px-3 py-1 rounded-2xl cursor-pointer">
                                            {{ $k->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-slate-500">Belum ada data kurir.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layout>