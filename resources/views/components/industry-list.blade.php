{{-- Industries as a two-column ruled list of links. --}}
@props(['sectors'])

<ul class="grid grid-cols-1 border-t border-rule sm:grid-cols-2 sm:gap-x-10">
    @foreach($sectors as $sector)
        <li class="border-b border-rule">
            <a href="{{ route('sectors.show', $sector['slug']) }}" class="block py-4 text-base font-medium text-slate-800 hover:text-brand-teal-deep">
                {{ $sector['shortName'] ?? $sector['name'] }}
            </a>
        </li>
    @endforeach
</ul>
