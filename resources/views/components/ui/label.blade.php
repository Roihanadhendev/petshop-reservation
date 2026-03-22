@props([
    'for' => null,
    'value' => null,
])

<label {{ $for ? 'for='.$for : '' }} {{ $attributes->merge(['class' => 'block mb-2 text-xs font-semibold tracking-widest uppercase text-slate-500']) }}>
    {{ $value ?? $slot }}
</label>
