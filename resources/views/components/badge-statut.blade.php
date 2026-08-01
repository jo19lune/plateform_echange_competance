@props(['statut'])

@php
    $styles = [
        'en_attente' => 'bg-amber-50 text-amber-700 border-amber-200',
        'acceptee' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'refusee' => 'bg-rose-50 text-rose-700 border-rose-200',
        'terminee' => 'bg-slate-100 text-slate-600 border-slate-200',
    ];
    $libelles = [
        'en_attente' => 'En attente',
        'acceptee' => 'Acceptée',
        'refusee' => 'Refusée',
        'terminee' => 'Terminée',
    ];
@endphp

<span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $styles[$statut] ?? '' }}">{{ $libelles[$statut] ?? $statut }}</span>
