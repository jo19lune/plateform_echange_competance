@extends('layouts.app')

@section('titre', 'Mot de passe oublié')

@section('contenu')
<div class="mx-auto max-w-md">
    <div class="mb-8 text-center">
        <h1 class="text-2xl font-bold text-slate-900">Mot de passe oublié</h1>
        <p class="mt-2 text-sm text-slate-600">Saisissez votre adresse e-mail : nous vous enverrons un lien de réinitialisation.</p>
    </div>

    <form method="POST" action="{{ route('mot-de-passe.envoyer') }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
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

        <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
            Envoyer le lien de réinitialisation
        </button>

        <p class="text-center text-sm text-slate-600">
            <a href="{{ route('connexion.formulaire') }}" class="font-semibold text-indigo-700 hover:underline">Retour à la connexion</a>
        </p>
    </form>
</div>
@endsection
