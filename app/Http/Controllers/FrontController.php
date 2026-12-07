<?php

namespace App\Http\Controllers;

use App\Models\Actualite;
use App\Models\MessageContact;
use App\Models\Page;
use App\Models\RapportEnvironnemental;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FrontController extends Controller
{
    public function home()
    {
        $pages = Page::all()->keyBy('slug');$sites = Site::orderBy('id')->get();

        $actualites = Actualite::with('auteur')
            ->whereNotNull('publie_at')
            ->latest('publie_at')
            ->take(3)
            ->get();

        return view('front.home', compact('pages', 'sites', 'actualites'));
    }

    public function sites()
    {
        $sites = Site::orderBy('id')->get();

        return view('front.sites', compact('sites'));
    }

    public function showSite(Site $site)
    {
        $autresSites = Site::where('id', '!=',$site->id)->get();

        return view('front.site_show', compact('site', 'autresSites'));
    }

    public function equipe()
    {
        $pageEquipe = Page::where('slug', 'equipe')->first();

        return view('front.equipe', compact('pageEquipe'));
    }

    public function actualites()
    {
        $actualites = Actualite::with('auteur')
            ->whereNotNull('publie_at')
            ->latest('publie_at')
            ->paginate(6);

        return view('front.actualites', compact('actualites'));
    }

    public function showActualite(Actualite $actualite)
    {
        abort_if(is_null($actualite->publie_at), 404);

        return view('front.actualite_show', compact('actualite'));
    }

    public function rapports(Request $request)
    {
        $query = RapportEnvironnemental::orderByDesc('annee')->latest();

        if ($request->filled('type')) {
            $query->where('type',$request->type);
        }

        if ($request->filled('annee')) {
            $query->where('annee',$request->annee);
        }

        $rapports = $query->paginate(10)->withQueryString();$annees = RapportEnvironnemental::select('annee')->distinct()->orderByDesc('annee')->pluck('annee');

        return view('front.rapports', compact('rapports', 'annees'));
    }

    public function telechargerRapport(RapportEnvironnemental $rapport)
    {
        if ($rapport->fichier && Storage::disk('public')->exists($rapport->fichier)) {
            return Storage::disk('public')->download($rapport->fichier,$rapport->titre . '.pdf');
        }

        return back()->with('error', 'Le fichier PDF de ce rapport n\'est pas encore disponible.');
    }

    public function contact()
    {
        return view('front.contact');
    }

    public function storeContact(Request $request)
    {
        $validated =$request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'type' => ['required', 'in:contact,partenariat'],
            'message' => ['required', 'string', 'min:10'],
        ]);

        MessageContact::create($validated);

        return redirect()
            ->route('front.contact')
            ->with('success', 'Votre message a bien été enregistré. Nos services vous répondrons prochainement.');
    }
    public function partenaires()
    {
        return view('front.partenaires');
    }
}
