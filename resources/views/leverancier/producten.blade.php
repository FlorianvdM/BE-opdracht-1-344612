<x-app-layout>
    {{-- Scenario 02: geen producten, dan na 3 seconden terug naar het overzicht --}}
    @if (empty($producten))
        <x-slot name="head">
            <meta http-equiv="refresh" content="3; url={{ route('leveranciers.index') }}">
        </x-slot>
    @endif

    {{-- Groene pop-up na het opslaan van een nieuwe levering (verdwijnt na 4 seconden) --}}
    @if (session('status'))
        <x-popup type="succes" :seconden="4">{{ session('status') }}</x-popup>
    @endif

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6">

                <h1 class="text-2xl font-normal mb-6">
                    <u>Geleverde producten</u>
                </h1>

                {{-- Gegevens van de gekozen leverancier --}}
                <div class="mb-6 space-y-1 text-gray-900">
                    <p>Naam leverancier: {{ $leverancier->Naam }}</p>
                    <p>Contactpersoon: {{ $leverancier->ContactPersoon }}</p>
                    <p>Leverancier nr: {{ $leverancier->LeverancierNummer }}</p>
                    <p>Mobiel: {{ $leverancier->Mobiel }}</p>
                </div>

                <table class="w-full border-collapse border border-black text-left">
                    <thead>
                        <tr>
                            <th class="border border-black p-2 font-normal">Naam product</th>
                            <th class="border border-black p-2 font-normal">Aantal in Magazijn</th>
                            <th class="border border-black p-2 font-normal">Verpakkingseenheid</th>
                            <th class="border border-black p-2 font-normal">Laatste levering</th>
                            <th class="border border-black p-2 text-center font-normal">Nieuwe levering</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Scenario 01: een rij per product (al gesorteerd door de stored procedure) --}}
                        @forelse ($producten as $product)
                            <tr>
                                <td class="border border-black p-2">{{ $product->ProductNaam }}</td>
                                {{-- Staat er niets in het magazijn (NULL)? Dan tonen we 0 --}}
                                <td class="border border-black p-2">{{ $product->AantalAanwezig ?? 0 }}</td>
                                {{-- Komma in plaats van punt, zoals bij Overzicht Magazijn Jamin --}}
                                <td class="border border-black p-2">
                                    {{ str_replace('.', ',', (string) $product->VerpakkingsEenheid) }} kg</td>
                                <td class="border border-black p-2">
                                    {{ date('d-m-Y', strtotime($product->LaatsteLevering)) }}</td>
                                <td class="border border-black p-2 text-center">
                                    {{-- Plus-icoon: link naar het formulier Levering product --}}
                                    <a href="{{ route('leveranciers.levering.create', [$leverancier->Id, $product->ProductId]) }}"
                                        title="Nieuwe levering" class="inline-block text-blue-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            {{-- Scenario 02: de kop blijft staan, met de melding eronder (Wireframe 03) --}}
                            <tr>
                                <td colspan="5" class="border border-black p-6 text-center">
                                    Dit bedrijf heeft tot nu toe geen producten geleverd aan Jamin
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination: max 4 producten per pagina (niet tonen als er geen producten zijn) --}}
                @if (!empty($producten))
                    <x-pagination :pagina="$pagina" :aantal-paginas="$aantalPaginas" route="leveranciers.producten"
                        :parameters="['id' => $leverancier->Id]" />
                @endif

                {{-- Knoppen Terug (naar het overzicht) en Home --}}
                <x-terug-knoppen :terug="route('leveranciers.index')" />

            </div>
        </div>
    </div>
</x-app-layout>