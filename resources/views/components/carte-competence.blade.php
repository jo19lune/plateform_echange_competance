@props(['competence'])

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

    @auth
        @if ($competence->utilisateur_id !== auth()->id())
            <form method="POST" action="{{ route('demandes.stocker') }}" class="mt-4">
                @csrf
                <input type="hidden" name="competence_id" value="{{ $competence->id }}">
                <textarea name="message" rows="2" placeholder="Présentez-vous et expliquez pourquoi vous souhaitez échanger…" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200" required maxlength="1000"></textarea>
                <button type="submit" class="mt-2 w-full rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                    Envoyer une demande d'échange
                </button>
            </form>
        @endif
    @endauth

    @guest
        <a href="{{ route('connexion.formulaire') }}" class="mt-4 block rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2 text-center text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100">
            Connectez-vous pour proposer un échange
        </a>
    @endguest
</article>
