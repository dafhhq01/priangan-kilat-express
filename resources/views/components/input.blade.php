@props(['label' => null, 'name', 'type' => 'text', 'value' => ''])


<div>
    @if ($label)
        <label for="{{ $name }}" class="block mb-1 text-sm font-bold">{{ $label }}</label>
    @endif
    <input
        name="{{ $name }}" 
        type="{{ $type }}"
        id="{{ $name }}"
        value="{{ old ($name, $value) }}"
        {{ $attributes->merge ([ 'class' => 'border rounded-4xl p-2 w-full '. ($errors->has($name) ? 'border-red-500' : 'border-black')]) }}
    >
    @error($name)
        <p class= text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>