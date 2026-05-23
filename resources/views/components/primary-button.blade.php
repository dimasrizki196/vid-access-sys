<button
    {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-6 py-3 bg-black border border-transparent rounded-full font-bold text-xs text-white uppercase tracking-widest hover:bg-gray-800 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
