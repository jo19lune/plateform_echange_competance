@extends('layouts.app')

@section('titre', 'Discussion — '.$demande->competence->titre)

@section('contenu')
<div class="mx-auto max-w-3xl">
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <x-avatar :utilisateur="$interlocuteur" class="h-11 w-11" />
                <div>
                    <a href="{{ route('profils.afficher', $interlocuteur) }}" class="font-semibold text-slate-900 hover:text-indigo-700">{{ $interlocuteur->nom }}</a>
                    <p class="text-xs text-slate-500">
                        Échange « {{ $demande->competence->titre }} » ·
                        <x-badge-statut :statut="$demande->statut" />
                    </p>
                </div>
            </div>
            <a href="{{ route('messages.index') }}" class="text-sm font-medium text-slate-500 hover:text-indigo-700">← Toutes les conversations</a>
        </div>
    </div>

    <div class="mb-6 flex h-[28rem] flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" id="zone-messages">
        <div class="flex-1 space-y-4 overflow-y-auto p-5">
            <div class="mx-auto max-w-xs rounded-xl bg-slate-100 px-4 py-2 text-center text-xs text-slate-600">
                Début de l'échange le {{ $demande->created_at->translatedFormat('d M Y à H:i') }} — « {{ $demande->message }} »
            </div>

            @forelse ($demande->messages->reverse() as $message)
                @php $estMoi = $message->expediteur_id === auth()->id(); @endphp
                <div class="flex {{ $estMoi ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[75%] {{ $estMoi ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-800' }} rounded-2xl px-4 py-2.5 shadow-sm">
                        <p class="text-sm leading-relaxed">{{ $message->contenu }}</p>
                        <p class="mt-1 text-right text-[10px] {{ $estMoi ? 'text-indigo-200' : 'text-slate-400' }}">{{ $message->created_at->translatedFormat('H:i') }}</p>
                    </div>
                </div>
            @empty
                <p class="text-center text-sm text-slate-500">Aucun message pour l'instant. Lancez la discussion !</p>
            @endforelse
        </div>

        <form method="POST" action="{{ route('messages.envoyer', $demande) }}" class="border-t border-slate-200 bg-slate-50 p-4">
            @csrf
            <div class="flex gap-3">
                <textarea name="contenu" rows="2" placeholder="Écrivez votre message…" required maxlength="2000"
                          class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('contenu') }}</textarea>
                <button type="submit" class="shrink-0 self-end rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                    Envoyer
                </button>
            </div>
            @error('contenu') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
        </form>
    </div>
</div>

<script>
    const zone = document.getElementById('zone-messages');
    const conteneur = zone.querySelector('.flex-1');
    conteneur.scrollTop = conteneur.scrollHeight;
</script>
@endsection
