@extends('layouts.app')

@section('titre', 'Créer un compte')

@section('contenu')
<div class="mx-auto max-w-xl">
    <div class="mb-8 text-center">
        <h1 class="text-2xl font-bold text-slate-900">Rejoignez la communauté SkillShare</h1>
        <p class="mt-2 text-sm text-slate-600">Présentez vos compétences, exprimez vos besoins et échangez vos savoirs.</p>
    </div>

    <form method="POST" action="{{ route('inscription') }}" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @csrf

        <div>
            <label for="nom" class="mb-1.5 block text-sm font-semibold text-slate-700">Nom complet</label>
            <input id="nom" type="text" name="nom" value="{{ old('nom') }}" required autofocus
                   class="w-full rounded-xl border {{ $errors->has('nom') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            @error('nom') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Adresse e-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded-xl border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="mot_de_passe" class="mb-1.5 block text-sm font-semibold text-slate-700">Mot de passe</label>
                <input id="mot_de_passe" type="password" name="mot_de_passe" required
                       class="w-full rounded-xl border {{ $errors->has('mot_de_passe') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                @error('mot_de_passe') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="mot_de_passe_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">Confirmation</label>
                <input id="mot_de_passe_confirmation" type="password" name="mot_de_passe_confirmation" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            </div>
        </div>

        <div>
            <label for="localisation" class="mb-1.5 block text-sm font-semibold text-slate-700">Localisation <span class="font-normal text-slate-400">(facultatif)</span></label>
            <input id="localisation" type="text" name="localisation" value="{{ old('localisation') }}" placeholder="Ex. Lyon, France"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="bio" class="mb-1.5 block text-sm font-semibold text-slate-700">Présentation <span class="font-normal text-slate-400">(facultatif)</span></label>
            <textarea id="bio" name="bio" rows="3" maxlength="1000"
                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('bio') }}</textarea>
        </div>

        <div>
            <label for="avatar" class="mb-1.5 block text-sm font-semibold text-slate-700">Photo de profil <span class="font-normal text-slate-400">(facultatif, JPEG/PNG/WEBP max 2 Mo)</span></label>
            <input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp"
                   class="block w-full text-sm text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
            @error('avatar') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
            Créer mon compte
        </button>

        <p class="text-center text-sm text-slate-600">
            Déjà membre ?
            <a href="{{ route('connexion.formulaire') }}" class="font-semibold text-indigo-700 hover:underline">Se connecter</a>
        </p>
    </form>
</div>
@endsection
