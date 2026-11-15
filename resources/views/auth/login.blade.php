<x-layout title="Login">
    {{-- Login --}}
    <section class="h-screen justify-center content-center">
        
        
        <div class="flex justify-center">
            <div class="border-1 rounded-2xl w-1/3">
                
                {{-- Header --}}
                <div class="flex-row px-10 pt-15 pb-10">
                    <p class="text-3xl font-bold">Akses Staf</p>
                    <p class="text-slate-500">Masukkan kredensial Admin atau Manajer.</p>
                </div>

                {{-- Form --}}
                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="px-10 pb-3">
                        <div class="mb-5">
                            <x-input label="USERNAME / ID AKSES" name="identitas" />
                        </div>
                        <div class="mb-5">
                            <x-input label="KATA SANDI" name="password" type="password" />
                        </div>
                        <button class="bg-black text-white w-full p-3 rounded-4xl">MASUK KE SISTEM</button>
                    </div>

                    <hr class="my-5 border-t border-slate-200 mx-10">

                    <div class="flex-col justify-center pb-15">
                        <p class="text-sm text-center text-slate-500">Akses terbatas. Hubungi IT Support jika lupa kata sandi.</p>
                        <p class="text-xs text-center text-slate-500 mt-3">KORIDOR PRIANGAN. / NODE OPERASIONAL PUSAT</p>
                    </div>

                </form>

            </div>
        </div>

    </section>
</x-layout>