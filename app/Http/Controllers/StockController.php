<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\MouvementStock;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with('site');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('nom', 'like', "%{$s}%")
                ->orWhere('reference', 'like', "%{$s}%"));
        }

        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        if ($request->boolean('alerte_uniquement')) {
            $query->whereColumn('quantite', '<=', 'seuil_alerte');
        }

        $articles = $query->orderBy('nom')->paginate(15)->withQueryString();
        $sites = Site::all();

        $tousArticles = Article::all();
        $kpis = [
            'total_references' => $tousArticles->count(),
            'en_alerte' => $tousArticles->filter->estEnAlerte()->count(),
            'valorisation_totale' => $tousArticles->sum->valeur_stock,
        ];

        $derniersMouvements = MouvementStock::with(['article', 'user', 'commande'])
            ->latest()
            ->take(10)
            ->get();

        return view('stocks.index', compact('articles', 'sites', 'kpis', 'derniersMouvements'));
    }

    public function storeArticle(Request $request)
    {
        $data = $request->validate([
            'reference' => 'required|string|max:50|unique:articles,reference',
            'nom' => 'required|string|max:255',
            'categorie' => 'required|in:materiel,outil,piece',
            'unite' => 'required|string|max:30',
            'quantite' => 'required|integer|min:0',
            'seuil_alerte' => 'required|integer|min:0',
            'prix_unitaire_ht' => 'required|numeric|min:0',
            'emplacement' => 'nullable|string|max:100',
            'site_id' => 'nullable|exists:sites,id',
        ]);

        DB::transaction(function () use ($data) {
            $article = Article::create($data);

            if ($article->quantite > 0) {
                MouvementStock::create([
                    'article_id' => $article->id,
                    'user_id' => auth()->id(),
                    'type' => 'entree',
                    'quantite' => $article->quantite,
                    'motif' => 'Stock initial à la création',
                ]);
            }
        });

        return back()->with('success', 'Article ajouté au catalogue et au stock.');
    }

    public function enregistrerMouvement(Request $request, Article $article)
    {
        $data = $request->validate([
            'type' => 'required|in:entree,sortie',
            'quantite' => 'required|integer|min:1',
            'motif' => 'required|string|max:255',
        ]);

        if ($data['type'] === 'sortie' && $article->quantite < $data['quantite']) {
            return back()->with('error', "Stock insuffisant ({$article->quantite} {$article->unite} disponibles).");
        }

        DB::transaction(function () use ($article, $data) {
            if ($data['type'] === 'entree') {
                $article->increment('quantite', $data['quantite']);
            } else {
                $article->decrement('quantite', $data['quantite']);
            }

            MouvementStock::create([
                'article_id' => $article->id,
                'user_id' => auth()->id(),
                'type' => $data['type'],
                'quantite' => $data['quantite'],
                'motif' => $data['motif'],
            ]);
        });

        return back()->with('success', 'Mouvement de stock enregistré.');
    }
}
