<?php

use App\Http\Controllers\OverzichtAllergenenController;
use App\Models\OverzichtAllergenen;
use Illuminate\Http\Request;
use Tests\TestCase;

// Laravel opstarten (voor views), maar ZONDER database.
// Het model wordt gemockt: een nep-model dat vaste testdata teruggeeft.
uses(TestCase::class);

// Unit-test 1 (scenario_01): bij het allergeen Lactose vraagt de controller
// de eerste pagina op (4 regels, offset 0) en geeft hij alleen Lactose-producten door aan de view.
test('index laat alleen producten met het gekozen allergeen zien', function () {
    $model = Mockery::mock(OverzichtAllergenen::class);

    $model->shouldReceive('getAllergenen')->once()->andReturn([
        (object) ['Id' => 4, 'Naam' => 'Lactose'],
    ]);
    $model->shouldReceive('telProducten')->once()->with(4)->andReturn(3);
    $model->shouldReceive('getProducten')->once()->with(4, 4, 0)->andReturn([
        (object) ['ProductId' => 3, 'ProductNaam' => 'Honingdrop', 'AllergeenNaam' => 'Lactose'],
        (object) ['ProductId' => 12, 'ProductNaam' => 'Kruis Drop', 'AllergeenNaam' => 'Lactose'],
        (object) ['ProductId' => 13, 'ProductNaam' => 'Zoute Ruitjes', 'AllergeenNaam' => 'Lactose'],
    ]);

    // Doen alsof de gebruiker Lactose kiest en op "Maak selectie" klikt
    $request = Request::create('/overzicht-allergenen', 'GET', ['allergeen' => 4]);
    $controller = new OverzichtAllergenenController($model);
    $view = $controller->index($request);
    $data = $view->getData();

    expect($view->name())->toBe('overzichtallergenen.index')
        ->and($data['producten'])->toHaveCount(3)
        ->and(collect($data['producten'])->pluck('AllergeenNaam')->unique()->all())->toBe(['Lactose'])
        ->and($data['aantalPaginas'])->toBe(1)
        ->and($data['fout'])->toBeNull();
});

// Unit-test 2 (scenario_03): heeft de leverancier geen adres (Stad is NULL),
// dan zet de controller geenAdres op true, zodat de view de melding laat zien.
test('leverancier zonder adres geeft geenAdres true', function () {
    $model = Mockery::mock(OverzichtAllergenen::class);

    $model->shouldReceive('getLeverancierVanProduct')->once()->with(14)->andReturn((object) [
        'ProductNaam'     => "Drop ninja's",
        'LeverancierId'   => 7,
        'LeverancierNaam' => 'Hom Ken Food',
        'ContactPersoon'  => 'Hom Ken',
        'Mobiel'          => '06-23458477',
        'Stad'            => null,
        'Straat'          => null,
        'Huisnummer'      => null,
    ]);

    $controller = new OverzichtAllergenenController($model);
    $view = $controller->leverancier(14);
    $data = $view->getData();

    expect($view->name())->toBe('overzichtallergenen.leverancier')
        ->and($data['leverancier']->LeverancierNaam)->toBe('Hom Ken Food')
        ->and($data['geenAdres'])->toBeTrue();
});
