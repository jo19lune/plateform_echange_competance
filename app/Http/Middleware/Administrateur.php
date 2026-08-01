<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Administrateur
{
    public function handle(Request $requete, Closure $suivant): Response
    {
        if (! Auth::check() || ! Auth::user()->estAdministrateur()) {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        return $suivant($requete);
    }
}
