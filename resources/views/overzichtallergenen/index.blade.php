<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6">

                {{-- Foutmelding uit de controller of na een redirect --}}
                @if ($fout ?? session('fout'))
                    <x-popup type="fout">{{ $fout ?? session('fout') }}</x-popup>
                @endif

                <h1 class="text-2xl font-normal mb-6"><u>{{ $title }}</u></h1>

                {{-- Keuzelijst met allergenen en de knop "Maak selectie" (GET, dus het filter staat in de url) --}}
                <form method="GET" action="{{ route('allergenen.index') }}" class="mb-6 flex items-center gap-3">
                    <label for="allergeen">Allergeen:</label>
                    <select id="allergeen" name="allergeen" class="border border-black py-1 pr-8">
                        <option value="">Alle allergenen</option>
                        @foreach ($allergenen as $allergeen)
                            <option value="{{ $allergeen->Id }}" @selected($allergeenId === (int) $allergeen->Id)>
                                {{ $allergeen->Naam }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="border border-black px-4 py-1 hover:bg-gray-100">Maak selectie</button>
                </form>

                {{-- Validatiefouten (bijv. als iemand zelf iets raars in de url typt) --}}
                @if ($errors->any())
                    <p class="mb-4 text-red-700">{{ $errors->first() }}</p>
                @endif

                {{-- class "sorteerbaar" zorgt dat de sorteerknoppen werken (sorteert de regels op deze pagina) --}}
                <table class="sorteerbaar w-full border-collapse border border-black text-left">
                    <thead>
                        <tr>
                            {{-- Standaard oplopend op naam product, zo levert de stored procedure het aan --}}
                            <th class="border border-black p-2 font-normal">
                                <button type="button" class="sorteer-knop flex w-full items-center justify-between gap-2 hover:underline" data-kolom="0" data-type="tekst" data-richting="oplopend">
                                    <span>Naam Product</span> <span class="pijl">▲</span>
                                </button>
                            </th>
                            <th class="border border-black p-2 font-normal">
                                <button type="button" class="sorteer-knop flex w-full items-center justify-between gap-2 hover:underline" data-kolom="1" data-type="tekst">
                                    <span>Naam Allergeen</span> <span class="pijl">⇅</span>
                                </button>
                            </th>
                            <th class="border border-black p-2 font-normal">
                                <button type="button" class="sorteer-knop flex w-full items-center justify-between gap-2 hover:underline" data-kolom="2" data-type="tekst">
                                    <span>Omschrijving</span> <span class="pijl">⇅</span>
                                </button>
                            </th>
                            <th class="border border-black p-2 font-normal">
                                <button type="button" class="sorteer-knop flex w-full items-center justify-between gap-2 hover:underline" data-kolom="3" data-type="getal">
                                    <span>Aantal Aanwezig</span> <span class="pijl">⇅</span>
                                </button>
                            </th>
                            <th class="border border-black p-2 text-center font-normal">Info</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Maximaal 4 regels, de stored procedure doet LIMIT en OFFSET --}}
                        @forelse ($producten as $product)
                            <tr>
                                <td class="border border-black p-2">{{ $product->ProductNaam }}</td>
                                <td class="border border-black p-2">{{ $product->AllergeenNaam }}</td>
                                <td class="border border-black p-2">{{ $product->Omschrijving }}</td>
                                {{-- Ligt het product niet in het magazijn, dan is het aantal onbekend --}}
                                {{-- data-waarde is het echte getal, zodat "Onbekend" goed meesorteert (telt als laagste) --}}
                                <td class="border border-black p-2" data-waarde="{{ $product->AantalAanwezig }}">{{ $product->AantalAanwezig ?? 'Onbekend' }}</td>
                                <td class="border border-black p-2 text-center">
                                    {{-- Vraagteken: link naar de gegevens van de leverancier --}}
                                    <a href="{{ route('allergenen.leverancier', $product->ProductId) }}"
                                        title="Leverancier gegevens" class="text-xl font-bold text-blue-600">?</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="border border-black p-2">Er zijn geen producten gevonden met dit allergeen</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination: het gekozen allergeen gaat mee in de links --}}
                <div class="mt-4 flex gap-2">
                    @if ($pagina > 1)
                        <a href="{{ route('allergenen.index', ['allergeen' => $allergeenId, 'pagina' => $pagina - 1]) }}"
                            class="border border-black px-3 py-1 hover:bg-gray-100">Vorige</a>
                    @endif

                    @for ($i = 1; $i <= $aantalPaginas; $i++)
                        {{-- De huidige pagina krijgt een grijze achtergrond --}}
                        <a href="{{ route('allergenen.index', ['allergeen' => $allergeenId, 'pagina' => $i]) }}"
                            class="border border-black px-3 py-1 {{ $i === $pagina ? 'bg-gray-300' : 'hover:bg-gray-100' }}">{{ $i }}</a>
                    @endfor

                    @if ($pagina < $aantalPaginas)
                        <a href="{{ route('allergenen.index', ['allergeen' => $allergeenId, 'pagina' => $pagina + 1]) }}"
                            class="border border-black px-3 py-1 hover:bg-gray-100">Volgende</a>
                    @endif
                </div>

                {{-- Home-knop --}}
                <x-terug-knoppen />

            </div>
        </div>
    </div>

    {{-- Hetzelfde script als bij Overzicht Magazijn laat de sorteerknoppen werken --}}
    @include('leverancier.sorteer-script')
</x-app-layout>
