@props(['note' => null, 'taille' => 'h-4 w-4'])

@if ($note === null)
    <span class="text-xs text-slate-400">Aucun avis</span>
@else
    <span class="inline-flex items-center gap-1">
        <span class="flex text-amber-400">
            @for ($i = 1; $i <= 5; $i++)
                <svg class="{{ $taille }} {{ $i <= round($note) ? 'fill-amber-400' : 'fill-slate-200' }}" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.447a1 1 0 00-.363 1.118l1.286 3.958c.3.922-.755 1.688-1.539 1.118l-3.367-2.447a1 1 0 00-1.175 0l-3.367 2.447c-.783.57-1.838-.196-1.539-1.118l1.286-3.958a1 1 0 00-.363-1.118L2.063 9.385c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.958z" />
                </svg>
            @endfor
        </span>
        <span class="text-sm font-semibold text-slate-700">{{ number_format($note, 1, ',', ' ') }}/5</span>
    </span>
@endif
