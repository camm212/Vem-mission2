<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CommandeFournisseur;
use App\Models\Fournisseur;
use App\Models\LigneCommande;
use App\Models\MouvementStock;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommandeFournisseurController extends Controller
{
    public function index(Request $request)
    {
        $query = CommandeFournisseur::with(['fournisseur', 'user', 'valideur', 'site', 'lignes.article']);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $commandes = $query->latest()->paginate(12)->withQueryString();
        $fournisseurs = Fournisseur::orderBy('nom')->get();
        $articles = Article::orderBy('nom')->get();
        $sites = Site::all();

        return view('achats.index', compact('commandes', 'fournisseurs', 'articles', 'sites'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'site_id' => 'nullable|exists:sites,id',
            'notes' => 'nullable|string',
            'lignes' => 'required|array|min:1',
            'lignes.*.article_id' => 'required|exists:articles,id',
            'lignes.*.quantite' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($data) {
            $prochainId = (CommandeFournisseur::max('id') ?? 0) + 1;
            $numero = 'CMD-' . date('Y') . '-' . str_pad($prochainId, 4, '0', STR_PAD_LEFT);

            $commande = CommandeFournisseur::create([
                'numero' => $numero,
                'fournisseur_id' => $data['fournisseur_id'],
                'site_id' => $data['site_id'] ?? null,
                'user_id' => auth()->id(),
                'statut' => 'en_attente',
                'date_commande' => now(),
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['lignes'] as $ligne) {
                LigneCommande::create([
                    'commande_id' => $commande->id,
                    'article_id' => $ligne['article_id'],
                    'quantite' => $ligne['quantite'],
                ]);
            }
        });

        return redirect()->route('achats.index')->with('success', 'Bon de commande créé et soumis à validation.');
    }

    public function valider(CommandeFournisseur $commande)
    {
        if ($commande->statut !== 'en_attente' && $commande->statut !== 'brouillon') {
            return back()->with('error', 'Cette commande ne peut plus être validée.');
        }

        $montant = $commande->total_ht;
        if (!auth()->user()->peutValiderCommande($montant)) {
            $plafond = number_format(auth()->user()->plafond_validation_achat, 2, ',', ' ');
            return back()->with('error', "Montant ({$montant} € HT) supérieur à votre plafond d'autorisation ({$plafond} € HT).");
        }

        $commande->update([
            'statut' => 'commandee',
            'valideur_id' => auth()->id(),
            'date_commande' => now(),
        ]);

        return back()->with('success', "Commande {$commande->numero} validée et passée au fournisseur.");
    }

    public function receptionner(CommandeFournisseur $commande)
    {
        if ($commande->statut !== 'commandee') {
            return back()->with('error', 'Seule une commande au statut « Commandée » peut être réceptionnée.');
        }

        DB::transaction(function () use ($commande) {
            foreach ($commande->lignes as $ligne) {
                $article = $ligne->article;
                $article->increment('quantite', $ligne->quantite);

                MouvementStock::create([
                    'article_id' => $article->id,
                    'user_id' => auth()->id(),
                    'commande_fournisseur_id' => $commande->id,
                    'type' => 'entree',
                    'quantite' => $ligne->quantite,
                    'motif' => "Réception {$commande->numero} ({$commande->fournisseur->nom})",
                ]);
            }

            $commande->update([
                'statut' => 'recue',
                'date_reception' => now(),
            ]);
        });

        return back()->with('success', "Commande {$commande->numero} réceptionnée : les stocks et mouvements ont été mis à jour automatiquement.");
    }
}
