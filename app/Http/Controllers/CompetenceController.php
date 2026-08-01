<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompetenceRequete;
use App\Models\Categorie;
use App\Models\Competence;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CompetenceController extends Controller
{
    public function mesCompetences(string $type = 'offre'): View
    {
        $type = in_array($type, Competence::TYPES, true) ? $type : 'offre';

        $competences = Auth::user()
            ->competences()
            ->where('type', $type)
            ->with('categorie')
            ->latest()
            ->get();

        return view('competences.mes-competences', ['competences' => $competences, 'typeActif' => $type]);
    }

    public function creer(): View
    {
        return view('competences.creer', ['categories' => Categorie::orderBy('nom')->get()]);
    }

    public function stocker(CompetenceRequete $requete): RedirectResponse
    {
        $donnees = $requete->validated();
        $donnees['utilisateur_id'] = Auth::id();

        $competence = Competence::create($donnees);

        $message = $competence->type === 'offre'
            ? 'Votre offre de compétence a été publiée.'
            : 'Votre besoin d\'apprentissage a été publié.';

        return redirect()->route('competences.mes-competences', $competence->type)->with('succes', $message);
    }

    public function modifier(Competence $competence): View|RedirectResponse
    {
        $this->authoriserProprietaire($competence);

        return view('competences.modifier', [
            'competence' => $competence,
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function mettreAJour(CompetenceRequete $requete, Competence $competence): RedirectResponse
    {
        $this->authoriserProprietaire($competence);

        $competence->update($requete->validated());

        return redirect()->route('competences.mes-competences', $competence->type)->with('succes', 'La compétence a été mise à jour.');
    }

    public function supprimer(Competence $competence): RedirectResponse
    {
        $this->authoriserProprietaire($competence);

        if ($competence->demandesEchange()->whereIn('statut', ['en_attente', 'acceptee'])->exists()) {
            return back()->withErrors([
                'competence' => 'Impossible de supprimer cette compétence : un échange est en attente ou en cours. Clôturez d\'abord vos échanges.',
            ]);
        }

        $type = $competence->type;
        $competence->delete();

        return redirect()->route('competences.mes-competences', $type)->with('succes', 'La compétence a été supprimée.');
    }

    private function authoriserProprietaire(Competence $competence): void
    {
        abort_unless($competence->utilisateur_id === Auth::id(), 403, 'Vous n\'êtes pas autorisé à gérer cette compétence.');
    }
}
