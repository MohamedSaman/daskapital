{{-- Insight preview: one of the two places cards remain (the other is forms). --}}
@props(['post', 'level' => 'h3'])

<article class="flex flex-col rounded-lg border border-rule bg-white p-6">
    <p class="text-sm text-slate-500">
        {{ $post->category }} &middot; {{ $post->read_minutes }} min read
    </p>
    <{{ $level }} class="mt-3 font-serif text-xl font-medium leading-snug">
        <a href="{{ route('insights.show', $post->slug) }}" class="hover:text-brand-teal-deep">{{ $post->title }}</a>
    </{{ $level }}>
    <p class="mt-3 flex-1 text-sm leading-relaxed text-slate-600">{{ $post->excerpt }}</p>
    <time datetime="{{ $post->published_at?->toDateString() }}" class="mt-5 text-sm text-slate-500">{{ $post->published_at?->format('j M Y') }}</time>
</article>
