<x-layout title="403 - Akses Ditolak">
    {{-- 403 error --}}
    <section class="h-screen flex justify-center items-center">
        <div class="w-full max-w-lg border border-black rounded-2xl bg-white p-10 text-center">
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Error 403</p>
            <h1 class="text-3xl font-bold text-slate-900 mt-2">Akses Ditolak</h1>
            <p class="text-sm text-slate-500 mt-3">
                Anda tidak memiliki izin untuk mengakses halaman ini.
            </p>

            <hr class="my-5 border-t border-slate-200">

            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}"
               class="w-full bg-black text-white text-sm font-semibold py-3 px-4 rounded-4xl">
                KEMBALI KE HALAMAN SEBELUMNYA
            </a>
        </div>
    </section>
</x-layout>