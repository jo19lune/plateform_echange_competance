@props(['competence' => null, 'categories'])

@php
    $edition = $competence !== null;
@endphp

<form method="POST" action="{{ $edition ? route('competences.mettre-a-jour', $competence) : route('competences.stocker') }}" class="space-y-5">
    @csrf
    @if ($edition)
        @method('PUT')
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="type" class="mb-1.5 block text-sm font-semibold text-slate-700">Type</label>
            <select id="type" name="type" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="offre" @selected(! $edition ? old('type', 'offre') === 'offre' : $competence->type === 'offre')>Offre — je partage cette compétence</option>
                <option value="besoin" @selected(! $edition ? old('type', 'offre') === 'besoin' : $competence->type === 'besoin')>Besoin — je souhaite l'apprendre</option>
            </select>
            @error('type') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="categorie_id" class="mb-1.5 block text-sm font-semibold text-slate-700">Catégorie</label>
            <select id="categorie_id" name="categorie_id" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Choisir une catégorie…</option>
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie->id }}" @selected(old('categorie_id', $competence->categorie_id ?? '') == $categorie->id)>{{ $categorie->nom }}</option>
                @endforeach
            </select>
            @error('categorie_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="titre" class="mb-1.5 block text-sm font-semibold text-slate-700">Titre</label>
        <input id="titre" type="text" name="titre" value="{{ old('titre', $competence->titre ?? '') }}" placeholder="Ex. Développement web avec Laravel" required maxlength="120"
               class="w-full rounded-xl border {{ $errors->has('titre') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        @error('titre') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="niveau" class="mb-1.5 block text-sm font-semibold text-slate-700">Niveau</label>
        <select id="niveau" name="niveau" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            <option value="debutant" @selected(old('niveau', $competence->niveau ?? '') === 'debutant')>Débutant</option>
            <option value="intermediaire" @selected(old('niveau', $competence->niveau ?? '') === 'intermediaire')>Intermédiaire</option>
            <option value="avance" @selected(old('niveau', $competence->niveau ?? '') === 'avance')>Avancé</option>
            <option value="expert" @selected(old('niveau', $competence->niveau ?? '') === 'expert')>Expert</option>
        </select>
        @error('niveau') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="mb-1.5 block text-sm font-semibold text-slate-700">Description <span class="font-normal text-slate-400">(facultatif)</span></label>
        <textarea id="description" name="description" rows="4" maxlength="1000" placeholder="Précisez le contenu de l'échange, vos disponibilités, les prérequis…"
                  class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('description', $competence->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col gap-3 sm:flex-row">
        <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 sm:w-auto sm:px-8">
            {{ $edition ? 'Enregistrer les modifications' : 'Publier la compétence' }}
        </button>
        <a href="{{ $edition ? route('competences.mes-competences', $competence->type) : route('competences.mes-competences') }}"
           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-center text-sm font-semibold text-slate-600 transition hover:border-slate-400 hover:text-slate-800 sm:w-auto sm:px-8">
            Annuler
        </a>
    </div>
</form>
