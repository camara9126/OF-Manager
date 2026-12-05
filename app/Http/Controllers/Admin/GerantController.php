<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ResetGerantPasswordRequest;
use App\Http\Requests\Admin\StoreGerantRequest;
use App\Http\Requests\Admin\UpdateGerantRequest;
use App\Models\Chariot;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class GerantController extends Controller
{
    public function index(Request $request): View
    {
        $gerants = User::query()
            ->where('role', 'gerant')
            ->with('chariot')
            ->when($request->filled('recherche'), function ($query) use ($request) {
                $search = $request->input('recherche');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('chariot_id'), function ($query) use ($request) {
                $query->where('chariot_id', $request->input('chariot_id'));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $chariots = Chariot::orderBy('nom')->get();

        return view('admin.gerants.index', compact('gerants', 'chariots'));
    }

    public function create(): View
    {
        $chariots = Chariot::where('actif', true)->orderBy('nom')->get();

        return view('admin.gerants.create', compact('chariots'));
    }

    public function store(StoreGerantRequest $request): RedirectResponse
    {
        $gerant = User::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => Hash::make($request->validated('password')),
            'role' => 'gerant',
            'chariot_id' => $request->validated('chariot_id'),
        ]);

        return redirect()
            ->route('admin.gerants.index')
            ->with('success', "Le gérant « {$gerant->name} » a été créé. Communiquez-lui ses identifiants.");
    }

    public function edit(User $gerant): View
    {
        // Sécurité : s'assurer qu'on édite bien un gérant
        abort_unless($gerant->isGerant(), 404);

        $chariots = Chariot::where('actif', true)
            ->orWhere('id', $gerant->chariot_id) // inclure son chariot même inactif
            ->orderBy('nom')
            ->get();

        return view('admin.gerants.edit', compact('gerant', 'chariots'));
    }

    public function update(UpdateGerantRequest $request, User $gerant): RedirectResponse
    {
        abort_unless($gerant->isGerant(), 404);

        $gerant->update([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'chariot_id' => $request->validated('chariot_id'),
        ]);

        return redirect()
            ->route('admin.gerants.index')
            ->with('success', "Le gérant « {$gerant->name} » a été mis à jour.");
    }

    public function resetPassword(ResetGerantPasswordRequest $request, User $gerant): RedirectResponse
    {
        abort_unless($gerant->isGerant(), 404);

        $gerant->update([
            'password' => Hash::make($request->validated('password')),
        ]);

        return redirect()
            ->route('admin.gerants.index')
            ->with('success', "Le mot de passe de « {$gerant->name} » a été réinitialisé.");
    }

    public function destroy(User $gerant): RedirectResponse
    {
        abort_unless($gerant->isGerant(), 404);

        if ($gerant->clotures()->exists()) {
            return redirect()
                ->route('admin.gerants.index')
                ->with('error', "Impossible de supprimer « {$gerant->name} » : il a des clôtures enregistrées.");
        }

        $nom = $gerant->name;
        $gerant->delete();

        return redirect()
            ->route('admin.gerants.index')
            ->with('success', "Le gérant « {$nom} » a été supprimé.");
    }
}