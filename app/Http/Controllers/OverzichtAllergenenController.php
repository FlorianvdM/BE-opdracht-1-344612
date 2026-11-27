<?php

namespace App\Http\Controllers;

use App\Models\OverzichtAllergenen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OverzichtAllergenenController extends Controller
{
    // Maximaal aantal regels per pagina (eis uit de opdracht)
    private const PER_PAGINA = 4;

    // Melding bij een fout in de database
    private const FOUT_MELDING = 'Door een technische storing kunnen de gegevens nu niet worden getoond. Probeer het later nog eens';

    private OverzichtAllergenen $allergenenModel;

    // Dependency Injection: Laravel maakt zelf een OverzichtAllergenen-object aan
    public function __construct(OverzichtAllergenen $allergenenModel)
    {
        $this->allergenenModel = $allergenenModel;
    }

    // Wireframe-02: Overzicht Allergenen met keuzelijst en pagination
    public function index(Request $request)
    {
        // Validatie: allergeen en pagina moeten (als ze er zijn) een geldig getal zijn
        $request->validate([
            'allergeen' => 'nullable|integer|min:1',
            'pagina'    => 'nullable|integer|min:1',
        ], [
            'allergeen.integer' => 'Kies een geldig allergeen uit de keuzelijst',
            'allergeen.min'     => 'Kies een geldig allergeen uit de keuzelijst',
            'pagina.integer'    => 'Dit paginanummer bestaat niet',
            'pagina.min'        => 'Dit paginanummer bestaat niet',
        ]);

        // Geen allergeen gekozen? Dan null, dan laat de stored procedure alles zien
        $allergeenId = $request->filled('allergeen') ? (int) $request->query('allergeen') : null;

        try {
            $allergenen = $this->allergenenModel->getAllergenen();
            $totaal = $this->allergenenModel->telProducten($allergeenId);

            // Paginanummer altijd tussen 1 en het laatste nummer houden
            $aantalPaginas = max(1, (int) ceil($totaal / self::PER_PAGINA));
            $pagina = min((int) $request->query('pagina', 1), $aantalPaginas);

            // Offset = hoeveel regels we overslaan (pagina 2 → 4 overslaan)
            $offset = ($pagina - 1) * self::PER_PAGINA;
            $producten = $this->allergenenModel->getProducten($allergeenId, self::PER_PAGINA, $offset);
        } catch (\Exception $e) {
            // Database-fout: in het logbestand zetten en een nette melding tonen
            Log::error($e->getMessage());

            return view('overzichtallergenen.index', [
                'title'         => 'Overzicht Allergenen',
                'allergenen'    => [],
                'producten'     => [],
                'allergeenId'   => $allergeenId,
                'pagina'        => 1,
                'aantalPaginas' => 1,
                'fout'          => self::FOUT_MELDING,
            ]);
        }

        return view('overzichtallergenen.index', [
            'title'         => 'Overzicht Allergenen',
            'allergenen'    => $allergenen,
            'producten'     => $producten,
            'allergeenId'   => $allergeenId,
            'pagina'        => $pagina,
            'aantalPaginas' => $aantalPaginas,
            'fout'          => null,
        ]);
    }

    // Wireframe-03 en 04: Overzicht leverancier gegevens van een product
    public function leverancier(int $productId)
    {
        try {
            $leverancier = $this->allergenenModel->getLeverancierVanProduct($productId);
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return redirect()->route('allergenen.index')->with('fout', self::FOUT_MELDING);
        }

        // Geen leverancier gevonden? Terug naar het overzicht met een melding
        if ($leverancier === null) {
            return redirect()
                ->route('allergenen.index')
                ->with('fout', 'Er is geen leverancier bekend van dit product');
        }

        return view('overzichtallergenen.leverancier', [
            'title'       => 'Overzicht leverancier gegevens',
            'leverancier' => $leverancier,
            // Scenario_03: heeft de leverancier geen adres (geen Contact)?
            'geenAdres'   => $leverancier->Stad === null,
        ]);
    }
}
