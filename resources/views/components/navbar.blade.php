<nav class="border-b border-black bg-white">
    <div class="flex justify-between h-[60px] items-center px-10">
        {{-- Semua --}}
        <a class="uppercase font-bold tracking-tight" href="{{ route('beranda') }}">
            Priangan Kilat Express
        </a>

        @guest
            {{-- Publik --}}
            <div class="flex items-center gap-6">
                <a class="text-sm hover:underline" href="{{ route('beranda') }}">Beranda</a>
                <a class="text-sm hover:underline" href="{{ route('beranda') }}">Cek Resi</a>
                <a href="{{ route('login') }}" class="bg-black text-white text-sm rounded-3xl px-5 py-2">
                    Login
                </a>
            </div>
        @endguest

        @auth
            @php
                $peran = is_object(auth()->user()->peran) ? auth()->user()->peran->value : auth()->user()->peran;
            @endphp

            {{-- Navigasi sesuai peran --}}
            <div class="flex items-center justify-center gap-6 text-sm font-medium">
                @if ($peran === 'admin')
                    <a class="hover:underline" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="hover:underline" href="{{ route('paket.index') }}">Daftar Paket</a>
                    <a class="hover:underline" href="{{ route('paket.penugasan') }}">Penugasan Kurir</a>
                    <a class="hover:underline" href="{{ route('paket.setoran-cod') }}">Tindakan</a>
                    <a class="hover:underline" href="{{ route('admin.pelanggan.index') }}">Pelanggan</a>
                    <a class="hover:underline" href="{{ route('admin.kurir.index') }}">Kurir</a>
                    <a class="hover:underline" href="{{ route('admin.tarif.index') }}">Tarif Zona</a>
                    <a class="hover:underline" href="{{ route('paket.create') }}">Input Paket</a>
                    <a class="hover:underline" href="{{ route('admin.impor.index') }}">Impor CSV</a>
                @elseif ($peran === 'manajer')
                    <a class="hover:underline" href="{{ route('manajer.dashboard') }}">Dashboard</a>
                    <a class="hover:underline" href="{{ route('manajer.laporan.index') }}">Laporan</a>
                    <a class="hover:underline" href="{{ route('manajer.tarif.index') }}">Tarif Zona</a>
                    <a class="hover:underline" href="{{ route('manajer.pelanggan.index') }}">Pelanggan</a>
                    <a class="hover:underline" href="{{ route('manajer.kurir.index') }}">Kurir</a>
                @elseif ($peran === 'kurir')
                    <a class="hover:underline" href="{{ route('kurir.tugas.index') }}">Tugas Saya</a>
                    <a class="hover:underline" href="{{ route('kurir.cod.index') }}">COD Saya</a>
                @endif
            </div>

            {{-- Info akun & logout --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('password.edit') }}" class="text-xs underline text-slate-600">
                    Password
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="border border-black text-black hover:bg-slate-100 text-sm rounded-3xl px-4 py-1.5 cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>
        @endauth
    </div>
</nav>