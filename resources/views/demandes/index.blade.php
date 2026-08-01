@extends('layouts.app')

@section('titre', 'Mes échanges')

@section('contenu')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900">Mes échanges</h1>
    <p class="mt-1 text-sm text-slate-600">Suivez les demandes d'échange reçues et envoyées.</p>
</div>

<div class="grid gap-10 lg:grid-cols-2">
    {{-- Demandes reçues --}}
    <section>
        <h2 class="mb-4 flex items-center gap-2 text-lg font-bold text-slate-900">
            Demandes reçues
            @if ($demandesRecues->where('statut', 'en_attente')->isNotEmpty())
                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-700">{{ $demandesRecues->where('statut', 'en_attente')->count() }} en attente</span>
            @endif
        </h2>

        @if ($demandesRecues->isEmpty())
            <p class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-500">Aucune demande reçue pour le moment.</p>
        @else
            <div class="space-y-3">
                @foreach ($demandesRecues as $demande)
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <x-avatar :utilisateur="$demande->emetteur" class="h-10 w-10" />
                                <div>
                                    <a href="{{ route('profils.afficher', $demande->emetteur) }}" class="text-sm font-semibold text-slate-800 hover:text-indigo-700">{{ $demande->emetteur->nom }}</a>
                                    <p class="text-xs text-slate-500">{{ $demande->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <x-badge-statut :statut="$demande->statut" />
                        </div>
                        <p class="mt-3 text-sm text-slate-600">À propos de <strong class="font-semibold text-slate-800">« {{ $demande->competence->titre }} »</strong>
                            <x-badge-type :type="$demande->competence->type" /></p>
                        <p class="mt-2 rounded-xl bg-slate-50 px-3 py-2 text-sm italic text-slate-600">« {{ $demande->message }} »</p>

                        <div class="mt-3 flex flex-wrap gap-2">
                            @if ($demande->statut === 'en_attente')
                                <form method="POST" action="{{ route('demandes.repondre', [$demande, 'accepter']) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-500">Accepter</button>
                                </form>
                                <form method="POST" action="{{ route('demandes.repondre', [$demande, 'refuser']) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-lg border border-rose-200 px-4 py-2 text-sm font-medium text-rose-600 transition hover:bg-rose-50">Refuser</button>
                                </form>
                            @endif
                            @if ($demande->chatActif())
                                <a href="{{ route('messages.afficher', $demande) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-indigo-300 hover:text-indigo-700">Ouvrir la discussion</a>
                            @endif
                            @if ($demande->statut === 'terminee' && ! $demande->avis()->where('auteur_id', auth()->id())->exists())
                                <a href="{{ route('avis.creer', $demande) }}" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-amber-400">Laisser une évaluation</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Demandes envoyées --}}
    <section>
        <h2 class="mb-4 flex items-center gap-2 text-lg font-bold text-slate-900">
            Demandes envoyées
            @if ($demandesEnvoyees->where('statut', 'en_attente')->isNotEmpty())
                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-700">{{ $demandesEnvoyees->where('statut', 'en_attente')->count() }} en attente</span>
            @endif
        </h2>

        @if ($demandesEnvoyees->isEmpty())
            <p class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-500">
                Aucune demande envoyée. <a href="{{ route('annuaire.index') }}" class="font-semibold text-indigo-700 hover:underline">Parcourez l'annuaire</a> pour trouver des compétences.
            </p>
        @else
            <div class="space-y-3">
                @foreach ($demandesEnvoyees as $demande)
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <x-avatar :utilisateur="$demande->recepteur" class="h-10 w-10" />
                                <div>
                                    <a href="{{ route('profils.afficher', $demande->recepteur) }}" class="text-sm font-semibold text-slate-800 hover:text-indigo-700">{{ $demande->recepteur->nom }}</a>
                                    <p class="text-xs text-slate-500">{{ $demande->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <x-badge-statut :statut="$demande->statut" />
                        </div>
                        <p class="mt-3 text-sm text-slate-600">À propos de <strong class="font-semibold text-slate-800">« {{ $demande->competence->titre }} »</strong>
                            <x-badge-type :type="$demande->competence->type" /></p>

                        <div class="mt-3 flex flex-wrap gap-2">
                            @if ($demande->chatActif())
                                <a href="{{ route('messages.afficher', $demande) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-indigo-300 hover:text-indigo-700">Ouvrir la discussion</a>
                            @endif
                            @if ($demande->statut === 'acceptee')
                                <form method="POST" action="{{ route('demandes.terminer', $demande) }}" onsubmit="return confirm('Confirmer la fin de cet échange ? Vous pourrez ensuite évaluer votre partenaire.');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-400">Marquer comme terminé</button>
                                </form>
                            @endif
                            @if ($demande->statut === 'terminee' && ! $demande->avis()->where('auteur_id', auth()->id())->exists())
                                <a href="{{ route('avis.creer', $demande) }}" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-amber-400">Laisser une évaluation</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
