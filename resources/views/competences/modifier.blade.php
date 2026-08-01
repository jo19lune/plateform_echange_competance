@extends('layouts.app')

@section('titre', 'Modifier la compétence')

@section('contenu')
<div class="mx-auto max-w-2xl">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Modifier la compétence</h1>
        <p class="mt-1 text-sm text-slate-600">Mettez à jour les informations de « {{ $competence->titre }} ».</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @include('competences.form', ['competence' => $competence, 'categories' => $categories])
    </div>
</div>
@endsection
