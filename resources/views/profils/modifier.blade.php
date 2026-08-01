@extends('layouts.app')

@section('titre', 'Mon profil')

@section('contenu')
<div class="mx-auto max-w-2xl">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Mon profil</h1>
        <p class="mt-1 text-sm text-slate-600">Mettez à jour vos informations personnelles.</p>
    </div>

    <form method="POST" action="{{ route('profils.mettre-a-jour') }}" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @method('PUT')

        <div class="flex items-center gap-4">
            <x-avatar :utilisateur="$utilisateur" class="h-16 w-16" />
            <div>
                <label for="avatar" class="cursor-pointer rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
                    Changer la photo
                </label>
                <input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="hidden">
            </div>
        </div>
        @error('avatar') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror

        <div>
            <label for="nom" class="mb-1.5 block text-sm font-semibold text-slate-700">Nom complet</label>
            <input id="nom" type="text" name="nom" value="{{ old('nom', $utilisateur->nom) }}" required
                   class="w-full rounded-xl border {{ $errors->has('nom') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            @error('nom') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="localisation" class="mb-1.5 block text-sm font-semibold text-slate-700">Localisation</label>
            <input id="localisation" type="text" name="localisation" value="{{ old('localisation', $utilisateur->localisation) }}" placeholder="Ex. Lyon, France"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="bio" class="mb-1.5 block text-sm font-semibold text-slate-700">Présentation</label>
            <textarea id="bio" name="bio" rows="4" maxlength="1000"
                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('bio', $utilisateur->bio) }}</textarea>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
            <h2 class="mb-4 text-sm font-bold text-slate-800">Changer de mot de passe</h2>
            <p class="mb-4 text-xs text-slate-500">Laissez vide si vous ne souhaitez pas le modifier.</p>
            <div class="space-y-4">
                <div>
                    <label for="mot_de_passe_actuel" class="mb-1.5 block text-sm font-semibold text-slate-700">Mot de passe actuel</label>
                    <input id="mot_de_passe_actuel" type="password" name="mot_de_passe_actuel"
                           class="w-full rounded-xl border {{ $errors->has('mot_de_passe_actuel') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    @error('mot_de_passe_actuel') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nouveau_mot_de_passe" class="mb-1.5 block text-sm font-semibold text-slate-700">Nouveau mot de passe</label>
                        <input id="nouveau_mot_de_passe" type="password" name="nouveau_mot_de_passe"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    </div>
                    <div>
                        <label for="nouveau_mot_de_passe_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">Confirmation</label>
                        <input id="nouveau_mot_de_passe_confirmation" type="password" name="nouveau_mot_de_passe_confirmation"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    </div>
                </div>
                @error('nouveau_mot_de_passe') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 sm:w-auto sm:px-8">
                Enregistrer les modifications
            </button>
            <a href="{{ route('profils.afficher', $utilisateur) }}"
               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-center text-sm font-semibold text-slate-600 transition hover:border-slate-400 hover:text-slate-800 sm:w-auto sm:px-8">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
