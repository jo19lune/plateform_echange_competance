@extends('layouts.app')

@section('titre', 'Connexion')

@section('contenu')
<div class="mx-auto max-w-md">
    <div class="mb-8 text-center">
        <h1 class="text-2xl font-bold text-slate-900">Bon retour parmi nous</h1>
        <p class="mt-2 text-sm text-slate-600">Connectez-vous pour retrouver vos échanges et vos compétences.</p>
    </div>

    <form method="POST" action="{{ route('connexion') }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @csrf

        @if (session('succes'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('succes') }}</div>
        @endif

        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Adresse e-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-xl border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <label for="mot_de_passe" class="block text-sm font-semibold text-slate-700">Mot de passe</label>
                <a href="{{ route('mot-de-passe.demander') }}" class="text-xs font-medium text-indigo-600 hover:underline">Mot de passe oublié ?</a>
            </div>
            <input id="mot_de_passe" type="password" name="mot_de_passe" required
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="se_souvenir" value="1" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
            Se souvenir de moi
        </label>

        <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
            Se connecter
        </button>

        <p class="text-center text-sm text-slate-600">
            Pas encore de compte ?
            <a href="{{ route('inscription.formulaire') }}" class="font-semibold text-indigo-700 hover:underline">S'inscrire</a>
        </p>
    </form>
</div>
@endsection
