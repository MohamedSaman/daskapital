{{--
    Services, in two variants.
    rows (default): ruled rows, icon and name, one line, link. Hover: page-white row, link shifts 4px.
        The hover fill and the rules share the same edges; from xl the name column is half the row so no name wraps.
    grid: one column below lg, 2 x 2 from lg, with 1px rules only between blocks (no card boxes).
        Each block: tinted icon square, name, description, link; 32px padding; hover fills the whole block white
        (both uses sit on a page-white background). On a white section pass tone="white": the hover is page-white.
--}}
@props(['services', 'level' => 'h3', 'variant' => 'rows', 'tone' => 'page'])

@if($variant === 'grid')
    <ul class="service-grid grid grid-cols-1 lg:grid-cols-2">
        @foreach($services as $service)
            <li @class([
                'service-block group border-rule p-8 transition-colors',
                'hover:bg-white' => $tone === 'page',
                'hover:bg-page' => $tone === 'white',
                'border-t' => ! $loop->first,
                'lg:border-t-0' => $loop->index === 1,
                'lg:border-r' => $loop->index % 2 === 0,
            ])>
                <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-brand-teal/12" aria-hidden="true">
                    <x-icon :name="$service['icon'] ?? 'file-text'" class="h-6 w-6 text-brand-teal-deep" />
                </span>
                <{{ $level }} class="mt-5 type-h3">
                    <a href="{{ route('services.show', $service['slug']) }}" class="hover:text-brand-teal-deep">{{ $service['title'] }}</a>
                </{{ $level }}>
                <p class="mt-3 text-base text-slate-600">{{ $service['summary'] ?? $service['tagline'] }}</p>
                <a href="{{ route('services.show', $service['slug']) }}" class="mt-4 inline-block text-sm font-semibold text-brand-teal-deep underline decoration-brand-teal/50 underline-offset-4 group-hover:translate-x-1 hover:decoration-current motion-safe:transition-transform">
                    {{ $service['linkLabel'] ?? $service['shortTitle'] }}
                </a>
            </li>
        @endforeach
    </ul>
@else
    <ul class="divide-y divide-rule border-y border-rule">
        @foreach($services as $service)
            <li class="service-row group grid grid-cols-1 gap-3 px-4 py-6 transition-colors hover:bg-page md:grid-cols-12 md:gap-8">
                <{{ $level }} class="type-h3 flex items-start gap-3 md:col-span-5 xl:col-span-6 xl:text-[22px]">
                    <x-icon :name="$service['icon'] ?? 'file-text'" class="mt-1 h-6 w-6 shrink-0 text-brand-teal" />
                    <a href="{{ route('services.show', $service['slug']) }}" class="hover:text-brand-teal-deep">{{ $service['title'] }}</a>
                </{{ $level }}>
                <div class="md:col-span-7 xl:col-span-6">
                    <p class="text-base text-slate-600">{{ $service['summary'] ?? $service['tagline'] }}</p>
                    <a href="{{ route('services.show', $service['slug']) }}" class="mt-3 inline-block text-sm font-semibold text-brand-teal-deep underline decoration-brand-teal/50 underline-offset-4 group-hover:translate-x-1 hover:decoration-current motion-safe:transition-transform">
                        {{ $service['linkLabel'] ?? $service['shortTitle'] }}
                    </a>
                </div>
            </li>
        @endforeach
    </ul>
@endif
