<nav>
    <div class="flex justify-between h-[60px] items-center border-1">
        <a class="uppercase pl-10" href="/">Priangan kilat express</a>
        <div>
            <a class="pr-3" href="{{ route('beranda') }}">Beranda</a>
            <a class="pr-3" href="">Cek resi</a>
            <a href="{{ route('login') }}" class="mr-10 bg-black text-white rounded-3xl px-5 py-2">Login</a>
            {{-- <button class="mr-10 bg-black text-white rounded-2xl px-5 py-1">Login</button> --}}
        </div>
    </div>
</nav>