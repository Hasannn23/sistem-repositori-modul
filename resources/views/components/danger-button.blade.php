<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-rose-700 border border-transparent rounded-xl font-semibold text-sm text-white hover:bg-rose-800 active:bg-rose-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 focus-visible:ring-offset-2 transition-colors duration-150']) }}>
    {{ $slot }}
</button>
