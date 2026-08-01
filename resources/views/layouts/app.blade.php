<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titre', 'SkillShare') — SkillShare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 text-slate-800 antialiased">

    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6">
            <a href="{{ route('accueil') }}" class="flex items-center gap-2 text-lg font-bold text-indigo-700">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                    </svg>
                </span>
                SkillShare
            </a>

            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex">
                <a href="{{ route('accueil') }}" class="transition hover:text-indigo-700 {{ request()->routeIs('accueil') ? 'text-indigo-700' : '' }}">Accueil</a>
                <a href="{{ route('annuaire.index') }}" class="transition hover:text-indigo-700 {{ request()->routeIs('annuaire.*') ? 'text-indigo-700' : '' }}">Annuaire des compétences</a>
                @auth
                    <a href="{{ route('demandes.index') }}" class="transition hover:text-indigo-700 {{ request()->routeIs('demandes.*') ? 'text-indigo-700' : '' }}">Mes échanges</a>
                    <a href="{{ route('messages.index') }}" class="transition hover:text-indigo-700 {{ request()->routeIs('messages.*') ? 'text-indigo-700' : '' }}">Messagerie</a>
                @endauth
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('notifications.index') }}" class="relative rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-indigo-700" title="Notifications">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                        @if (auth()->user()->notificationsRecues()->where('est_lue', false)->exists())
                            <span class="absolute right-1 top-1 h-2.5 w-2.5 rounded-full bg-rose-500 ring-2 ring-white"></span>
                        @endif
                    </a>
                    <a href="{{ route('profils.modifier') }}" class="flex items-center gap-2 rounded-full py-1 pl-1 pr-3 transition hover:bg-slate-100">
                        <x-avatar :utilisateur="auth()->user()" class="h-8 w-8" />
                        <span class="hidden text-sm font-semibold text-slate-700 sm:block">{{ auth()->user()->nom }}</span>
                    </a>
                    @if (auth()->user()->estAdministrateur())
                        <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-slate-900 px-3 py-2 text-sm font-medium text-white transition hover:bg-slate-700">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('deconnexion') }}">
                        @csrf
                        <button type="submit" class="rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-rose-600" title="Se déconnecter">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                            </svg>
                        </button>
                    </form>
                @else
                    <a href="{{ route('connexion.formulaire') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:text-indigo-700">Connexion</a>
                    <a href="{{ route('inscription.formulaire') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Rejoindre</a>
                @endauth
            </div>
        </div>
    </header>

    @if (session('succes'))
        <div class="mx-auto mt-6 max-w-7xl px-4 sm:px-6">
            <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="alert">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('succes') }}
            </div>
        </div>
    @endif

    @if ($errors->any() && ! request()->routeIs('connexion.formulaire', 'inscription.formulaire', 'mot-de-passe.*', 'competences.creer', 'competences.modifier', 'profils.modifier', 'avis.creer', 'demandes.index'))
        <div class="mx-auto mt-6 max-w-7xl px-4 sm:px-6">
            <div class="flex items-center gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800" role="alert">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                {{ $errors->first() }}
            </div>
        </div>
    @endif

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        @yield('contenu')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-6 text-sm text-slate-500 sm:flex-row sm:px-6">
            <p>SkillShare — Plateforme collaborative de partage de compétences</p>
            <p>Projet Laravel L3 · {{ now()->year }}</p>
        </div>
    </footer>

</body>
</html>
