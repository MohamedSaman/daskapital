<?php

namespace App\Http\Controllers;

use App\Data\CorporateProfile;
use App\Models\Post;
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
            'faqs' => CorporateProfile::homeFaqs(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'whyChooseUs' => CorporateProfile::whyChooseUs(),
            'howWeWork' => CorporateProfile::howWeWork(),
        ]);
    }

    public function servicesIndex(): View
    {
        return view('pages.services.index', [
            'services' => CorporateProfile::services(),
        ]);
    }

    public function serviceShow(string $slug): View
    {
        $service = CorporateProfile::findServiceBySlug($slug);
        abort_if($service === null, 404);

        $otherServices = array_values(array_filter(
            CorporateProfile::services(),
            fn (array $item) => $item['slug'] !== $slug
        ));

        return view('pages.services.show', [
            'service' => $service,
            'otherServices' => $otherServices,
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

        $otherSectors = array_values(array_filter(
            CorporateProfile::sectors(),
            fn (array $item) => $item['slug'] !== $slug
        ));

        return view('pages.sectors.show', [
            'sector' => $sector,
            'otherSectors' => $otherSectors,
            'services' => CorporateProfile::services(),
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
            'fromBooking' => session('enquiry_source') === 'book-assessment',
        ]);
    }

    public function process(): View
    {
        return view('pages.process', [
            'howWeWork' => CorporateProfile::howWeWork(),
            'whyChooseUs' => CorporateProfile::whyChooseUs(),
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
