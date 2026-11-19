<x-app-layout>
    {{-- Melding na het opslaan (groen = gelukt, rood = fout) --}}
    @if (session('succes'))
        <x-popup type="succes">{{ session('succes') }}</x-popup>
    @elseif (session('fout'))
        <x-popup type="fout">{{ session('fout') }}</x-popup>
    @endif

    {{-- Na een melding: na 3 seconden door naar Leverancier Details --}}
    @if (session('succes') || session('fout'))
        <script>
            setTimeout(function () {
                window.location.href = "{{ route('leveranciers.wijzigen.show', $leverancier->Id) }}";
            }, 3000);
        </script>
    @endif

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 max-w-xl">

                <h1 class="text-2xl font-normal mb-6"><u>{{ $title }}</u></h1>

                <form method="POST" action="{{ route('leveranciers.wijzigen.update', $leverancier->Id) }}">
                    @csrf
                    @method('PUT')

                    @php
                        // Alle velden van het formulier: naam in het formulier => [label, huidige waarde]
                        $velden = [
                            'naam'              => ['Naam', $leverancier->Naam],
                            'contactpersoon'    => ['Contactpersoon', $leverancier->ContactPersoon],
                            'leveranciernummer' => ['Leveranciernummer', $leverancier->LeverancierNummer],
                            'mobiel'            => ['Mobiel', $leverancier->Mobiel],
                            'straat'            => ['Straatnaam', $leverancier->Straat],
                            'huisnummer'        => ['Huisnummer', $leverancier->Huisnummer],
                            'postcode'          => ['Postcode', $leverancier->Postcode],
                            'stad'              => ['Stad', $leverancier->Stad],
                        ];
                    @endphp

                    {{-- Voor elk veld een label en een invoerveld met de huidige waarde --}}
                    @foreach ($velden as $naam => [$label, $waarde])
                        <div class="mb-3 flex items-center gap-4">
                            <label for="{{ $naam }}" class="w-44">{{ $label }}:</label>
                            <div class="flex-1">
                                <input type="text" id="{{ $naam }}" name="{{ $naam }}"
                                    value="{{ old($naam, $waarde) }}"
                                    class="w-full border border-black p-1">
                                @error($naam)
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    @endforeach

                    {{-- Links Sla op, rechts Home en Terug --}}
                    <div class="flex justify-between items-end">
                        <button type="submit" class="mt-6 border border-black px-4 py-1 hover:bg-gray-100">Sla op</button>

                        <x-terug-knoppen :terug="route('leveranciers.wijzigen.show', $leverancier->Id)" />
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>