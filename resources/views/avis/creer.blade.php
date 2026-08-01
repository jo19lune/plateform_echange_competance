@extends('layouts.app')

@section('titre', 'Évaluer l\'échange')

@section('contenu')
<div class="mx-auto max-w-xl">
    <div class="mb-8 text-center">
        <h1 class="text-2xl font-bold text-slate-900">Évaluer votre échange</h1>
        <p class="mt-2 text-sm text-slate-600">
            L'échange « {{ $demande->competence->titre }} » avec
            <a href="{{ route('profils.afficher', $cible) }}" class="font-semibold text-indigo-700 hover:underline">{{ $cible->nom }}</a>
            est terminé. Partagez votre expérience !
        </p>
    </div>

    <form method="POST" action="{{ route('avis.stocker') }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @csrf
        <input type="hidden" name="demande_echange_id" value="{{ $demande->id }}">

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Note sur 5</label>
            <div class="etoiles-interactives flex justify-center gap-1" id="selection-note" data-note="{{ old('note', 0) }}">
                @for ($i = 1; $i <= 5; $i++)
                    <label class="cursor-pointer p-0.5" data-valeur="{{ $i }}" title="{{ $i }} étoile{{ $i > 1 ? 's' : '' }}">
                        <input type="radio" name="note" value="{{ $i }}" class="sr-only" @required(true) @checked(old('note') == $i)>
                        <svg class="h-9 w-9 fill-slate-200 transition" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.447a1 1 0 00-.363 1.118l1.286 3.958c.3.922-.755 1.688-1.539 1.118l-3.367-2.447a1 1 0 00-1.175 0l-3.367 2.447c-.783.57-1.838-.196-1.539-1.118l1.286-3.958a1 1 0 00-.363-1.118L2.063 9.385c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.958z" />
                        </svg>
                    </label>
                @endfor
            </div>
            @error('note') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <style>
            /* L'étoile la plus à gauche est la note 1, la 5e (à droite) la note 5.
               Remplissage de gauche vers la droite : sélectionner l'étoile i colore les étoiles 1 à i. */
            .etoiles-interactives svg.remplie {
                fill: #fbbf24;
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const conteneur = document.getElementById('selection-note');
                if (! conteneur) {
                    return;
                }
                const etoiles = conteneur.querySelectorAll('label');
                let selection = parseInt(conteneur.dataset.note || '0', 10);

                function colorer(n) {
                    n = Math.max(0, Math.min(5, n));
                    etoiles.forEach(function (label, index) {
                        label.querySelector('svg').classList.toggle('remplie', index < n);
                    });
                }

                etoiles.forEach(function (label) {
                    const valeur = parseInt(label.dataset.valeur, 10);

                    label.addEventListener('mouseenter', function () {
                        colorer(valeur);
                    });

                    label.addEventListener('click', function () {
                        selection = valeur;
                    });
                });

                conteneur.addEventListener('mouseleave', function () {
                    colorer(selection);
                });

                conteneur.querySelectorAll('input').forEach(function (radio) {
                    radio.addEventListener('change', function () {
                        selection = parseInt(radio.value, 10);
                        colorer(selection);
                    });

                    radio.addEventListener('focusin', function () {
                        colorer(parseInt(radio.value, 10));
                    });

                    radio.addEventListener('focusout', function () {
                        colorer(selection);
                    });
                });

                colorer(selection);
            });
        </script>

        <div>
            <label for="commentaire" class="mb-1.5 block text-sm font-semibold text-slate-700">Commentaire <span class="font-normal text-slate-400">(facultatif)</span></label>
            <textarea id="commentaire" name="commentaire" rows="4" maxlength="1000" placeholder="Partagez votre expérience d'échange…"
                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('commentaire') }}</textarea>
            @error('commentaire') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 sm:flex-1">
                Publier mon évaluation
            </button>
            <a href="{{ route('demandes.index') }}"
               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-center text-sm font-semibold text-slate-600 transition hover:border-slate-400 hover:text-slate-800 sm:flex-1">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
