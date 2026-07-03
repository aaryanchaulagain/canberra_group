@props(['faqs'])

<div class="space-y-3" x-data="{ open: null }">
    @foreach ($faqs as $index => $faq)
        <div class="hl-card !p-0 overflow-hidden">
            <button
                type="button"
                class="w-full flex items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold text-navy-900 hover:bg-slate-50 transition"
                @click="open = open === {{ $index }} ? null : {{ $index }}"
                :aria-expanded="open === {{ $index }}"
            >
                <span>{{ $faq->question }}</span>
                <svg class="w-5 h-5 shrink-0 text-gold-600 transition-transform" :class="{ 'rotate-180': open === {{ $index }} }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="open === {{ $index }}" x-transition x-cloak class="px-5 pb-4 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                {{ $faq->answer }}
            </div>
        </div>
    @endforeach
</div>
