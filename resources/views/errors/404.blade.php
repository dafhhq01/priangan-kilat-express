<x-layout title="404 - Halaman tidak ditemukan">
    {{-- 404 error --}}
    <section class="h-screen flex justify-center items-center">
        <div class="w-full max-w-lg border border-black rounded-2xl bg-white p-10 text-center">
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Error 404</p>
            <h1 class="text-3xl font-bold text-slate-900 mt-2">Halaman tidak ditemukan</h1>
            <p class="text-sm text-slate-500 mt-3">
                Maaf, halaman atau alamat URL yang Anda tuju tidak tersedia atau telah dipindahkan.
            </p>

            <hr class="my-5 border-t border-slate-200">

            <a href="{{ url('/') }}"
               class="w-full bg-black text-white text-sm font-semibold py-3 px-4 rounded-4xl">
                KEMBALI KE HALAMAN BERANDA
            </a>
        </div>
    </section>
</x-layout>