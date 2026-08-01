@extends('layouts.app')

@section('titre', 'Mes notifications')

@section('contenu')
<div class="mx-auto max-w-3xl">
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Mes notifications</h1>
            <p class="mt-1 text-sm text-slate-600">Suivez les demandes, messages et évaluations vous concernant.</p>
        </div>
        @if (auth()->user()->notificationsRecues()->where('est_lue', false)->exists())
            <form method="POST" action="{{ route('notifications.marquer-lues') }}">
                @csrf
                <button type="submit" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-indigo-300 hover:text-indigo-700">
                    Tout marquer comme lu
                </button>
            </form>
        @endif
    </div>

    @if ($notifications->isEmpty())
        <p class="rounded-2xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
            Aucune notification pour le moment.
        </p>
    @else
        <div class="space-y-2">
            @foreach ($notifications as $notification)
                <a href="{{ route('notifications.marquer-lue', $notification) }}"
                   class="flex items-start gap-3 rounded-2xl border p-4 transition {{ $notification->est_lue ? 'border-slate-200 bg-white' : 'border-indigo-200 bg-indigo-50/60' }}">
                    <span class="mt-1 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $notification->est_lue ? 'bg-slate-100 text-slate-500' : 'bg-indigo-600 text-white' }}">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            @if ($notification->type === 'message')
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                            @elseif ($notification->type === 'avis')
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 109.375 7.5H12V4.875z" />
                            @endif
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm {{ $notification->est_lue ? 'text-slate-600' : 'font-semibold text-slate-900' }}">{{ $notification->contenu }}</p>
                        <p class="mt-0.5 text-xs text-slate-400">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    @if (! $notification->est_lue)
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-indigo-600"></span>
                    @endif
                </a>
            @endforeach
        </div>
        <div class="mt-8">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
