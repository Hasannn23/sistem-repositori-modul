@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'min-h-[44px] border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 focus:border-emerald-700 focus:ring-emerald-700 rounded-xl shadow-2xs placeholder:text-stone-600']) }}>
