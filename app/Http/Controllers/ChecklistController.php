<?php

namespace App\Http\Controllers;

use App\Models\ChecklistItem;
use App\Models\Pregnancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChecklistController extends Controller
{
    public function index(): View|RedirectResponse
{
    $user = Auth::user();

    /** @var Pregnancy|null $pregnancy */
    $pregnancy = Pregnancy::where('user_id', $user->id)->latest()->first();

    if (! $pregnancy) {
        return redirect()->route('pregnancy.edit')
            ->with('status', 'pregnancy-required');
    }

    $this->ensureDefaults($pregnancy);

    // 1. Définition des catégories pour la vue (titres, icônes, etc.)
    $categories = [
        ChecklistItem::CATEGORY_MOM_BAG => [
            'title' => 'Valise de Maman',
            'icon' => 'fa-female', // Assurez-vous d'avoir FontAwesome ou adaptez l'icône
            'description' => 'Tes indispensables pour le séjour à la maternité.',
        ],
        ChecklistItem::CATEGORY_BABY_BAG => [
            'title' => 'Valise de Bébé',
            'icon' => 'fa-baby',
            'description' => 'Tout ce qu\'il faut pour accueillir bébé dès ses premières heures.',
        ],
        ChecklistItem::CATEGORY_ADMIN => [
            'title' => 'Documents Administratifs',
            'icon' => 'fa-file-medical',
            'description' => 'Papiers et dossiers médicaux à ne pas oublier.',
        ],
    ];

    $items = ChecklistItem::where('pregnancy_id', $pregnancy->id)
        ->orderBy('category')
        ->orderBy('label')
        ->get()
        ->groupBy('category');

    // 2. On passe 'categories' à la vue
    return view('checklists.index', [
        'pregnancy' => $pregnancy,
        'items' => $items,
        'categories' => $categories, // C'est cette ligne qui corrige l'erreur !
    ]);
}

    public function toggle(Request $request, ChecklistItem $item): RedirectResponse
    {
        $this->authorizeItem($item);

        $item->is_checked = ! $item->is_checked;
        $item->save();

        return redirect()->route('checklists.index');
    }

    protected function authorizeItem(ChecklistItem $item): void
    {
        $user = Auth::user();

        if ($item->pregnancy?->user_id !== $user->id) {
            abort(403);
        }
    }

   public function update(Request $request)
{
    $user = Auth::user();
    $pregnancy = Pregnancy::where('user_id', $user->id)->latest()->first();
    
    if (!$pregnancy) return redirect()->back();

    // On récupère les IDs des items cochés (venant des checkboxes name="items[]")
    $checkedIds = $request->input('items', []);

    // On remet tout à zéro pour cette grossesse
    ChecklistItem::where('pregnancy_id', $pregnancy->id)->update(['is_checked' => false]);

    // On coche ceux qui ont été envoyés
    if (!empty($checkedIds)) {
        ChecklistItem::whereIn('id', $checkedIds)
            ->where('pregnancy_id', $pregnancy->id) // Sécurité : vérifier l'appartenance
            ->update(['is_checked' => true]);
    }

    return redirect()->back()->with('success', 'Ta check-list a été enregistrée avec succès !');
}

    protected function ensureDefaults(Pregnancy $pregnancy): void
    {
        if (ChecklistItem::where('pregnancy_id', $pregnancy->id)->exists()) {
            return;
        }

        $defaults = [
            ChecklistItem::CATEGORY_MOM_BAG => [
                'Pyjamas ou chemises de nuit',
                'Trousse de toilette',
                'Sous-vêtements confortables',
                'Chaussettes et chaussons',
                'Vêtements pour la sortie',
            ],
            ChecklistItem::CATEGORY_BABY_BAG => [
                'Bodies et pyjamas',
                'Bonnet et moufles',
                'Gigoteuse / turbulette',
                'Couverture légère',
                'Couches et lingettes',
            ],
            ChecklistItem::CATEGORY_ADMIN => [
                'Carte d’identité',
                'Carte vitale / assurance',
                'Dossier de grossesse',
                'Reconnaissance anticipée (si applicable)',
                'Carnet de santé (si déjà remis)',
            ],
        ];

        foreach ($defaults as $category => $labels) {
            foreach ($labels as $label) {
                ChecklistItem::create([
                    'pregnancy_id' => $pregnancy->id,
                    'category' => $category,
                    'label' => $label,
                    'is_checked' => false,
                ]);
            }
        }
    }
}

