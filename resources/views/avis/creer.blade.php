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
            <div class="flex gap-2">
                @for ($i = 1; $i <= 5; $i++)
                    <label class="cursor-pointer">
                        <input type="radio" name="note" value="{{ $i }}" class="peer sr-only" @required(true)>
                        <svg class="h-9 w-9 fill-slate-200 transition peer-checked:fill-amber-400 hover:fill-amber-300" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.447a1 1 0 00-.363 1.118l1.286 3.958c.3.922-.755 1.688-1.539 1.118l-3.367-2.447a1 1 0 00-1.175 0l-3.367 2.447c-.783.57-1.838-.196-1.539-1.118l1.286-3.958a1 1 0 00-.363-1.118L2.063 9.385c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.958z" />
                        </svg>
                    </label>
                @endfor
            </div>
            @error('note') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="commentaire" class="mb-1.5 block text-sm font-semibold text-slate-700">Commentaire <span class="font-normal text-slate-400">(facultatif)</span></label>
            <textarea id="commentaire" name="commentaire" rows="4" maxlength="1000" placeholder="Partagez votre expérience d'échange…"
                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('commentaire') }}</textarea>
            @error('commentaire') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
            Publier mon évaluation
        </button>
    </form>
</div>
@endsection
