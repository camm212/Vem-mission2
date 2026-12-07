<?php

namespace App\Http\Controllers;

use App\Models\MesureCapteur;
use App\Models\ReleveForage;
use App\Models\Site;
use App\Models\TypeCapteur;
use App\Models\User;
use Illuminate\Http\Request;

class ReleveForageController extends Controller
{
    /**
     * Liste des relevés avec filtres (date, site, type de capteur, opérateur).
     */
    public function index(Request $request)
    {
        $query = ReleveForage::with(['site', 'operateur', 'mesures.typeCapteur'])
            ->latest('date_releve');

        if ($request->filled('site_id')) {
            $query->where('site_id', $request->site_id);
        }

        if ($request->filled('operateur_id')) {
            $query->where('operateur_id', $request->operateur_id);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_releve', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_releve', '<=', $request->date_fin);
        }

        if ($request->filled('type_capteur_id')) {
            $query->whereHas('mesures', function ($q) use ($request) {
                $q->where('type_capteur_id', $request->type_capteur_id);
            });
        }

        $releves = $query->paginate(10)->withQueryString();

        $sites = Site::orderBy('nom')->get();
        $operateurs = User::orderBy('name')->get();
        $typesCapteur = TypeCapteur::orderBy('nom')->get();

        return view('releves.index', compact('releves', 'sites', 'operateurs', 'typesCapteur'));
    }

    /**
     * Formulaire de création d'un relevé de forage.
     */
    public function create()
    {
        $sites = Site::orderBy('nom')->get();
        $typesCapteur = TypeCapteur::orderBy('nom')->get();

        return view('releves.create', compact('sites', 'typesCapteur'));
    }

    /**
     * Enregistrement du relevé et de ses éventuelles mesures capteurs.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'site_id' => ['required', 'exists:sites,id'],
            'date_releve' => ['required', 'date'],
            'profondeur' => ['required', 'numeric', 'min:0'],
            'observations' => ['nullable', 'string'],
            'anomalies' => ['nullable', 'string'],
            'mesures' => ['nullable', 'array'],
            'mesures.*' => ['nullable', 'numeric'],
        ]);

        $releve = ReleveForage::create([
            'site_id' => $validated['site_id'],
            'operateur_id' => $request->user()->id,
            'date_releve' => $validated['date_releve'],
            'profondeur' => $validated['profondeur'],
            'observations' => $validated['observations'] ?? null,
            'anomalies' => $validated['anomalies'] ?? null,
        ]);

        // Enregistrement des valeurs saisies pour chaque type de capteur
        if (!empty($validated['mesures'])) {
            foreach ($validated['mesures'] as $typeCapteurId => $valeur) {
                if ($valeur !== null && $valeur !== '') {
                    MesureCapteur::create([
                        'releve_id' => $releve->id,
                        'type_capteur_id' => $typeCapteurId,
                        'valeur' => $valeur,
                        'mesure_at' => $validated['date_releve'] . ' ' . now()->format('H:i:s'),
                    ]);
                }
            }
        }

        return redirect()
            ->route('releves.index')
            ->with('success', 'Relevé de forage enregistré avec succès.');
    }

    /**
     * Détail d'un relevé et de ses mesures capteurs.
     */
    public function show(ReleveForage $releve)
    {
        $releve->load(['site', 'operateur', 'mesures.typeCapteur']);
        $typesCapteur = TypeCapteur::orderBy('nom')->get();

        return view('releves.show', compact('releve', 'typesCapteur'));
    }

    /**
     * Formulaire de modification d'un relevé.
     */
    public function edit(ReleveForage $releve)
    {
        $sites = Site::orderBy('nom')->get();

        return view('releves.edit', compact('releve', 'sites'));
    }

    /**
     * Mise à jour d'un relevé.
     */
    public function update(Request $request, ReleveForage $releve)
    {
        $validated = $request->validate([
            'site_id' => ['required', 'exists:sites,id'],
            'date_releve' => ['required', 'date'],
            'profondeur' => ['required', 'numeric', 'min:0'],
            'observations' => ['nullable', 'string'],
            'anomalies' => ['nullable', 'string'],
        ]);

        $releve->update($validated);

        return redirect()
            ->route('releves.show', $releve)
            ->with('success', 'Relevé mis à jour.');
    }

    /**
     * Suppression d'un relevé.
     */
    public function destroy(ReleveForage $releve)
    {
        $releve->delete();

        return redirect()
            ->route('releves.index')
            ->with('success', 'Relevé supprimé.');
    }

    /**
     * Ajouter une mesure capteur supplémentaire à un relevé existant.
     */
    public function storeMesure(Request $request, ReleveForage $releve)
    {
        $validated = $request->validate([
            'type_capteur_id' => ['required', 'exists:types_capteur,id'],
            'valeur' => ['required', 'numeric'],
            'mesure_at' => ['required', 'date'],
        ]);

        $releve->mesures()->create($validated);

        return back()->with('success', 'Mesure capteur ajoutée.');
    }

    /**
     * Export CSV des données issues des capteurs (avec respect des filtres actifs).
     */
    public function exportCsv(Request $request)
    {
        $query = MesureCapteur::with(['releve.site', 'releve.operateur', 'typeCapteur'])
            ->latest('mesure_at');

        if ($request->filled('site_id')) {
            $query->whereHas('releve', fn($q) => $q->where('site_id', $request->site_id));
        }

        if ($request->filled('operateur_id')) {
            $query->whereHas('releve', fn($q) => $q->where('operateur_id', $request->operateur_id));
        }

        if ($request->filled('type_capteur_id')) {
            $query->where('type_capteur_id', $request->type_capteur_id);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('mesure_at', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('mesure_at', '<=', $request->date_fin);
        }

        $mesures = $query->get();

        $filename = 'export_capteurs_vem_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($mesures) {
            $handle = fopen('php://output', 'w');
            // BOM UTF-8 pour ouverture propre dans Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['ID Mesure', 'Date Relevé', 'Horodatage Mesure', 'Site', 'Opérateur', 'Profondeur (m)', 'Capteur', 'Valeur', 'Unité'], ';');

            foreach ($mesures as $m) {
                fputcsv($handle, [
                    $m->id,
                    $m->releve->date_releve->format('d/m/Y'),
                    $m->mesure_at->format('d/m/Y H:i'),
                    $m->releve->site->nom,
                    $m->releve->operateur->name,
                    $m->releve->profondeur,
                    $m->typeCapteur->nom,
                    $m->valeur,
                    $m->typeCapteur->unite,
                ], ';');
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
