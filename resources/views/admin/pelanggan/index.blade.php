<x-layout title="Data Pelanggan">
    <section class="max-w-5xl mx-auto py-10 px-4 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">Data Pelanggan</h1>
                <p class="text-sm text-slate-500">Kelola daftar pengirim terdaftar di Priangan Kilat Express.</p>
            </div>
            <a href="{{ route('admin.pelanggan.create') }}" class="bg-black text-white text-sm font-semibold px-5 py-2.5 rounded-3xl">
                + Tambah Pelanggan
            </a>
        </div>

        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama, telepon, atau kota..."
                   class="border border-black rounded-xl px-3 py-2 text-sm w-72">
            <button type="submit" class="bg-black text-white text-sm px-4 py-2 rounded-xl cursor-pointer">Cari</button>
            @if (request('cari'))
                <a href="{{ route('admin.pelanggan.index') }}" class="border border-black text-sm px-4 py-2 rounded-xl">Reset</a>
            @endif
        </form>

        <div class="border border-black rounded-2xl bg-white overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-black text-xs uppercase">
                    <tr>
                        <th class="p-3">Nama Pelanggan</th>
                        <th class="p-3">Telepon</th>
                        <th class="p-3">Alamat &amp; Kota</th>
                        <th class="p-3 text-center">Total Kiriman</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($pelanggans as $p)
                        <tr>
                            <td class="p-3 font-bold">{{ $p->nama }}</td>
                            <td class="p-3 font-mono text-xs">{{ $p->telepon }}</td>
                            <td class="p-3">
                                <span>{{ $p->alamat }}</span>
                                <span class="block text-xs text-slate-500">{{ $p->kota }}</span>
                            </td>
                            <td class="p-3 text-center">{{ $p->paket_count }} paket</td>
                            <td class="p-3 text-right">
                                <a href="{{ route('admin.pelanggan.edit', $p->id) }}" class="border border-black text-xs font-semibold px-3 py-1.5 rounded-2xl">
                                    Ubah
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-slate-500">Data pelanggan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $pelanggans->links() }}</div>
    </section>
</x-layout>