<?php

namespace App\Http\Controllers;

use App\Models\LeverancierGegevens;
use Illuminate\Http\Request;

class WijzigLeverancierController extends Controller
{
    // Maximaal aantal leveranciers per pagina (eis uit de opdracht)
    private const PER_PAGINA = 4;

    private LeverancierGegevens $leverancierModel;

    // Dependency Injection: Laravel maakt zelf een LeverancierGegevens-object aan
    public function __construct(LeverancierGegevens $leverancierModel)
    {
        $this->leverancierModel = $leverancierModel;
    }

    // Wireframe-02: Overzicht leveranciers met server-side pagination
    public function index(Request $request)
    {
        $totaal = $this->leverancierModel->telLeveranciers();
        $aantalPaginas = max(1, (int) ceil($totaal / self::PER_PAGINA));

        // Paginanummer uit de url (?pagina=2), altijd tussen 1 en het laatste nummer
        $pagina = (int) $request->query('pagina', 1);
        $pagina = min(max($pagina, 1), $aantalPaginas);

        // Offset = hoeveel records we overslaan (pagina 2 → 4 overslaan)
        $offset = ($pagina - 1) * self::PER_PAGINA;
        $leveranciers = $this->leverancierModel->getLeveranciers(self::PER_PAGINA, $offset);

        return view('wijzigleverancier.index', [
            'title'         => 'Overzicht leveranciers',
            'leveranciers'  => $leveranciers,
            'pagina'        => $pagina,
            'aantalPaginas' => $aantalPaginas,
        ]);
    }

    // Wireframe-03: Leverancier Details
    public function show(int $id)
    {
        $leverancier = $this->leverancierModel->getDetails($id);
        abort_if($leverancier === null, 404);

        return view('wijzigleverancier.show', [
            'title'       => 'Leverancier Details',
            'leverancier' => $leverancier,
        ]);
    }

    // Wireframe-04: formulier Wijzig Leveranciergegevens
    public function edit(int $id)
    {
        $leverancier = $this->leverancierModel->getDetails($id);
        abort_if($leverancier === null, 404);

        return view('wijzigleverancier.edit', [
            'title'       => 'Wijzig Leveranciergegevens',
            'leverancier' => $leverancier,
        ]);
    }

    // Knop "Sla op": wijzigingen opslaan
    public function update(Request $request, int $id)
    {
        // Controleren of alle velden goed zijn ingevuld
        $gegevens = $request->validate([
            'naam'              => 'required|string|max:100',
            'contactpersoon'    => 'required|string|max:100',
            'leveranciernummer' => 'required|string|max:20',
            'mobiel'            => 'required|string|max:20',
            'straat'            => 'required|string|max:100',
            'huisnummer'        => 'required|string|max:10',
            'postcode'          => 'required|string|max:7',
            'stad'              => 'required|string|max:100',
        ]);

        try {
            // Scenario_01: opslaan gelukt
            $this->leverancierModel->wijzig($id, $gegevens);

            return redirect()
                ->route('leveranciers.wijzigen.edit', $id)
                ->with('succes', 'De wijzigingen zijn doorgevoerd');
        } catch (\Exception $e) {
            // Scenario_02: de database geeft een fout (bijv. mobiel nummer bestaat al)
            return redirect()
                ->route('leveranciers.wijzigen.edit', $id)
                ->with('fout', 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens');
        }
    }
}