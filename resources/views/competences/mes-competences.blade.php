@extends('layouts.app')

@section('titre', 'Mes compétences')

@section('contenu')
<div class="mb-8 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Mes compétences</h1>
        <p class="mt-1 text-sm text-slate-600">Gérez vos offres et vos besoins d'apprentissage.</p>
    </div>
    <a href="{{ route('competences.creer') }}" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
        + Publier une compétence
    </a>
</div>

<div class="mb-6 flex gap-2">
    <a href="{{ route('competences.mes-competences', 'offre') }}"
       class="rounded-xl px-5 py-2.5 text-sm font-semibold transition {{ $typeActif === 'offre' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:text-indigo-700' }}">
        Mes offres
    </a>
    <a href="{{ route('competences.mes-competences', 'besoin') }}"
       class="rounded-xl px-5 py-2.5 text-sm font-semibold transition {{ $typeActif === 'besoin' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:text-indigo-700' }}">
        Mes besoins
    </a>
</div>

@if ($competences->isEmpty())
    <p class="rounded-2xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
        Aucune {{ $typeActif === 'offre' ? 'offre' : 'besoin' }} publiée pour le moment.
    </p>
@else
    <div class="space-y-3">
        @foreach ($competences as $competence)
            <div class="flex flex-wrap items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-semibold text-slate-900">{{ $competence->titre }}</h2>
                        <x-badge-type :type="$competence->type" />
                        <x-badge-niveau :niveau="$competence->niveau" />
                    </div>
                    <p class="mt-1 text-sm text-slate-600">
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">{{ $competence->categorie->nom }}</span>
                        <span class="ml-2 text-xs text-slate-400">Publiée le {{ $competence->created_at->translatedFormat('d M Y') }}</span>
                    </p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('competences.modifier', $competence) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-indigo-300 hover:text-indigo-700">Modifier</a>
                    <form method="POST" action="{{ route('competences.supprimer', $competence) }}" onsubmit="return confirm('Supprimer définitivement cette compétence ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-rose-200 px-4 py-2 text-sm font-medium text-rose-600 transition hover:bg-rose-50">Supprimer</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
