<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 max-w-xl">

                <h1 class="text-2xl font-normal mb-6"><u>{{ $title }}</u></h1>

                {{-- Gegevens van de leverancier, links het veld en rechts de waarde --}}
                <table class="w-full border-collapse border border-black text-left">
                    <tr><td class="border border-black p-2">Naam</td><td class="border border-black p-2">{{ $leverancier->Naam }}</td></tr>
                    <tr><td class="border border-black p-2">Contactpersoon</td><td class="border border-black p-2">{{ $leverancier->ContactPersoon }}</td></tr>
                    <tr><td class="border border-black p-2">Leveranciernummer</td><td class="border border-black p-2">{{ $leverancier->LeverancierNummer }}</td></tr>
                    <tr><td class="border border-black p-2">Mobiel</td><td class="border border-black p-2">{{ $leverancier->Mobiel }}</td></tr>
                    <tr><td class="border border-black p-2">Straatnaam</td><td class="border border-black p-2">{{ $leverancier->Straat }}</td></tr>
                    <tr><td class="border border-black p-2">Huisnummer</td><td class="border border-black p-2">{{ $leverancier->Huisnummer }}</td></tr>
                    <tr><td class="border border-black p-2">Postcode</td><td class="border border-black p-2">{{ $leverancier->Postcode }}</td></tr>
                    <tr><td class="border border-black p-2">Stad</td><td class="border border-black p-2">{{ $leverancier->Stad }}</td></tr>
                </table>

                {{-- Links de knop Wijzig, rechts Home en Terug --}}
                <div class="flex justify-between items-end">
                    <a href="{{ route('leveranciers.wijzigen.edit', $leverancier->Id) }}"
                        class="mt-6 border border-black px-4 py-1 hover:bg-gray-100">Wijzig</a>

                    <x-terug-knoppen :terug="route('leveranciers.wijzigen.index')" />
                </div>

            </div>
        </div>
    </div>
</x-app-layout>