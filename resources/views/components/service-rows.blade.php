{{-- Services as ruled rows: name, one line, link. --}}
@props(['services', 'level' => 'h3'])

<ul class="divide-y divide-rule border-y border-rule">
    @foreach($services as $service)
        <li class="grid grid-cols-1 gap-2 py-6 md:grid-cols-12 md:items-baseline md:gap-8">
            <{{ $level }} class="font-serif text-xl font-medium md:col-span-4">
                <a href="{{ route('services.show', $service['slug']) }}" class="hover:text-brand-teal-deep">{{ $service['title'] }}</a>
            </{{ $level }}>
            <p class="text-base leading-relaxed text-slate-600 md:col-span-5">{{ $service['summary'] ?? $service['tagline'] }}</p>
            <a href="{{ route('services.show', $service['slug']) }}" class="text-sm font-semibold text-brand-teal-deep underline decoration-brand-teal/50 underline-offset-4 hover:decoration-current md:col-span-3 md:text-right">
                {{ $service['linkLabel'] ?? $service['shortTitle'] }}
            </a>
        </li>
    @endforeach
</ul>
