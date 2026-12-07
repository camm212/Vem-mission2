<?php

namespace App\Http\Controllers;

use App\Models\BonTransport;
use App\Models\MouvementMinerai;
use App\Models\Transporteur;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class MouvementMineraiController extends Controller
{
    /**
     * Liste et traçage des mouvements de minerai avec filtres.
     */
    public function index(Request $request)
    {
        $query = MouvementMinerai::with(['transporteur', 'utilisateur', 'bonTransport'])
            ->latest('date_mouvement');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('transporteur_id')) {
            $query->where('transporteur_id', $request->transporteur_id);
        }

        $mouvements = $query->paginate(10)->withQueryString();
        $transporteurs = Transporteur::orderBy('nom')->get();

        // Statistiques rapides de traçage
        $totalExtrait = MouvementMinerai::where('type', 'extraction')->sum('volume_tonnes');
        $enTransit = MouvementMinerai::where('statut', 'en_transit')->sum('volume_tonnes');

        return view('minerai.index', compact(
            'mouvements',
            'transporteurs',
            'totalExtrait',
            'enTransit'
        ));
    }

    /**
     * Formulaire de création d'un mouvement.
     */
    public function create()
    {
        $transporteurs = Transporteur::orderBy('nom')->get();

        return view('minerai.create', compact('transporteurs'));
    }

    /**
     * Enregistrement du mouvement + génération automatique du bon de transport si applicable.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:extraction,transport,stockage'],
            'volume_tonnes' => ['required', 'numeric', 'min:0.01'],
            'origine' => ['required', 'string', 'max:255'],
            'destination' => ['nullable', 'string', 'max:255'],
            'statut' => ['required', 'in:prevu,en_transit,livre'],
            'transporteur_id' => ['nullable', 'exists:transporteurs,id'],
            'date_mouvement' => ['required', 'date'],
        ]);

        $validated['user_id'] = $request->user()->id;

        $mouvement = MouvementMinerai::create($validated);

        // Génération automatique du bon de transport dès qu'un transport est enregistré
        if ($mouvement->type === 'transport' || $mouvement->transporteur_id) {
            $this->creerBonSiAbsent($mouvement);
        }

        return redirect()
            ->route('mouvements-minerai.index')
            ->with('success', 'Mouvement de minerai enregistré avec succès.');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(MouvementMinerai $mouvementMinerai)
    {
        $transporteurs = Transporteur::orderBy('nom')->get();

        return view('minerai.edit', [
            'mouvement' => $mouvementMinerai,
            'transporteurs' => $transporteurs,
        ]);
    }

    /**
     * Mise à jour du mouvement (et suivi du statut de cargaison).
     */
    public function update(Request $request, MouvementMinerai $mouvementMinerai)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:extraction,transport,stockage'],
            'volume_tonnes' => ['required', 'numeric', 'min:0.01'],
            'origine' => ['required', 'string', 'max:255'],
            'destination' => ['nullable', 'string', 'max:255'],
            'statut' => ['required', 'in:prevu,en_transit,livre'],
            'transporteur_id' => ['nullable', 'exists:transporteurs,id'],
            'date_mouvement' => ['required', 'date'],
        ]);

        $mouvementMinerai->update($validated);

        if ($mouvementMinerai->type === 'transport' || $mouvementMinerai->transporteur_id) {
            $this->creerBonSiAbsent($mouvementMinerai);
        }

        return redirect()
            ->route('mouvements-minerai.index')
            ->with('success', 'Mouvement mis à jour.');
    }

    /**
     * Suppression d'un mouvement.
     */
    public function destroy(MouvementMinerai $mouvementMinerai)
    {
        $mouvementMinerai->delete();

        return redirect()
            ->route('mouvements-minerai.index')
            ->with('success', 'Mouvement supprimé.');
    }

    /**
     * Génère (si besoin) et télécharge le Bon de Transport au format PDF.
     */
    public function telechargerBonPdf(MouvementMinerai $mouvementMinerai)
    {
        $bon = $this->creerBonSiAbsent($mouvementMinerai);
        $mouvementMinerai->load(['transporteur', 'utilisateur']);

        $pdf = Pdf::loadView('minerai.bon_pdf', [
            'mouvement' => $mouvementMinerai,
            'bon' => $bon,
        ]);

        return $pdf->download($bon->numero . '.pdf');
    }

    /**
     * Crée un numéro de bon unique (ex: BT-2026-0001) s'il n'existe pas encore.
     */
    private function creerBonSiAbsent(MouvementMinerai $mouvement): BonTransport
    {
        if ($mouvement->bonTransport) {
            return $mouvement->bonTransport;
        }

        $numero = 'BT-' . now()->format('Y') . '-' . str_pad((string) $mouvement->id, 4, '0', STR_PAD_LEFT);

        return BonTransport::create([
            'mouvement_id' => $mouvement->id,
            'numero' => $numero,
            'genere_at' => now(),
        ]);
    }
}
