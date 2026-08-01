@extends('layouts.app')

@section('titre', 'Profil de '.$utilisateur->nom)

@section('contenu')
<div class="grid gap-8 lg:grid-cols-3">
    {{-- Colonne profil --}}
    <aside class="lg:col-span-1">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm">
            <x-avatar :utilisateur="$utilisateur" class="mx-auto h-24 w-24 text-xl" />
            <h1 class="mt-4 text-xl font-bold text-slate-900">{{ $utilisateur->nom }}</h1>
            @if ($utilisateur->estAdministrateur())
                <span class="mt-1 inline-flex items-center rounded-full bg-slate-900 px-2.5 py-0.5 text-xs font-semibold text-white">Administrateur</span>
            @endif
            @if ($utilisateur->localisation)
                <p class="mt-1 flex items-center justify-center gap-1 text-sm text-slate-500">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    {{ $utilisateur->localisation }}
                </p>
            @endif
            <div class="mt-3">
                <x-etoiles :note="$noteMoyenne" />
            </div>
            <p class="mt-4 text-sm leading-relaxed text-slate-600">{{ $utilisateur->bio ?: 'Ce membre n\'a pas encore rédigé de présentation.' }}</p>
            @if (auth()->id() === $utilisateur->id)
                <a href="{{ route('profils.modifier') }}" class="mt-5 block rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                    Modifier mon profil
                </a>
            @endif
        </div>
    </aside>

    {{-- Compétences + avis --}}
    <div class="space-y-10 lg:col-span-2">
        <section>
            <h2 class="mb-4 flex items-center gap-2 text-lg font-bold text-slate-900">
                <span class="rounded-lg bg-indigo-50 px-2 py-0.5 text-sm text-indigo-700">Offres</span>
                {{ $offres->count() }}
            </h2>
            @if ($offres->isEmpty())
                <p class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-500">Aucune offre de compétence.</p>
            @else
                <div class="space-y-3">
                    @foreach ($offres as $competence)
                        <div class="flex flex-wrap items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="min-w-0 flex-1">
                                <h3 class="font-semibold text-slate-900">{{ $competence->titre }}</h3>
                                <p class="line-clamp-2 text-sm text-slate-600">{{ $competence->description ?: 'Aucune description.' }}</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">{{ $competence->categorie->nom }}</span>
                            <x-badge-niveau :niveau="$competence->niveau" />
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section>
            <h2 class="mb-4 flex items-center gap-2 text-lg font-bold text-slate-900">
                <span class="rounded-lg bg-rose-50 px-2 py-0.5 text-sm text-rose-700">Besoins</span>
                {{ $besoins->count() }}
            </h2>
            @if ($besoins->isEmpty())
                <p class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-500">Aucun besoin d'apprentissage.</p>
            @else
                <div class="space-y-3">
                    @foreach ($besoins as $competence)
                        <div class="flex flex-wrap items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="min-w-0 flex-1">
                                <h3 class="font-semibold text-slate-900">{{ $competence->titre }}</h3>
                                <p class="line-clamp-2 text-sm text-slate-600">{{ $competence->description ?: 'Aucune description.' }}</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">{{ $competence->categorie->nom }}</span>
                            <x-badge-niveau :niveau="$competence->niveau" />
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section>
            <h2 class="mb-4 text-lg font-bold text-slate-900">Évaluations reçues ({{ $avis->count() }})</h2>
            @if ($avis->isEmpty())
                <p class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-500">Aucune évaluation pour le moment.</p>
            @else
                <div class="space-y-3">
                    @foreach ($avis as $avisItem)
                        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <x-avatar :utilisateur="$avisItem->auteur" class="h-8 w-8" />
                                    <span class="text-sm font-semibold text-slate-800">{{ $avisItem->auteur->nom }}</span>
                                    <span class="text-xs text-slate-400">· {{ $avisItem->created_at->translatedFormat('d M Y') }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <x-etoiles :note="$avisItem->note" />
                                    @if (auth()->id() === $avisItem->cible_id && ! $avisItem->est_signale)
                                        <form method="POST" action="{{ route('avis.signaler', $avisItem) }}" onsubmit="return confirm('Signaler cet avis à la modération ?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-xs font-medium text-amber-600 hover:underline">Signaler</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            @if ($avisItem->commentaire)
                                <p class="mt-2 text-sm text-slate-600">{{ $avisItem->commentaire }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
