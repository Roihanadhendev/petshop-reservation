@props([
    'disabled' => false,
    'type' => 'text',
    'tag' => 'input'
])

@php
    $classes = 'w-full bg-white border border-slate-300 rounded-xl px-4 py-4 text-base text-slate-900 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 disabled:bg-slate-50 disabled:text-slate-500 disabled:border-slate-200';
@endphp

@if($tag === 'select')
    <select {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </select>
@elseif($tag === 'textarea')
    <textarea {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => $classes]) }}>{{ $slot ?? '' }}</textarea>
@else
    <input 
        {{ $disabled ? 'disabled' : '' }} 
        type="{{ $type }}"
        {{ $attributes->merge(['class' => $classes]) }}
    >
@endif
