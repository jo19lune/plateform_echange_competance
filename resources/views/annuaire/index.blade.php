@extends('layouts.app')

@section('titre', 'Annuaire des compétences')

@section('contenu')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900">Annuaire des compétences</h1>
    <p class="mt-1 text-sm text-slate-600">Recherchez des offres et des besoins parmi tous les membres de la communauté.</p>
</div>

<form method="GET" action="{{ route('annuaire.index') }}" class="mb-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
    <div class="grid gap-4 md:grid-cols-12">
        <div class="md:col-span-4">
            <label for="q" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Recherche</label>
            <input id="q" type="text" name="q" value="{{ $filtres['q'] ?? '' }}" placeholder="Titre, description, membre…"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>
        <div class="md:col-span-2">
            <label for="categorie_id" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Catégorie</label>
            <select id="categorie_id" name="categorie_id" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Toutes</option>
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie->id }}" @selected(($filtres['categorie_id'] ?? '') == $categorie->id)>{{ $categorie->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label for="type" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Type</label>
            <select id="type" name="type" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Tous</option>
                <option value="offre" @selected(($filtres['type'] ?? '') === 'offre')>Offres</option>
                <option value="besoin" @selected(($filtres['type'] ?? '') === 'besoin')>Besoins</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <label for="niveau" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Niveau</label>
            <select id="niveau" name="niveau" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Tous</option>
                <option value="debutant" @selected(($filtres['niveau'] ?? '') === 'debutant')>Débutant</option>
                <option value="intermediaire" @selected(($filtres['niveau'] ?? '') === 'intermediaire')>Intermédiaire</option>
                <option value="avance" @selected(($filtres['niveau'] ?? '') === 'avance')>Avancé</option>
                <option value="expert" @selected(($filtres['niveau'] ?? '') === 'expert')>Expert</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <label for="localisation" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Localisation</label>
            <input id="localisation" type="text" name="localisation" value="{{ $filtres['localisation'] ?? '' }}" placeholder="Ex. Lyon"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>
    </div>
    <div class="mt-4 flex items-center gap-3">
        <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Filtrer</button>
        <a href="{{ route('annuaire.index') }}" class="text-sm font-medium text-slate-500 hover:text-indigo-700">Réinitialiser</a>
    </div>
</form>

@if ($competences->isEmpty())
    <p class="rounded-2xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
        Aucune compétence ne correspond à vos critères.
    </p>
@else
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($competences as $competence)
            <x-carte-competence :competence="$competence" />
        @endforeach
    </div>
    <div class="mt-8">
        {{ $competences->links() }}
    </div>
@endif
@endsection
