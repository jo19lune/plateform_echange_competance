@props(['competence'])

@php $estProprietaire = auth()->check() && $competence->utilisateur_id === auth()->id(); @endphp

<article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <div class="mb-3 flex items-start justify-between gap-2">
        <a href="{{ route('profils.afficher', $competence->utilisateur) }}" class="flex items-center gap-3">
            <x-avatar :utilisateur="$competence->utilisateur" />
            <div>
                <p class="text-sm font-semibold text-slate-800 hover:text-indigo-700">{{ $competence->utilisateur->nom }}</p>
                <p class="text-xs text-slate-500">
                    @if ($competence->utilisateur->localisation)
                        {{ $competence->utilisateur->localisation }}
                    @else
                        Localisation inconnue
                    @endif
                </p>
            </div>
        </a>
        <x-badge-type :type="$competence->type" />
    </div>

    <h3 class="mb-1 text-base font-bold text-slate-900">{{ $competence->titre }}</h3>
    <p class="mb-4 line-clamp-3 flex-1 text-sm text-slate-600">{{ $competence->description ?: 'Aucune description fournie.' }}</p>

    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('annuaire.categorie', $competence->categorie) }}" class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600 transition hover:bg-slate-200">{{ $competence->categorie->nom }}</a>
        <x-badge-niveau :niveau="$competence->niveau" />
        <div class="ml-auto flex items-center gap-2">
            <x-etoiles :note="$competence->utilisateur->noteMoyenne()" />
        </div>
    </div>

    @if ($estProprietaire)
        <div class="mt-4 flex items-center justify-between rounded-xl bg-indigo-50 px-4 py-2.5">
            <span class="text-sm font-medium text-indigo-700">C'est votre compétence</span>
            <a href="{{ route('competences.mes-competences', $competence->type) }}" class="text-sm font-semibold text-indigo-700 hover:underline">Gérer →</a>
        </div>
    @elseif (auth()->check())
        <details class="group mt-4">
            <summary class="flex cursor-pointer list-none items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                Proposer un échange
                <svg class="h-4 w-4 transition group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </summary>
            <form method="POST" action="{{ route('demandes.stocker') }}" class="mt-3">
                @csrf
                <input type="hidden" name="competence_id" value="{{ $competence->id }}">
                <textarea name="message" rows="2" placeholder="Présentez-vous et expliquez pourquoi vous souhaitez échanger…" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200 {{ $errors->has('message') ? 'border-rose-400' : '' }}" required maxlength="1000"></textarea>
                @error('message') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                <button type="submit" class="mt-2 w-full rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                    Envoyer la demande
                </button>
            </form>
        </details>
        <a href="{{ route('profils.afficher', $competence->utilisateur) }}" class="mt-2 block text-center text-xs font-medium text-slate-500 hover:text-indigo-700">
            Voir le profil de {{ strtok($competence->utilisateur->nom, ' ') }}
        </a>
    @else
        <a href="{{ route('connexion.formulaire') }}" class="mt-4 block rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2 text-center text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100">
            Connectez-vous pour proposer un échange
        </a>
    @endif
</article>
