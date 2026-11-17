@if (session('error'))
    <div class="m-2 p-4 border-1 border-red-500 text-red-500" role="alert">
        <p class="text-sm">{{ session(('error')) }}</p>
    </div>
@endif

@if (session('success'))
    <div class="m-2 p-4 border-1 border-green-500 text-green-500" role="alert">
        <p class="text-sm">{{ session('success') }}</p>
    </div>
@endif