<x-layout title="Tambah Kurir Baru">
    <section class="max-w-xl mx-auto py-10 px-4 space-y-6">
        <div>
            <a href="{{ route('admin.kurir.index') }}" class="text-sm underline">&larr; Kembali ke Manajemen Kurir</a>
            <h1 class="text-2xl font-bold mt-1">Tambah Kurir &amp; Akun Login</h1>
        </div>

        <form action="{{ route('admin.kurir.store') }}" method="POST" class="border border-black rounded-2xl bg-white p-6 space-y-4 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Kode Kurir</label>
                <input type="text" name="kode" value="{{ old('kode', $kodeBerikutnya) }}" required class="w-full border border-black rounded-xl px-3 py-2 uppercase font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Lengkap Kurir</label>
                <input type="text" name="nama" value="{{ old('nama') }}" required class="w-full border border-black rounded-xl px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nomor Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon') }}" placeholder="081234567890" required class="w-full border border-black rounded-xl px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Email (Opsional)</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="kurir@gmail.com" class="w-full border border-black rounded-xl px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Password Sementara (Kosongkan untuk default: password)</label>
                <input type="text" name="password_sementara" value="{{ old('password_sementara') }}" placeholder="Minimal 8 karakter" class="w-full border border-black rounded-xl px-3 py-2">
                <p class="text-xs text-slate-500 mt-1">Kurir akan diminta mengganti password ini saat pertama kali login.</p>
            </div>

            <button type="submit" class="w-full bg-black text-white font-semibold py-2.5 rounded-3xl cursor-pointer">
                Simpan Kurir &amp; Buat Akun
            </button>
        </form>
    </section>
</x-layout>