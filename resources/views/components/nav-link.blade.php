@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center rounded-full px-4 py-1.5 text-sm font-semibold bg-gradient-to-r from-indigo-600 to-fuchsia-600 text-white shadow-md shadow-indigo-500/25 transition duration-200'
            : 'inline-flex items-center rounded-full px-4 py-1.5 text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-white/60 transition duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>