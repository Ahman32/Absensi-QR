<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 rounded-xl border border-white/80 bg-white/60 text-sm font-semibold text-gray-600 backdrop-blur shadow-sm hover:bg-white hover:text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>