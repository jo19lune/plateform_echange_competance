@props(['type'])

@php
    $estOffre = $type === 'offre';
@endphp

<span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $estOffre ? 'bg-indigo-50 text-indigo-700' : 'bg-rose-50 text-rose-700' }}">
    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
        @if ($estOffre)
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19.5v-15m0 0l-6.75 6.75M12 4.5l6.75 6.75" />
        @else
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m0 0l6.75-6.75M12 19.5l-6.75-6.75" />
        @endif
    </svg>
    {{ $estOffre ? 'Offre' : 'Besoin' }}
</span>
