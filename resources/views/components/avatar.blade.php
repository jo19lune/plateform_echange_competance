@props(['utilisateur', 'size' => 'h-10 w-10'])

@if ($utilisateur->avatar)
    <img src="{{ asset('storage/'.$utilisateur->avatar) }}" alt="Photo de {{ $utilisateur->nom }}" class="{{ $size }} rounded-full object-cover ring-2 ring-white">
@else
    <span class="{{ $size }} flex items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700 ring-2 ring-white">{{ $utilisateur->initiales() }}</span>
@endif
