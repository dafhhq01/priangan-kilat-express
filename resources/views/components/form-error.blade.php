@if (isset($error) && $errors->any())
    <div class="border-1 border-red-500 text-red-500 p-4 m-2">
        <ul>
            @foreach ($errors->all() as $error)
                <li class="text-sm">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif