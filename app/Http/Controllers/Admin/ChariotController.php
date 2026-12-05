<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreChariotRequest;
use App\Http\Requests\Admin\UpdateChariotRequest;
use App\Models\Chariot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChariotController extends Controller
{
    public function index(Request $request): View
    {
        $chariots = Chariot::query()
            ->withCount('gerants')
            ->when($request->filled('recherche'), function ($query) use ($request) {
                $search = $request->input('recherche');
                $query->where(function ($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%")
                      ->orWhere('localisation', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('statut'), function ($query) use ($request) {
                $query->where('actif', $request->input('statut') === 'actif');
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.chariots.index', compact('chariots'));
    }

    public function create(): View
    {
        return view('admin.chariots.create');
    }

    public function store(StoreChariotRequest $request): RedirectResponse
    {
        $chariot = Chariot::create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.chariots.index')
            ->with('success', "Le chariot « {$chariot->nom} » a été créé avec succès.");
    }

    public function show(Chariot $chariot): View
    {
        $chariot->load(['gerants', 'clotures' => fn ($q) => $q->latest('date_cloture')->limit(10)]);

        return view('admin.chariots.show', compact('chariot'));
    }

    public function edit(Chariot $chariot): View
    {
        return view('admin.chariots.edit', compact('chariot'));
    }

    public function update(UpdateChariotRequest $request, Chariot $chariot): RedirectResponse
    {
        $chariot->update($request->validated());

        return redirect()
            ->route('admin.chariots.index')
            ->with('success', "Le chariot « {$chariot->nom} » a été mis à jour.");
    }

    public function destroy(Chariot $chariot): RedirectResponse
    {
        if ($chariot->clotures()->exists()) {
            return redirect()
                ->route('admin.chariots.index')
                ->with('error', "Impossible de supprimer « {$chariot->nom} » : des clôtures y sont rattachées. Désactivez-le plutôt.");
        }

        if ($chariot->gerants()->exists()) {
            return redirect()
                ->route('admin.chariots.index')
                ->with('error', "Impossible de supprimer « {$chariot->nom} » : des gérants y sont rattachés.");
        }

        $nom = $chariot->nom;
        $chariot->delete();

        return redirect()
            ->route('admin.chariots.index')
            ->with('success', "Le chariot « {$nom} » a été supprimé.");
    }
}