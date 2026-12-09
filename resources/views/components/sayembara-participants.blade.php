@props([
    'sayembara',
    'variant' => 'dosen',
])

@php
    $participants = $sayembara->submittedParticipants();
    $count = $participants->count();
    $avatarColors = [
        'bg-emerald-700 text-white',
        'bg-amber-800 text-white',
        'bg-emerald-900 text-white',
        'bg-stone-700 text-white',
    ];
@endphp

<div class="inline-flex items-center gap-2.5">
    @if ($count > 0)
        @if ($variant === 'kajur')
            <div class="flex -space-x-2 overflow-hidden py-0.5">
                @foreach ($participants->take(4) as $index => $participant)
                    @php
                        $colorClass = $avatarColors[$index % count($avatarColors)];
                        $initials = $participant->initials();
                    @endphp
                    <span
                        class="inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-bold ring-2 ring-[#FDFCFA] shadow-2xs {{ $colorClass }}"
                        title="{{ $participant->name }} ({{ $participant->nidn ? 'NIDN: ' . $participant->nidn : 'Dosen' }})"
                    >
                        {{ $initials }}
                    </span>
                @endforeach

                @if ($count > 4)
                    <span
                        class="inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-semibold bg-[#E6E2D8] text-stone-800 ring-2 ring-[#FDFCFA] shadow-2xs"
                        title="{{ $count - 4 }} Dosen lainnya: {{ $participants->skip(4)->pluck('name')->implode(', ') }}"
                    >
                        +{{ $count - 4 }}
                    </span>
                @endif
            </div>
        @endif

        <span class="text-xs font-medium text-emerald-900">
            <strong class="font-bold text-emerald-800">{{ $count }} Dosen</strong> telah mengajukan modul
        </span>
    @else
        @if ($variant === 'kajur')
            <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-900 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-full">
                <svg class="w-3.5 h-3.5 text-amber-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>Belum ada usulan diajukan</span>
                @if ($sayembara->end_date && $sayembara->status === 'open' && now()->diffInDays($sayembara->end_date, false) <= 3)
                    <span class="text-xs font-bold text-rose-800 bg-rose-100 px-1.5 py-0.5 rounded">Mendesak</span>
                @endif
            </div>
        @else
            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-800 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-full">
                <svg class="w-3.5 h-3.5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span>Jadilah dosen pertama yang mengajukan modul ini</span>
            </span>
        @endif
    @endif
</div>
