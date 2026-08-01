@extends('layouts.app')

@section('titre', 'Publier une compétence')

@section('contenu')
<div class="mx-auto max-w-2xl">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Publier une compétence</h1>
        <p class="mt-1 text-sm text-slate-600">Indiquez ce que vous proposez à la communauté ou ce que vous souhaitez apprendre.</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @include('competences.form', ['categories' => $categories])
    </div>
</div>
@endsection
