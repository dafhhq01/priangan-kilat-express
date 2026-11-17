<x-layout title="Ubah Pelanggan">
    <section class="max-w-xl mx-auto py-10 px-4 space-y-6">
        <div>
            <a href="{{ route('admin.pelanggan.index') }}" class="text-sm underline">&larr; Kembali ke Data Pelanggan</a>
            <h1 class="text-2xl font-bold mt-1">Ubah Data Pelanggan</h1>
        </div>

        <form action="{{ route('admin.pelanggan.update', $pelanggan->id) }}" method="POST" class="border border-black rounded-2xl bg-white p-6 space-y-4 text-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $pelanggan->nama) }}" required class="w-full border border-black rounded-xl px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nomor Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon', $pelanggan->telepon) }}" required class="w-full border border-black rounded-xl px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Kota Asal</label>
                <input type="text" name="kota" value="{{ old('kota', $pelanggan->kota) }}" required class="w-full border border-black rounded-xl px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Alamat Lengkap</label>
                <textarea name="alamat" rows="3" required class="w-full border border-black rounded-xl px-3 py-2">{{ old('alamat', $pelanggan->alamat) }}</textarea>
            </div>
            <button type="submit" class="w-full bg-black text-white font-semibold py-2.5 rounded-3xl cursor-pointer">
                Simpan Perubahan
            </button>
        </form>
    </section>
</x-layout>