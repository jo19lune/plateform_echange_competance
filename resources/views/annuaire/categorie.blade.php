@extends('layouts.app')

@section('titre', 'Catégorie '.$categorie->nom)

@section('contenu')
<div class="mb-8">
    <nav class="mb-2 text-sm text-slate-500">
        <a href="{{ route('annuaire.index') }}" class="hover:text-indigo-700">Annuaire</a>
        <span class="mx-1">›</span>
        <span class="font-medium text-slate-700">{{ $categorie->nom }}</span>
    </nav>
    <h1 class="text-2xl font-bold text-slate-900">{{ $categorie->nom }}</h1>
    @if ($categorie->description)
        <p class="mt-1 text-sm text-slate-600">{{ $categorie->description }}</p>
    @endif
</div>

@if ($competences->isEmpty())
    <p class="rounded-2xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
        Aucune compétence dans cette catégorie pour le moment.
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
