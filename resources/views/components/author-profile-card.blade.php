@props([
    'module',
])

@php
    $author = $module->authorUser;
    $userRole = auth()->user()?->role;
    $isKajurOrAdmin = in_array($userRole, ['kajur', 'super_admin'], true);
    $isReviewable = $userRole === 'kajur' && $module->status === 'waiting_review';
    $avatarColors = ['bg-emerald-700', 'bg-amber-800', 'bg-emerald-900', 'bg-stone-700'];
    $colorClass = $avatarColors[($author?->id ?? 0) % count($avatarColors)];
@endphp

@if ($isKajurOrAdmin && in_array($module->status, ['waiting_review', 'approved', 'revision']))
    <div class="bg-[#FDFCFA] rounded-2xl border border-[#E6E2D8] shadow-xs overflow-hidden mb-6" x-data="{ showRevisionForm: false }">
        <div class="flex flex-col md:flex-row md:items-start gap-5 p-5">
            <div class="flex items-center gap-4 min-w-0 flex-1">
                <div class="w-14 h-14 rounded-xl {{ $colorClass }} text-white flex items-center justify-center text-xl font-bold shrink-0 shadow-xs">
                    {{ $author?->initials() ?? '?' }}
                </div>

                <div class="min-w-0">
                    <h3 class="text-base font-bold text-stone-900 truncate">
                        {{ $author?->name ?? 'Penyusun Tidak Diketahui' }}
                    </h3>
                    @if ($author?->nidn)
                        <p class="text-xs text-stone-600 font-medium mt-0.5">
                            <span>NIDN:</span> {{ $author->nidn }}
                        </p>
                    @endif
                    @if ($author?->department)
                        <p class="text-xs text-emerald-800 font-semibold mt-0.5">
                            {{ $author->department->name }}
                        </p>
                    @endif
                    <p class="text-xs text-stone-600 mt-1">
                        Diajukan pada: <strong class="text-stone-800">{{ $module->updated_at->format('d M Y, H:i') }} WIB</strong>
                    </p>
                </div>
            </div>

            <div class="flex flex-col items-end gap-2.5 shrink-0">
                @if ($module->status === 'waiting_review')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200">
                        Menunggu Evaluasi
                    </span>
                @elseif ($module->status === 'approved')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Disetujui (ACC)
                    </span>
                @elseif ($module->status === 'revision')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Dikembalikan untuk Revisi
                    </span>
                @endif

                @if ($isReviewable)
                    <div class="flex flex-wrap items-center gap-2">
                        <form method="POST" action="{{ route('kajur.modules.approve', $module) }}"
                              onsubmit="return confirm('Setujui modul ini? Status berubah menjadi disetujui dan modul dapat diakses.');">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-4 py-2 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-xs font-semibold rounded-xl shadow-xs transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>ACC / Terima Modul</span>
                            </button>
                        </form>

                        <button type="button"
                                @click="showRevisionForm = !showRevisionForm"
                                :aria-expanded="showRevisionForm ? 'true' : 'false'"
                                class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-4 py-2 bg-amber-50 hover:bg-amber-100 border border-amber-300 text-amber-900 text-xs font-semibold rounded-xl transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                            </svg>
                            <span>Kembalikan (Revisi)</span>
                        </button>
                    </div>
                @endif
            </div>
        </div>

        @if ($module->status === 'revision' && $module->kajur_notes)
            <div class="mx-5 mb-5 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                <p class="text-xs font-bold text-amber-900 mb-1">Catatan Revisi dari Kajur</p>
                <p class="text-sm text-amber-900 leading-relaxed">{{ $module->kajur_notes }}</p>
            </div>
        @endif

        @if ($isReviewable)
            <div x-show="showRevisionForm" x-transition class="border-t border-[#E6E2D8] bg-[#F4F1EA]/60 px-5 py-4">
                <form method="POST" action="{{ route('kajur.modules.reject', $module) }}">
                    @csrf
                    <label for="kajur_notes_{{ $module->id }}" class="block text-xs font-semibold text-stone-700 mb-2">
                        Catatan Perbaikan untuk Dosen <span class="text-rose-700">*</span>
                    </label>
                    <textarea name="kajur_notes"
                              id="kajur_notes_{{ $module->id }}"
                              rows="3"
                              required
                              placeholder="Tuliskan catatan revisi secara spesifik agar dosen dapat memperbaiki modul dengan tepat..."
                              class="w-full text-sm rounded-xl border-[#D8D2C5] bg-[#FDFCFA] text-stone-900 focus:border-emerald-700 focus:ring-emerald-700 py-2.5 px-3.5 placeholder:text-stone-600"></textarea>
                    <div class="flex justify-end gap-2 mt-3">
                        <button type="button" @click="showRevisionForm = false"
                                class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 text-xs font-semibold text-stone-700 hover:bg-[#E6E2D8] rounded-xl transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 bg-amber-800 hover:bg-amber-900 text-white font-semibold text-xs rounded-xl shadow-xs transition-colors">
                            Kirim Catatan &amp; Kembalikan Modul
                        </button>
                    </div>
                </form>
            </div>
        @endif

        @if ($isReviewable && $module->sayembara_id && !$module->is_master && $module->sayembara?->canApproveMaster())
            <div class="border-t border-[#E6E2D8] px-5 py-3 bg-amber-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p class="text-xs text-stone-800">
                    <strong>Sayembara:</strong> {{ $module->sayembara?->title ?? '-' }}.
                    Modul ini dapat ditetapkan langsung sebagai <strong>Master Modul Resmi</strong> untuk mata kuliah terkait.
                </p>
                <form method="POST" action="{{ route('sayembaras.approve-master', [$module->sayembara_id, $module]) }}"
                      onsubmit="return confirm('Tetapkan sebagai MASTER MODUL? Semua kelas mata kuliah ini otomatis menggunakan modul ini.');">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center justify-center min-h-[44px] gap-1.5 px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-xl shadow-xs transition-colors whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>ACC &amp; Tetapkan Master</span>
                    </button>
                </form>
            </div>
        @endif
    </div>
@endif
