<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-[#FDFCFA] border border-[#D8D2C5] rounded-xl font-semibold text-sm text-stone-700 shadow-xs hover:bg-[#F4F1EA] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2 disabled:opacity-40 transition-colors duration-150']) }}>
    {{ $slot }}
</button>
