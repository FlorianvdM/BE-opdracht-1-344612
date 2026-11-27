<?php

use App\Http\Controllers\WijzigLeverancierController;
use App\Models\LeverancierGegevens;
use Illuminate\Http\Request;
use Tests\TestCase;

// Laravel opstarten (voor views en routes), maar ZONDER database.
// Het model wordt gemockt: een nep-model dat vaste testdata teruggeeft.
uses(TestCase::class);

// Unit-test 1 (pagination): met 9 leveranciers en ?pagina=2 slaat de controller
// de eerste 4 over (offset 4), vraagt hij er maximaal 4 op en zijn er 3 pagina's.
test('index toont de juiste pagina met maximaal 4 leveranciers', function () {
    $model = Mockery::mock(LeverancierGegevens::class);

    $model->shouldReceive('telLeveranciers')->once()->andReturn(9);
    $model->shouldReceive('getLeveranciers')->once()->with(4, 4)->andReturn([
        (object) ['Id' => 5, 'Naam' => 'Leverancier 5'],
        (object) ['Id' => 6, 'Naam' => 'Leverancier 6'],
        (object) ['Id' => 7, 'Naam' => 'Leverancier 7'],
        (object) ['Id' => 8, 'Naam' => 'Leverancier 8'],
    ]);

    // Doen alsof de gebruiker op pagina 2 klikt
    $request = Request::create('/wijzigen-leveranciers', 'GET', ['pagina' => 2]);
    $controller = new WijzigLeverancierController($model);
    $view = $controller->index($request);
    $data = $view->getData();

    expect($view->name())->toBe('wijzigleverancier.index')
        ->and($data['leveranciers'])->toHaveCount(4)
        ->and($data['pagina'])->toBe(2)
        ->and($data['aantalPaginas'])->toBe(3);
});

// Unit-test 2 (scenario_02): geeft de database een fout bij het opslaan,
// dan stuurt de controller terug naar het formulier met de foutmelding.
test('update geeft een foutmelding als opslaan mislukt', function () {
    $model = Mockery::mock(LeverancierGegevens::class);
    $model->shouldReceive('wijzig')->once()->andThrow(new Exception('Mobiel nummer bestaat al'));

    $request = Request::create('/wijzigen-leveranciers/3', 'PUT', [
        'naam' => 'Astra Sweets',
        'contactpersoon' => 'Jasper del Monte',
        'leveranciernummer' => 'L1029234599',
        'mobiel' => '06-39398734',
        'straat' => 'Den Dolderpad',
        'huisnummer' => '2',
        'postcode' => '3576HA',
        'stad' => 'Utrecht',
    ]);

    $controller = new WijzigLeverancierController($model);
    $response = $controller->update($request, 3);

    expect($response->getTargetUrl())->toBe(route('leveranciers.wijzigen.edit', 3))
        ->and(session('fout'))->toBe('Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens')
        ->and(session('succes'))->toBeNull();
});
