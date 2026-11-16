<x-layout title="Ganti Password">
    <section class="min-h-screen flex items-center justify-center p-4">

        <div class="w-full max-w-md border border-black rounded-2xl bg-white">

            <div class="px-10 pt-12 pb-6 flex items-start justify-between">
                <div>
                    <p class="text-3xl font-bold">Ganti Password</p>
                    <p class="text-slate-500 text-sm mt-1">
                        Perbarui kata sandi Anda.
                    </p>
                </div>
            </div>

            @if (session('error'))
                <div class="mx-10 mb-4 p-3 rounded-xl border border-1 text-slate-500 text-xs">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" class="px-10 pb-3">
                @csrf
                @method('PUT')

                <x-input label="PASSWORD LAMA" name="password_lama" type="password" class="mb-4"/>
                <x-input label="PASSWORD BARU (MIN. 8 KARAKTER)" name="password" type="password" class="mb-4"/>
                <x-input label="KONFIRMASI PASSWORD BARU" name="password_confirmation" type="password" class="mb-6"/>

                <button type="submit" class="bg-black text-white font-semibold w-full p-3 rounded-4xl">
                    SIMPAN PASSWORD BARU
                </button>
            </form>

            <hr class="my-5 border-t border-slate-200 mx-10">

            <div class="px-10 pb-10">
                <p class="text-xs text-center text-slate-500">KORIDOR PRIANGAN. / KEAMANAN AKUN STAF</p>
            </div>
        </div>

    </section>
</x-layout>