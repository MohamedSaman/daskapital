{{-- Breadcrumb, H1 and intro for inner pages. $crumbs: [['label' => ..., 'url' => ...|null], ...] after Home. --}}
@props(['title', 'intro' => null, 'crumbs' => []])

<nav aria-label="Breadcrumb" class="text-sm text-slate-500">
    <a href="{{ route('home') }}" class="hover:text-brand-teal-deep">Home</a>
    @foreach($crumbs as $crumb)
        <span class="mx-1.5" aria-hidden="true">/</span>
        @if($crumb['url'] ?? null)
            <a href="{{ $crumb['url'] }}" class="hover:text-brand-teal-deep">{{ $crumb['label'] }}</a>
        @else
            <span aria-current="page" class="text-slate-700">{{ $crumb['label'] }}</span>
        @endif
    @endforeach
</nav>

<h1 class="mt-6 font-serif text-4xl font-medium tracking-tight sm:text-5xl">{{ $title }}</h1>

@if($intro)
    <p class="mt-5 max-w-2xl text-lg leading-relaxed text-slate-600">{{ \App\Support\Copy::mark($intro) }}</p>
@endif
