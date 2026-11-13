@if (session('gagal'))
    <div class="m-2 p-4 border-1 border-red-500 text-red-500" role="alert">
        <p class="text-sm">{{ session(('gagal')) }}</p>
    </div>
@endif

@if (session('berhasil'))
    <div class="m-2 p-4 border-1 border-green-500 text-green-500" role="alert">
        <p class="text-sm">{{ session('berhasil') }}</p>
    </div>
@endif