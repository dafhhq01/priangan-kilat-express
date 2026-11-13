<x-layout title="Cek Resi">
    {{-- Lacak paket --}}
    <section id="lacak-paket" class="h-screen">

        {{-- Header --}}
        <div class="flex-col text-center m-10">
            <h1 class="text-5xl">Lacak Paket Anda</h1>
            <p class="font-light">Pantau posisi dan status logistik pengiriman presisi koridor Jawa Barat secara real-time.</p>
        </div>

        {{-- Input resi --}}
        <div class="flex justify-center">
            <div class="rounded-xl border-1 p-6 w-1/2 flex">
                <div class="w-full">
                    <x-input name="cek-paket" placeholder="Masukan Resi" />
                </div>
                <button class="ml-2 bg-black text-white rounded-3xl px-5 py-2 w-1/4">Cek Resi</button>
            </div>
        </div>

        {{-- Informasi kontainer --}}
        <div class="flex justify-center mt-10">
            <div class="border-1 rounded-2xl w-2/3 pt-5 pb-10">

                {{-- Informasi paket --}}
                <div class="border-b py-3 mx-8 flex justify-between items-center">
                    <span class="uppercase justify-center flex">
                        <span class="mr-10 text-2xl font-light">PKE-261111-0001</span>
                        <span class="text-sm bg-black rounded-3xl px-5 py-2 text-white">Dikirim</span>
                    </span>
                    <span class="uppercase font-extralight">Status aktif</span>
                </div>
                <div class="mx-8 py-3 flex justify-between items-center">
                    <div class="flex justify-between w-full text-sm">
                        <span>
                            <span class="text-slate-500">PENERIMA:</span>
                            <span>0812789***</span>
                        </span>
                        <span>
                            <span class="text-slate-500">LAYANAN:</span>
                            <span>Express</span>
                        </span>
                    </div>
                </div>

                {{-- Informasi status --}}
                <div>
                    <div class="border-t border-slate-300 mx-8 py-3 flex justify-between items-center">
                        <div class="flex w-full text-sm">
                            <span class="flex justify-start">
                                <span class="text-slate-500">11-Nov-2026 14:00 WIB</span>
                            </span>
                            <div class="ml-20 flex-row">
                                <p class="text-lg">Dikirim:</p>
                                <p class="text-slate-500">Paket dibawa kurir menuju alamat</p>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-slate-300 mx-8 py-3 flex justify-between items-center">
                        <div class="flex w-full text-sm">
                            <span class="flex justify-start">
                                <span class="text-slate-500">11-Nov-2026 14:00 WIB</span>
                            </span>
                            <div class="ml-20 flex-row">
                                <p class="text-lg">Dikirim:</p>
                                <p class="text-slate-500">Paket dibawa kurir menuju alamat</p>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-slate-300 mx-8 py-3 flex justify-between items-center">
                        <div class="flex w-full text-sm">
                            <span class="flex justify-start">
                                <span class="text-slate-500">11-Nov-2026 14:00 WIB</span>
                            </span>
                            <div class="ml-20 flex-row">
                                <p class="text-lg">Dikirim:</p>
                                <p class="text-slate-500">Paket dibawa kurir menuju alamat</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </section>
</x-layout>