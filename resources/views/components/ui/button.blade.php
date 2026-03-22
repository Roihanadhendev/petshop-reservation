@props([
    'variant' => 'primary', // 'primary', 'secondary', 'danger'
    'type' => 'button',
])

@php
$baseClasses = 'w-full md:w-auto inline-flex items-center justify-center rounded-xl py-4 px-6 text-base font-semibold shadow-sm transition-transform active:scale-95 disabled:opacity-50 disabled:pointer-events-none';

$variants = [
    'primary' => 'bg-primary-600 text-white hover:bg-primary-700',
    'secondary' => 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50',
    'danger' => 'bg-red-600 text-white hover:bg-red-700',
];

$classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
