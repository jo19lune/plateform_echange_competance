@extends('layouts.app')

@section('titre', 'Réinitialiser mon mot de passe')

@section('contenu')
<div class="mx-auto max-w-md">
    <div class="mb-8 text-center">
        <h1 class="text-2xl font-bold text-slate-900">Nouveau mot de passe</h1>
        <p class="mt-2 text-sm text-slate-600">Choisissez un nouveau mot de passe (8 caractères minimum).</p>
    </div>

    <form method="POST" action="{{ route('mot-de-passe.reinitialiser.envoyer') }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Adresse e-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-xl border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="mot_de_passe" class="mb-1.5 block text-sm font-semibold text-slate-700">Nouveau mot de passe</label>
            <input id="mot_de_passe" type="password" name="mot_de_passe" required
                   class="w-full rounded-xl border {{ $errors->has('mot_de_passe') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            @error('mot_de_passe') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="mot_de_passe_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">Confirmation</label>
            <input id="mot_de_passe_confirmation" type="password" name="mot_de_passe_confirmation" required
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
            Réinitialiser mon mot de passe
        </button>
    </form>
</div>
@endsection
