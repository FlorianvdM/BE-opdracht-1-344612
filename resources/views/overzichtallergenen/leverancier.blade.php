<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6">

                <h1 class="text-2xl font-normal mb-2"><u>{{ $title }}</u></h1>
                <p class="mb-6 text-gray-700">Leverancier van het product: {{ $leverancier->ProductNaam }}</p>

                <table class="w-full border-collapse border border-black text-left">
                    <thead>
                        <tr>
                            <th class="border border-black p-2 font-normal">Naam Leverancier</th>
                            <th class="border border-black p-2 font-normal">Contactpersoon</th>
                            <th class="border border-black p-2 font-normal">Mobiel</th>
                            <th class="border border-black p-2 font-normal">Stad</th>
                            <th class="border border-black p-2 font-normal">Straat</th>
                            <th class="border border-black p-2 font-normal">Huisnummer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border border-black p-2">{{ $leverancier->LeverancierNaam }}</td>
                            <td class="border border-black p-2">{{ $leverancier->ContactPersoon }}</td>
                            <td class="border border-black p-2">{{ $leverancier->Mobiel }}</td>

                            @if ($geenAdres)
                                {{-- Scenario_03 (Wireframe-04): de leverancier heeft geen adres --}}
                                <td colspan="3" class="border border-black p-2 text-red-700">Er zijn geen adresgegevens bekend</td>
                            @else
                                {{-- Scenario_02 (Wireframe-03): adres van de leverancier --}}
                                <td class="border border-black p-2">{{ $leverancier->Stad }}</td>
                                <td class="border border-black p-2">{{ $leverancier->Straat }}</td>
                                <td class="border border-black p-2">{{ $leverancier->Huisnummer }}</td>
                            @endif
                        </tr>
                    </tbody>
                </table>

                {{-- Home en Terug (terug naar het overzicht, met het gekozen allergeen) --}}
                <x-terug-knoppen :terug="url()->previous(route('allergenen.index'))" />

            </div>
        </div>
    </div>
</x-app-layout>
