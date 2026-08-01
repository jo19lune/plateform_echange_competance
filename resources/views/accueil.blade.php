@extends('layouts.app')

@section('titre', 'Accueil')

@section('contenu')
{{-- Héro --}}
<section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-700 via-indigo-600 to-violet-600 px-6 py-16 text-center text-white sm:px-12 sm:py-20">
    <div class="relative z-10 mx-auto max-w-3xl">
        <h1 class="text-3xl font-extrabold tracking-tight sm:text-5xl">Échangez vos compétences, apprenez ensemble</h1>
        <p class="mx-auto mt-4 max-w-2xl text-base text-indigo-100 sm:text-lg">
            SkillShare met en relation les membres d'une communauté : proposez ce que vous maîtrisez,
            demandez ce que vous voulez apprendre, et entrez en contact avec les bonnes personnes.
        </p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('annuaire.index') }}" class="rounded-xl bg-white px-6 py-3 text-sm font-bold text-indigo-700 shadow-lg transition hover:bg-indigo-50">
                Explorer l'annuaire
            </a>
            @guest
                <a href="{{ route('inscription.formulaire') }}" class="rounded-xl border border-white/40 px-6 py-3 text-sm font-bold text-white transition hover:bg-white/10">
                    Créer un compte gratuit
                </a>
            @endauth
        </div>
    </div>
</section>

{{-- Catégories --}}
<section class="mt-12">
    <div class="mb-6 flex items-end justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Explorez par catégorie</h2>
            <p class="text-sm text-slate-600">Parcourez les domaines de compétences de la communauté.</p>
        </div>
    </div>
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
        @forelse ($categories as $categorie)
            <a href="{{ route('annuaire.categorie', $categorie) }}" class="group rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-sm transition hover:border-indigo-300 hover:shadow-md">
                <span class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 transition group-hover:bg-indigo-600 group-hover:text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />
                    </svg>
                </span>
                <span class="block text-sm font-semibold text-slate-800">{{ $categorie->nom }}</span>
                <span class="text-xs text-slate-500">{{ $categorie->competences_count }} compétence{{ $categorie->competences_count > 1 ? 's' : '' }}</span>
            </a>
        @empty
            <p class="text-sm text-slate-500">Aucune catégorie pour le moment.</p>
        @endforelse
    </div>
</section>

{{-- Dernières offres --}}
<section class="mt-12">
    <div class="mb-6 flex items-end justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Dernières offres de compétences</h2>
            <p class="text-sm text-slate-600">Des membres prêts à partager leur savoir.</p>
        </div>
        <a href="{{ route('annuaire.index', ['type' => 'offre']) }}" class="text-sm font-semibold text-indigo-700 hover:underline">Tout voir →</a>
    </div>
    @if ($dernieresOffres->isEmpty())
        <p class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-500">Aucune offre publiée pour le moment. Soyez le premier !</p>
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($dernieresOffres as $competence)
                <x-carte-competence :competence="$competence" />
            @endforeach
        </div>
    @endif
</section>

{{-- Derniers besoins --}}
<section class="mt-12">
    <div class="mb-6 flex items-end justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Derniers besoins d'apprentissage</h2>
            <p class="text-sm text-slate-600">Des membres qui cherchent à apprendre.</p>
        </div>
        <a href="{{ route('annuaire.index', ['type' => 'besoin']) }}" class="text-sm font-semibold text-indigo-700 hover:underline">Tout voir →</a>
    </div>
    @if ($derniersBesoins->isEmpty())
        <p class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-500">Aucun besoin publié pour le moment.</p>
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($derniersBesoins as $competence)
                <x-carte-competence :competence="$competence" />
            @endforeach
        </div>
    @endif
</section>

{{-- Comment ça marche --}}
<section class="mt-12 rounded-3xl border border-slate-200 bg-white p-6 sm:p-10">
    <h2 class="text-center text-xl font-bold text-slate-900">Comment ça marche ?</h2>
    <div class="mt-8 grid gap-8 sm:grid-cols-3">
        <div class="text-center">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-600 text-lg font-bold text-white">1</span>
            <h3 class="mt-3 font-semibold text-slate-900">Publiez vos compétences</h3>
            <p class="mt-1 text-sm text-slate-600">Proposez ce que vous maîtrisez et indiquez ce que vous souhaitez apprendre.</p>
        </div>
        <div class="text-center">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-600 text-lg font-bold text-white">2</span>
            <h3 class="mt-3 font-semibold text-slate-900">Échangez et discutez</h3>
            <p class="mt-1 text-sm text-slate-600">Envoyez des demandes d'échange, puis communiquez via la messagerie intégrée.</p>
        </div>
        <div class="text-center">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-600 text-lg font-bold text-white">3</span>
            <h3 class="mt-3 font-semibold text-slate-900">Évaluez la communauté</h3>
            <p class="mt-1 text-sm text-slate-600">Après chaque échange, notez votre partenaire pour renforcer la confiance.</p>
        </div>
    </div>
</section>
@endsection
