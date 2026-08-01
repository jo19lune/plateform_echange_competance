@props(['niveau'])

@php
    $styles = [
        'debutant' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'intermediaire' => 'bg-sky-50 text-sky-700 border-sky-200',
        'avance' => 'bg-amber-50 text-amber-700 border-amber-200',
        'expert' => 'bg-violet-50 text-violet-700 border-violet-200',
    ];
    $libelles = [
        'debutant' => 'Débutant',
        'intermediaire' => 'Intermédiaire',
        'avance' => 'Avancé',
        'expert' => 'Expert',
    ];
@endphp

<span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $styles[$niveau] ?? $styles['debutant'] }}">{{ $libelles[$niveau] ?? $niveau }}</span>
