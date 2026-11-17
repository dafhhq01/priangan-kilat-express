<x-layout title="Ubah Data Kurir">
    <section class="max-w-xl mx-auto py-10 px-4 space-y-6">
        <div>
            <a href="{{ route('admin.kurir.index') }}" class="text-sm underline">&larr; Kembali ke Manajemen Kurir</a>
            <h1 class="text-2xl font-bold mt-1">Ubah Data Kurir {{ $kurir->kode }}</h1>
        </div>

        <form action="{{ route('admin.kurir.update', $kurir->id) }}" method="POST" class="border border-black rounded-2xl bg-white p-6 space-y-4 text-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Lengkap Kurir</label>
                <input type="text" name="nama" value="{{ old('nama', $kurir->nama) }}" required class="w-full border border-black rounded-xl px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nomor Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon', $kurir->telepon) }}" required class="w-full border border-black rounded-xl px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Email (Opsional)</label>
                <input type="email" name="email" value="{{ old('email', $kurir->user->email ?? '') }}" placeholder="Kosongkan jika tidak ada" class="w-full border border-black rounded-xl px-3 py-2">
            </div>

            @if (! $kurir->user)
                <label class="flex items-center gap-2 p-3 border border-black rounded-xl bg-slate-50 cursor-pointer">
                    <input type="checkbox" name="buat_akun" value="1" class="w-4 h-4 accent-black">
                    <span class="text-xs font-semibold">Buatkan akun login untuk kurir ini (password sementara: <code>password</code>)</span>
                </label>
            @endif

            <button type="submit" class="w-full bg-black text-white font-semibold py-2.5 rounded-3xl cursor-pointer">
                Simpan Perubahan
            </button>
        </form>
    </section>
</x-layout>