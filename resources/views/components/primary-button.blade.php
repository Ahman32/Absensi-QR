<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn-gradient uppercase tracking-widest text-xs']) }}>
    {{ $slot }}
</button>