@extends('layouts.app')

@section('titre', 'Gestion des utilisateurs')

@section('contenu')
<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Gestion des utilisateurs</h1>
        <p class="mt-1 text-sm text-slate-600">Recherchez, suspendez ou supprimez des comptes membres.</p>
    </div>
    <form method="GET" class="flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Nom, e-mail, ville…"
               class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Rechercher</button>
    </form>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-5 py-3">Membre</th>
                <th class="px-5 py-3">Localisation</th>
                <th class="px-5 py-3">Rôle</th>
                <th class="px-5 py-3 text-center">Statut</th>
                <th class="px-5 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($utilisateurs as $utilisateur)
                <tr class="{{ $utilisateur->est_suspendu ? 'bg-rose-50/50' : '' }}">
                    <td class="px-5 py-3">
                        <a href="{{ route('profils.afficher', $utilisateur) }}" class="flex items-center gap-3">
                            <x-avatar :utilisateur="$utilisateur" class="h-9 w-9" />
                            <div>
                                <p class="font-semibold text-slate-900">{{ $utilisateur->nom }}</p>
                                <p class="text-xs text-slate-500">{{ $utilisateur->email }}</p>
                            </div>
                        </a>
                    </td>
                    <td class="px-5 py-3 text-slate-500">{{ $utilisateur->localisation ?: '—' }}</td>
                    <td class="px-5 py-3">
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">{{ $utilisateur->estAdministrateur() ? 'Administrateur' : 'Membre' }}</span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        @if ($utilisateur->est_suspendu)
                            <span class="rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-700">Suspendu</span>
                        @else
                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Actif</span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex justify-end gap-2">
                            @if ($utilisateur->id !== auth()->id())
                                @if ($utilisateur->est_suspendu)
                                    <form method="POST" action="{{ route('admin.utilisateurs.retablir', $utilisateur) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border border-emerald-200 px-3 py-1.5 text-xs font-medium text-emerald-700 hover:bg-emerald-50">Rétablir</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.utilisateurs.suspendre', $utilisateur) }}" onsubmit="return confirm('Suspendre le compte de {{ $utilisateur->nom }} ?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border border-amber-200 px-3 py-1.5 text-xs font-medium text-amber-700 hover:bg-amber-50">Suspendre</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.utilisateurs.supprimer', $utilisateur) }}" onsubmit="return confirm('Supprimer définitivement le compte de {{ $utilisateur->nom }} et toutes ses données ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">Supprimer</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">Votre compte</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Aucun utilisateur trouvé.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $utilisateurs->links() }}</div>
@endsection
