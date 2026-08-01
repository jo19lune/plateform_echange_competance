@extends('layouts.app')

@section('titre', 'Administration')

@section('contenu')
<div class="mb-8 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Administration</h1>
        <p class="mt-1 text-sm text-slate-600">Tableau de bord de supervision de la plateforme.</p>
    </div>
    <nav class="flex flex-wrap gap-2 text-sm font-medium">
        <a href="{{ route('admin.categories.index') }}" class="rounded-xl bg-white px-4 py-2 text-slate-600 ring-1 ring-slate-200 transition hover:text-indigo-700">Catégories</a>
        <a href="{{ route('admin.utilisateurs.index') }}" class="rounded-xl bg-white px-4 py-2 text-slate-600 ring-1 ring-slate-200 transition hover:text-indigo-700">Utilisateurs</a>
        <a href="{{ route('admin.avis.index') }}" class="rounded-xl bg-white px-4 py-2 text-slate-600 ring-1 ring-slate-200 transition hover:text-indigo-700">Avis signalés</a>
    </nav>
</div>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Membres</p>
        <p class="mt-1 text-3xl font-bold text-slate-900">{{ $nbUtilisateurs }}</p>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Compétences publiées</p>
        <p class="mt-1 text-3xl font-bold text-slate-900">{{ $nbCompetences }}</p>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Demandes d'échange</p>
        <p class="mt-1 text-3xl font-bold text-slate-900">{{ $nbEchanges }}</p>
    </div>
    <a href="{{ route('admin.avis.index') }}" class="rounded-2xl border p-5 shadow-sm transition {{ $nbAvisSignales > 0 ? 'border-amber-200 bg-amber-50 hover:bg-amber-100' : 'border-slate-200 bg-white hover:border-amber-300' }}">
        <p class="text-xs font-semibold uppercase tracking-wide {{ $nbAvisSignales > 0 ? 'text-amber-700' : 'text-slate-500' }}">Avis signalés</p>
        <p class="mt-1 text-3xl font-bold {{ $nbAvisSignales > 0 ? 'text-amber-700' : 'text-slate-900' }}">{{ $nbAvisSignales }}</p>
    </a>
</div>

<div class="mt-8 grid gap-8 lg:grid-cols-2">
    <section>
        <h2 class="mb-4 text-lg font-bold text-slate-900">Derniers inscrits</h2>
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <ul class="divide-y divide-slate-100">
                @foreach ($derniersInscrits as $utilisateur)
                    <li class="flex items-center justify-between gap-3 px-5 py-3">
                        <a href="{{ route('profils.afficher', $utilisateur) }}" class="flex items-center gap-3">
                            <x-avatar :utilisateur="$utilisateur" class="h-9 w-9" />
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $utilisateur->nom }}</p>
                                <p class="text-xs text-slate-500">{{ $utilisateur->email }}</p>
                            </div>
                        </a>
                        <span class="text-xs text-slate-400">{{ $utilisateur->created_at->diffForHumans() }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section>
        <h2 class="mb-4 text-lg font-bold text-slate-900">Catégories les plus actives</h2>
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <ul class="divide-y divide-slate-100">
                @forelse ($categories as $categorie)
                    <li class="flex items-center justify-between px-5 py-3">
                        <span class="text-sm font-semibold text-slate-800">{{ $categorie->nom }}</span>
                        <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700">{{ $categorie->competences_count }} compétence{{ $categorie->competences_count > 1 ? 's' : '' }}</span>
                    </li>
                @empty
                    <li class="px-5 py-4 text-sm text-slate-500">Aucune catégorie.</li>
                @endforelse
            </ul>
        </div>
    </section>
</div>
@endsection
