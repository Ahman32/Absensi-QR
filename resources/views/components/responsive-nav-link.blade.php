@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 rounded-xl text-start text-base font-semibold text-white bg-gradient-to-r from-indigo-600 to-fuchsia-600 shadow-md shadow-indigo-500/25 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 rounded-xl text-start text-base font-medium text-gray-600 hover:text-gray-900 hover:bg-white/60 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>