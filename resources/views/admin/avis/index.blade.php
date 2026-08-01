@extends('layouts.app')

@section('titre', 'Modération des avis')

@section('contenu')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900">Modération des avis</h1>
    <p class="mt-1 text-sm text-slate-600">Examinez les avis signalés par les membres et modérez les contenus.</p>
</div>

<section>
    <h2 class="mb-4 flex items-center gap-2 text-lg font-bold text-slate-900">
        Avis signalés
        @if ($avisSignales->isNotEmpty())
            <span class="rounded-full bg-rose-100 px-2 py-0.5 text-xs font-bold text-rose-700">{{ $avisSignales->count() }}</span>
        @endif
    </h2>

    @if ($avisSignales->isEmpty())
        <p class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-500">Aucun avis signalé. Tout est calme !</p>
    @else
        <div class="space-y-3">
            @foreach ($avisSignales as $avis)
                <div class="rounded-2xl border border-rose-200 bg-rose-50/50 p-4 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <x-avatar :utilisateur="$avis->auteur" class="h-8 w-8" />
                            <span class="text-sm font-semibold text-slate-800">{{ $avis->auteur->nom }}</span>
                            <span class="text-xs text-slate-400">→ évalué {{ $avis->cible->nom }}</span>
                            <x-etoiles :note="$avis->note" />
                        </div>
                        <div class="flex gap-2">
                            <form method="POST" action="{{ route('admin.avis.conserver', $avis) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="rounded-lg border border-emerald-200 px-3 py-1.5 text-xs font-medium text-emerald-700 hover:bg-emerald-50">Conserver</button>
                            </form>
                            <form method="POST" action="{{ route('admin.avis.masquer', $avis) }}" onsubmit="return confirm('Supprimer cet avis ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">Supprimer</button>
                            </form>
                        </div>
                    </div>
                    @if ($avis->commentaire)
                        <p class="mt-2 rounded-xl bg-white px-3 py-2 text-sm text-slate-700">« {{ $avis->commentaire }} »</p>
                    @endif
                    <p class="mt-2 text-xs text-slate-400">Signalé le {{ $avis->updated_at->translatedFormat('d M Y à H:i') }}</p>
                </div>
            @endforeach
        </div>
    @endif
</section>

<section class="mt-10">
    <h2 class="mb-4 text-lg font-bold text-slate-900">Avis récents</h2>
    @if ($avisRecents->isEmpty())
        <p class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-500">Aucun avis publié pour le moment.</p>
    @else
        <div class="space-y-3">
            @foreach ($avisRecents as $avis)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <x-avatar :utilisateur="$avis->auteur" class="h-8 w-8" />
                            <span class="text-sm font-semibold text-slate-800">{{ $avis->auteur->nom }}</span>
                            <span class="text-xs text-slate-400">→ {{ $avis->cible->nom }}</span>
                            <x-etoiles :note="$avis->note" />
                        </div>
                        <span class="text-xs text-slate-400">{{ $avis->created_at->diffForHumans() }}</span>
                    </div>
                    @if ($avis->commentaire)
                        <p class="mt-2 text-sm text-slate-600">« {{ $avis->commentaire }} »</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
