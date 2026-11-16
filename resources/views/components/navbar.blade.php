<nav>
    <div class="flex justify-between h-[60px] items-center border-b border-black">
        <a class="uppercase font-bold pl-10" href="{{ route('beranda') }}">Priangan Kilat Express</a>

        <div class="flex items-center pr-10">
            <a class="pr-5 text-sm hover:underline" href="{{ route('beranda') }}">Beranda</a>
            <a class="pr-5 text-sm hover:underline" href="{{ route('beranda') }}">Cek Resi</a>

            @guest
                <a href="{{ route('login') }}" class="bg-black text-white text-sm rounded-3xl px-5 py-2">
                    Login
                </a>
            @endguest

            @auth
                @php
                    $peran = is_object(auth()->user()->peran) ? auth()->user()->peran->value : auth()->user()->peran;
                    $routeDashboard = match ($peran) {
                        'admin' => route('admin.dashboard'),
                        'manajer' => route('manajer.dashboard'),
                        'kurir' => route('kurir.tugas'),
                        default => url('/'),
                    };
                @endphp

                <a href="{{ $routeDashboard }}" class="bg-black text-white text-sm rounded-3xl px-5 py-2 mr-3">
                    Dashboard
                </a>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="border border-black text-black hover:bg-slate-100 text-sm rounded-3xl px-4 py-2 cursor-pointer">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>