<?php

namespace App\Http\Controllers;

use App\Data\CorporateProfile;
use App\Models\Post;
use App\Support\IndustryPhoto;
use Illuminate\Http\Response;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'services' => CorporateProfile::services(),
            'sectors' => CorporateProfile::sectors(),
            'whyChooseUs' => CorporateProfile::whyChooseUs(),
            'howWeWork' => CorporateProfile::howWeWork(),
            'posts' => Post::published()->limit(3)->get(),
        ]);
    }

    public function about(): View
    {
        // The header photo appears once public/images/about/office.webp is added.
        $officePhoto = config('daskapital.about_photo_path', public_path('images/about/office.webp'));
        [$width, $height] = is_file($officePhoto) ? (getimagesize($officePhoto) ?: [1200, 800]) : [null, null];

        return view('pages.about', [
            'officePhoto' => $width ? ['src' => 'images/about/office.webp', 'width' => $width, 'height' => $height] : null,
            'howWeWork' => CorporateProfile::howWeWork(),
        ]);
    }

    public function servicesIndex(): View
    {
        return view('pages.services.index', [
            'services' => CorporateProfile::services(),
            'howWeWork' => CorporateProfile::howWeWork(),
        ]);
    }

    public function serviceShow(string $slug): View
    {
        $service = CorporateProfile::findServiceBySlug($slug);
        abort_if($service === null, 404);

        // Each related link gets the icon of the service or industry it points to.
        $icons = collect(CorporateProfile::services())->mapWithKeys(fn ($s) => ['/services/'.$s['slug'] => $s['icon']])
            ->merge(collect(CorporateProfile::sectors())->mapWithKeys(fn ($s) => ['/industries/'.$s['slug'] => $s['icon']]));

        return view('pages.services.show', [
            'service' => $service,
            'related' => array_map(fn ($link) => $link + ['icon' => $icons[$link['path']] ?? 'chevron-right'], $service['related'] ?? []),
        ]);
    }

    public function sectorsIndex(): View
    {
        return view('pages.sectors.index', [
            'sectors' => CorporateProfile::sectors(),
        ]);
    }

    public function sectorShow(string $slug): View
    {
        $sector = CorporateProfile::findSectorBySlug($slug);
        abort_if($sector === null, 404);

        // The services that fit this industry, in the order listed for it.
        $byKey = array_column(CorporateProfile::services(), null, 'id');
        $services = array_values(array_filter(array_map(fn (string $key) => $byKey[$key] ?? null, $sector['serviceKeys'] ?? [])));

        return view('pages.sectors.show', [
            'sector' => $sector,
            'services' => $services,
            'photo' => IndustryPhoto::header($sector),
            'otherSectors' => array_values(array_filter(CorporateProfile::sectors(), fn ($s) => $s['slug'] !== $sector['slug'])),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'services' => CorporateProfile::services(),
        ]);
    }

    public function thankYou(): View
    {
        return view('pages.thank-you', [
            'fromBooking' => in_array(session('enquiry_source'), ['book-assessment', 'quick-booking'], true),
        ]);
    }

    public function process(): View
    {
        return view('pages.process', [
            'howWeWork' => CorporateProfile::howWeWork(),
        ]);
    }

    public function insightsIndex(): View
    {
        return view('pages.insights.index', [
            'posts' => Post::published()->get(),
        ]);
    }

    public function insightShow(string $slug): View
    {
        $post = Post::published()->where('slug', $slug)->first();
        abort_if($post === null, 404);

        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->limit(3)
            ->get();

        return view('pages.insights.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    public function sitemap(): Response
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('services.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('sectors.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('process'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('insights.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('contact'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('book-assessment'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('privacy-policy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        foreach (CorporateProfile::services() as $service) {
            $urls[] = [
                'loc' => route('services.show', $service['slug']),
                'priority' => '0.9',
                'changefreq' => 'monthly',
            ];
        }

        foreach (CorporateProfile::sectors() as $sector) {
            $urls[] = [
                'loc' => route('sectors.show', $sector['slug']),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ];
        }

        foreach (Post::published()->get() as $post) {
            $urls[] = [
                'loc' => route('insights.show', $post->slug),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ];
        }

        return response()
            ->view('pages.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
