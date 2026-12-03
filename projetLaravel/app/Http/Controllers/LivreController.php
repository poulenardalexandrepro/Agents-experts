<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LivreController extends Controller
{
    /**
     * Catalogue public : tous les livres, avec leur catégorie.
     */
    public function index(): View
    {
        $livres = Livre::with('categorie')->orderBy('titre')->get();

        return view('livres.index', [
            'livres' => $livres,
            'categories' => Categorie::actives()->orderBy('nom')->get(),
            'stats' => [
                'totalLivres' => $livres->count(),
                'livresDisponibles' => $livres->where('disponible', true)->count(),
                'totalCategories' => Categorie::actives()->count(),
            ],
        ]);
    }

    /**
     * Télécharge le catalogue au format CSV.
     */
    public function export(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $flux = fopen('php://output', 'w');

            fputcsv($flux, ['titre', 'auteur', 'annee', 'categorie', 'disponibilite'], ',', '"', '');

            Livre::with('categorie')->orderBy('titre')->get()->each(function (Livre $livre) use ($flux): void {
                fputcsv($flux, [
                    $livre->titre,
                    $livre->auteur,
                    $livre->annee,
                    $livre->categorie?->nom,
                    $livre->disponible ? 'Disponible' : 'Emprunté',
                ], ',', '"', '');
            });

            fclose($flux);
        }, 'catalogue.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Fiche d'un livre. findOrFail() renvoie une page 404 si l'id n'existe pas.
     */
    public function show(int $id): View
    {
        $livre = Livre::with('categorie')->findOrFail($id);

        $livresAssocies = Livre::with('categorie')
            ->where('categorie_id', $livre->categorie_id)
            ->whereKeyNot($livre->id)
            ->take(3)
            ->get();

        return view('livres.show', [
            'livre' => $livre,
            'livresAssocies' => $livresAssocies,
        ]);
    }

    /**
     * Recherche par titre ou auteur : /recherche?q=hugo
     */
    public function search(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));

        $livres = Livre::with('categorie')
            ->when($query !== '', fn ($builder) => $builder->recherche($query))
            ->orderBy('titre')
            ->get();

        return view('livres.search', [
            'livres' => $livres,
            'query' => $query,
            'total' => $livres->count(),
        ]);
    }
}
