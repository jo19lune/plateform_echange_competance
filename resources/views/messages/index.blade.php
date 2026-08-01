@extends('layouts.app')

@section('titre', 'Messagerie')

@section('contenu')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900">Messagerie</h1>
    <p class="mt-1 text-sm text-slate-600">Discutez avec vos partenaires d'échange.</p>
</div>

@if ($conversations->isEmpty())
    <p class="rounded-2xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
        Aucune conversation. La messagerie s'ouvre lorsqu'une demande d'échange est acceptée.
    </p>
@else
    <div class="space-y-3">
        @foreach ($conversations as $demande)
            @php $interlocuteur = $demande->interlocuteur(auth()->id()); @endphp
            <a href="{{ route('messages.afficher', $demande) }}" class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-indigo-300 hover:shadow-md">
                <x-avatar :utilisateur="$interlocuteur" class="h-12 w-12" />
                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-semibold text-slate-900">{{ $interlocuteur->nom }}</h2>
                        <span class="text-xs text-slate-400">{{ $demande->updated_at->diffForHumans() }}</span>
                    </div>
                    <p class="truncate text-sm text-slate-600">
                        Échange : « {{ $demande->competence->titre }} »
                        <x-badge-statut :statut="$demande->statut" />
                    </p>
                </div>
                <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
            </a>
        @endforeach
    </div>
@endif
@endsection
