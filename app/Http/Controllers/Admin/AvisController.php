<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AvisController extends Controller
{
    public function index(): View
    {
        return view('admin.avis.index', [
            'avisSignales' => Avis::where('est_signale', true)->with(['auteur', 'cible'])->latest()->get(),
            'avisRecents' => Avis::with(['auteur', 'cible'])->latest()->take(15)->get(),
        ]);
    }

    public function masquer(Avis $avis): RedirectResponse
    {
        $avis->delete();

        return back()->with('succes', 'L\'avis a été supprimé.');
    }

    public function conserver(Avis $avis): RedirectResponse
    {
        $avis->update(['est_signale' => false]);

        return back()->with('succes', 'L\'avis a été conservé et n\'est plus signalé.');
    }
}
