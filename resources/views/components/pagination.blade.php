{{-- Pagination onder een tabel: Vorige, paginanummers en Volgende --}}
{{-- route = naam van de route, parameters = extra gegevens voor de url (bijv. het id van de leverancier) --}}
@props(['pagina', 'aantalPaginas', 'route', 'parameters' => []])

<div class="mt-4 flex gap-2">
    @if ($pagina > 1)
        <a href="{{ route($route, array_merge($parameters, ['pagina' => $pagina - 1])) }}"
            class="border border-black px-3 py-1 hover:bg-gray-100">Vorige</a>
    @endif

    @for ($i = 1; $i <= $aantalPaginas; $i++)
        {{-- De huidige pagina krijgt een grijze achtergrond --}}
        <a href="{{ route($route, array_merge($parameters, ['pagina' => $i])) }}"
            class="border border-black px-3 py-1 {{ $i === $pagina ? 'bg-gray-300' : 'hover:bg-gray-100' }}">{{ $i }}</a>
    @endfor

    @if ($pagina < $aantalPaginas)
        <a href="{{ route($route, array_merge($parameters, ['pagina' => $pagina + 1])) }}"
            class="border border-black px-3 py-1 hover:bg-gray-100">Volgende</a>
    @endif
</div>
