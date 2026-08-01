@extends('layouts.app')

@section('titre', 'Gestion des catégories')

@section('contenu')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900">Gestion des catégories</h1>
    <p class="mt-1 text-sm text-slate-600">Créez, modifiez ou supprimez les catégories de compétences.</p>
</div>

<div class="grid gap-8 lg:grid-cols-3">
    <section class="lg:col-span-1">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-slate-900">Nouvelle catégorie</h2>
            <form method="POST" action="{{ route('admin.categories.stocker') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="nom" class="mb-1.5 block text-sm font-semibold text-slate-700">Nom</label>
                    <input id="nom" type="text" name="nom" value="{{ old('nom') }}" required maxlength="80"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    @error('nom') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="description" class="mb-1.5 block text-sm font-semibold text-slate-700">Description</label>
                    <textarea id="description" name="description" rows="3" maxlength="500"
                              class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Ajouter</button>
            </form>
        </div>
    </section>

    <section class="lg:col-span-2">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Nom</th>
                        <th class="px-5 py-3">Description</th>
                        <th class="px-5 py-3 text-center">Compétences</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($categories as $categorie)
                        <tr>
                            <td class="px-5 py-3 font-semibold text-slate-900">{{ $categorie->nom }}</td>
                            <td class="max-w-xs truncate px-5 py-3 text-slate-500">{{ $categorie->description ?: '—' }}</td>
                            <td class="px-5 py-3 text-center">
                                <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700">{{ $categorie->competences_count }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex justify-end gap-2">
                                    <details class="relative">
                                        <summary class="cursor-pointer rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-600 hover:border-indigo-300 hover:text-indigo-700">Modifier</summary>
                                        <form method="POST" action="{{ route('admin.categories.mettre-a-jour', $categorie) }}" class="absolute right-0 top-8 z-20 w-64 space-y-2 rounded-2xl border border-slate-200 bg-white p-4 shadow-lg">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="nom" value="{{ $categorie->nom }}" required maxlength="80" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                                            <textarea name="description" rows="2" maxlength="500" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">{{ $categorie->description }}</textarea>
                                            <div class="flex gap-2">
                                                <button type="submit" class="flex-1 rounded-xl bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-500">Enregistrer</button>
                                                <button type="button" onclick="this.closest('details').removeAttribute('open')" class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-600 hover:border-slate-400 hover:text-slate-800">Annuler</button>
                                            </div>
                                        </form>
                                    </details>
                                    <form method="POST" action="{{ route('admin.categories.supprimer', $categorie) }}" onsubmit="return confirm('Supprimer la catégorie « {{ $categorie->nom }} » ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Aucune catégorie pour le moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $categories->links() }}</div>
    </section>
</div>
@endsection
