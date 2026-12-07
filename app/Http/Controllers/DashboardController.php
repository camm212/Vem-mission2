<?php

namespace App\Http\Controllers;

use App\Models\Actualite;
use App\Models\Article;
use App\Models\CommandeFournisseur;
use App\Models\MessageContact;
use App\Models\MouvementMinerai;
use App\Models\RapportEnvironnemental;
use App\Models\ReleveForage;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Indicateurs clés (KPIs) filtrés selon les permissions de l'utilisateur
        $stats = [
            'users_count' => $user->can('users.view') ? User::count() : null,
            'releves_count' => $user->can('releves.view') ? ReleveForage::count() : null,
            'minerai_tonnes' => $user->can('transports.view')
                ? MouvementMinerai::where('type', 'extraction')->sum('volume_tonnes')
                : null,
            'transports_en_cours' => $user->can('transports.view')
                ? MouvementMinerai::where('statut', 'en_transit')->count()
                : null,
            'articles_alerte' => $user->can('stocks.view')
                ? Article::whereColumn('quantite', '<=', 'seuil_alerte')->count()
                : null,
            'commandes_en_cours' => $user->can('commandes.view')
                ? CommandeFournisseur::where('statut', 'commandee')->count()
                : null,
            'messages_non_lus' => $user->can('contacts.view')
                ? MessageContact::where('lu', false)->count()
                : null,
        ];

        // Listes récentes adaptées au profil
        $derniersReleves = $user->can('releves.view')
            ? ReleveForage::with(['site', 'operateur'])->latest('date_releve')->take(5)->get()
            : collect();

        $articlesEnAlerte = $user->can('stocks.view')
            ? Article::whereColumn('quantite', '<=', 'seuil_alerte')->get()
            : collect();

        $derniersMouvements = $user->can('transports.view')
            ? MouvementMinerai::with('transporteur')->latest('date_mouvement')->take(5)->get()
            : collect();

        $dernieresActualites = Actualite::whereNotNull('publie_at')
            ->latest('publie_at')
            ->take(3)
            ->get();

        $derniersRapports = $user->can('rapports.view')
            ? RapportEnvironnemental::latest()->take(3)->get()
            : collect();

        $dernieresActivites = $user->hasRole('Administrateur')
            ? Activity::with('causer')->latest()->take(5)->get()
            : collect();

        return view('dashboard', compact(
            'user',
            'stats',
            'derniersReleves',
            'articlesEnAlerte',
            'derniersMouvements',
            'dernieresActualites',
            'derniersRapports',
            'dernieresActivites'
        ));
    }
}
