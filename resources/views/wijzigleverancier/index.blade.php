<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6">

                <h1 class="text-2xl font-normal mb-6"><u>{{ $title }}</u></h1>

                <table class="w-full border-collapse border border-black text-left">
                    <thead>
                        <tr>
                            <th class="border border-black p-2 font-normal">Naam</th>
                            <th class="border border-black p-2 font-normal">Contactpersoon</th>
                            <th class="border border-black p-2 font-normal">Leveranciernummer</th>
                            <th class="border border-black p-2 font-normal">Mobiel</th>
                            <th class="border border-black p-2 text-center font-normal">Leverancier Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Maximaal 4 leveranciers, de stored procedure doet LIMIT en OFFSET --}}
                        @foreach ($leveranciers as $leverancier)
                            <tr>
                                <td class="border border-black p-2">{{ $leverancier->Naam }}</td>
                                <td class="border border-black p-2">{{ $leverancier->ContactPersoon }}</td>
                                <td class="border border-black p-2">{{ $leverancier->LeverancierNummer }}</td>
                                <td class="border border-black p-2">{{ $leverancier->Mobiel }}</td>
                                <td class="border border-black p-2 text-center">
                                    {{-- Pen-icoon: link naar Leverancier Details --}}
                                    <a href="{{ route('leveranciers.wijzigen.show', $leverancier->Id) }}"
                                        title="Leverancier details" class="inline-block text-blue-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.232 5.232l3.536 3.536M9 13l6.732-6.732a2.5 2.5 0 113.536 3.536L12.536 16.536 9 17l.464-3.536z" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Pagination: Vorige, paginanummers en Volgende --}}
                <div class="mt-4 flex gap-2">
                    @if ($pagina > 1)
                        <a href="{{ route('leveranciers.wijzigen.index', ['pagina' => $pagina - 1]) }}"
                            class="border border-black px-3 py-1 hover:bg-gray-100">Vorige</a>
                    @endif

                    @for ($i = 1; $i <= $aantalPaginas; $i++)
                        {{-- De huidige pagina krijgt een grijze achtergrond --}}
                        <a href="{{ route('leveranciers.wijzigen.index', ['pagina' => $i]) }}"
                            class="border border-black px-3 py-1 {{ $i === $pagina ? 'bg-gray-300' : 'hover:bg-gray-100' }}">{{ $i }}</a>
                    @endfor

                    @if ($pagina < $aantalPaginas)
                        <a href="{{ route('leveranciers.wijzigen.index', ['pagina' => $pagina + 1]) }}"
                            class="border border-black px-3 py-1 hover:bg-gray-100">Volgende</a>
                    @endif
                </div>

                {{-- Home-knop --}}
                <x-terug-knoppen />

            </div>
        </div>
    </div>
</x-app-layout>