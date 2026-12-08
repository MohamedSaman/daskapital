<?php

namespace App\Data;

use App\Models\Sector;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CorporateProfile
{
    public const ENTITY_NAME = 'Das Kapital Limited';

    public const BRAND_NAME = self::ENTITY_NAME;

    /** Short form, only where space is tight: page titles, the text logo, the hero report header. */
    public const SHORT_NAME = 'Das Kapital';

    public const ADDRESS = 'P.O. Box 414, Vision City, Waigani, Port Moresby, Papua New Guinea';

    public const PHONE = '+675 7538 8212';

    public const PHONE_URI = 'tel:+67575388212';

    public const EMAIL = 'daskapitalltd@gmail.com';

    public const MISSION = 'To empower Papua New Guinean businesses including SMEs with accurate, real-time, cloud-based financial information and AI-aided insights, so business owners can make faster, better-informed decisions and spend less time chasing spreadsheets.';

    public const VISION = "To be Papua New Guinea's leading cloud bookkeeping and financial analytics partner, recognised for making modern accounting technology accessible, affordable, and genuinely useful for local businesses.";

    public static function setting(string $key, string $default = ''): string
    {
        try {
            if (Schema::hasTable('site_settings')) {
                return SiteSetting::getValue($key, $default) ?: $default;
            }
        } catch (Throwable) {
        }

        return $default;
    }

    /**
     * Core service pillars (DB-backed with cached fallback).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function services(): array
    {
        try {
            if (Schema::hasTable('services')) {
                $cached = Cache::remember('dk_services', 3600, function () {
                    return Service::query()
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->get()
                        ->map(fn (Service $service) => $service->toViewArray())
                        ->all();
                });

                if ($cached !== []) {
                    return $cached;
                }
            }
        } catch (Throwable) {
        }

        return self::defaultServices();
    }

    /**
     * The four services, worded as in COPY.md (client-approved copy, v1).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaultServices(): array
    {
        return [
            [
                'id' => 'cloud-bookkeeping',
                'slug' => 'cloud-bookkeeping-png',
                'code' => '01',
                'title' => 'Cloud bookkeeping',
                'shortTitle' => 'Cloud bookkeeping',
                'icon' => 'cloud',
                // No photo: the previous one showed US tax forms.
                'image' => '',
                'fallbackImage' => '',
                'imageAlt' => '',
                'summary' => 'Your books kept current in Xero, with bank reconciliations, payables, receivables, payroll and GST support.',
                'linkLabel' => 'Read about cloud bookkeeping',
                'tagline' => 'Accurate, up-to-date books kept directly in Xero or your cloud accounting system, so you always know where your business stands. For owners who are behind on their books, or tired of doing them themselves.',
                'badge' => '',
                'seoTitle' => 'Cloud bookkeeping in Port Moresby and PNG | Das Kapital',
                'seoDescription' => 'Books kept current in Xero on a daily, weekly or monthly cycle, with payroll, GST and reconciliations handled.',
                'highlights' => [],
                'deliverables' => [
                    'Daily, weekly or monthly bookkeeping in Xero and other cloud platforms',
                    'Bank feed setup and reconciliations',
                    'Accounts payable and receivable',
                    'Payroll processing and compliance support',
                    'Chart of accounts design and clean-up',
                    'GST and statutory reporting support',
                ],
                'outcomes' => [
                    'Reconciled accounts on the cycle you choose',
                    'A monthly profit and loss statement and balance sheet',
                    'A short note on anything that needs your attention',
                ],
                'faqs' => [
                    ['q' => 'Do I need to be on Xero already?', 'a' => 'No. If you use spreadsheets or other software, we move you onto Xero first. See Xero setup and migration.'],
                    ['q' => 'How often will you update my books?', 'a' => 'Daily, weekly or monthly. We agree the cycle with you, based on how many transactions you have and how often you need reports.'],
                    ['q' => 'Can you help with GST?', 'a' => 'Yes. We keep your records ready for GST and statutory reporting, and support you with your returns.'],
                    ['q' => 'Do you process payroll?', 'a' => 'Yes. Payroll processing and compliance support are part of the service.'],
                    ['q' => 'How do you keep my data confidential?', 'a' => 'We follow strict confidentiality procedures and work inside secure cloud systems. [To confirm: specific security measures]'],
                    ['q' => 'What does it cost?', 'a' => 'It depends on your transaction volume and how often you need your books updated. We give you a quote after the assessment. [To confirm: pricing approach]'],
                ],
                'related' => [
                    ['label' => 'AI-aided financial analytics', 'path' => '/services/ai-financial-analytics'],
                    ['label' => 'Retail, trade and services', 'path' => '/industries/retail-trade-services-png'],
                ],
            ],
            [
                'id' => 'ai-analytics',
                'slug' => 'ai-financial-analytics',
                'code' => '02',
                'title' => 'AI-aided financial analytics',
                'shortTitle' => 'AI-aided financial analytics',
                'icon' => 'bar-chart-3',
                'image' => '/images/services/ai-analytics.webp',
                'fallbackImage' => '/images/services/ai-analytics.jpg',
                'imageAlt' => 'A laptop showing charts on a reporting dashboard',
                'summary' => 'Reports and dashboards that show cash flow, trends and anything unusual, explained in plain language.',
                'linkLabel' => 'Read about financial analytics',
                'tagline' => 'We use AI tools on your accounting data to produce clear reports, and our team checks and explains them. You get the numbers that matter, and what they mean for your business.',
                'badge' => '',
                'seoTitle' => 'Management reports and cash flow forecasts | Das Kapital',
                'seoDescription' => 'Reports, dashboards and cash flow forecasts built on your Xero data, with a plain-language summary every month.',
                'highlights' => [],
                'deliverables' => [
                    'Management reports and performance dashboards',
                    'Cash flow monitoring, trends and forecasts',
                    'Automatic checks for unusual transactions and variances',
                    'KPIs that fit your industry',
                    'Plain-language summaries for non-accountants',
                    'Scenario planning and budget-versus-actual analysis',
                ],
                'outcomes' => [],
                'faqs' => [
                    ['q' => 'What does "AI-aided" mean?', 'a' => 'Software reviews your transactions to spot trends, duplicates and unusual entries faster than a person could. Our team checks the results before they reach you.'],
                    ['q' => 'Do I need to change my accounting software?', 'a' => 'It works with Xero and other cloud accounting platforms. If your books are not in the cloud yet, we start with setup and migration.'],
                    ['q' => 'What will the reports look like?', 'a' => 'A monthly report with your key figures and a one-page summary in plain English. [To confirm: sample report to show here]'],
                    ['q' => 'Is my data shared with AI companies?', 'a' => '[To confirm: which AI tools are used and how client data is handled]'],
                ],
                'related' => [
                    ['label' => 'Cloud bookkeeping', 'path' => '/services/cloud-bookkeeping-png'],
                    ['label' => 'Advisory and outsourced support', 'path' => '/services/advisory-outsourced-support'],
                ],
            ],
            [
                'id' => 'setup-migration',
                'slug' => 'xero-setup-migration',
                'code' => '03',
                'title' => 'Xero setup and migration',
                'shortTitle' => 'Xero setup and migration',
                'icon' => 'refresh-cw',
                'image' => '/images/services/setup-migration.webp',
                'fallbackImage' => '/images/services/setup-migration.jpg',
                'imageAlt' => 'A team working on laptops around a shared table',
                'summary' => 'We move you from spreadsheets or older software onto Xero, set up bank feeds and train your staff.',
                'linkLabel' => 'Read about Xero setup',
                'tagline' => 'End-to-end help moving your business onto Xero or another cloud platform, or getting more out of the system you already use.',
                'badge' => '',
                'seoTitle' => 'Xero setup and migration in PNG | Das Kapital',
                'seoDescription' => 'Move from spreadsheets or older software onto Xero, with bank feeds, apps and staff training set up for you.',
                'highlights' => [],
                'deliverables' => [
                    'Needs assessment and platform recommendation',
                    'Migration from manual records or older software',
                    'System setup, apps and integrations',
                    'Bank feed setup',
                    'Staff training and ongoing support',
                ],
                'outcomes' => [],
                'faqs' => [
                    ['q' => 'How long does a move to Xero take?', 'a' => 'It depends on how many years of records you have and how clean they are. [To confirm: typical timeframe]'],
                    ['q' => 'Which systems can you move us from?', 'a' => 'Manual records, spreadsheets and older accounting software. [To confirm: named systems, for example MYOB or QuickBooks]'],
                    ['q' => 'Can my bank account connect to Xero?', 'a' => 'Kina Bank offers a Xero bank feed for its business customers. [To confirm: other PNG banks you can connect]'],
                    ['q' => 'Will my staff need training?', 'a' => "Yes, and it's included. We train your team on the tasks they'll do day to day."],
                ],
                'related' => [
                    ['label' => 'Cloud bookkeeping', 'path' => '/services/cloud-bookkeeping-png'],
                    ['label' => 'Start-ups and growing businesses', 'path' => '/industries/startups-moving-off-manual-books-png'],
                ],
            ],
            [
                'id' => 'advisory-support',
                'slug' => 'advisory-outsourced-support',
                'code' => '04',
                'title' => 'Advisory and outsourced support',
                'shortTitle' => 'Advisory and outsourced support',
                'icon' => 'compass',
                'image' => '/images/services/advisory-support.webp',
                'fallbackImage' => '/images/services/advisory-support.jpg',
                'imageAlt' => 'Two colleagues celebrating at a desk with a laptop and reports',
                'summary' => "Budgets, forecasts and a finance team you don't have to hire.",
                'linkLabel' => 'Read about advisory support',
                'tagline' => 'Practical advice that helps you act on your numbers, and a finance function you can hand over instead of hiring.',
                'badge' => '',
                'seoTitle' => 'Outsourced accounting and advisory in PNG | Das Kapital',
                'seoDescription' => 'Budgets, forecasts, performance reviews and an outsourced finance function for growing businesses in PNG.',
                'highlights' => [],
                'deliverables' => [
                    'Financial planning, budgeting and forecasting',
                    'An outsourced finance function for growing businesses',
                    'Business performance reviews',
                    'Access to our wider services: tax, import and export, and business advisory',
                    'Advice on digital systems: technology choices, cybersecurity, and data and AI',
                ],
                'outcomes' => [],
                'faqs' => [
                    ['q' => 'How is this different from bookkeeping?', 'a' => 'Bookkeeping keeps your records current. Advisory and outsourced support goes further: budgets, forecasts, reports for your board or donors, and advice on decisions.'],
                    ['q' => 'Can you help with tax?', 'a' => 'Yes, through our wider tax and advisory services.'],
                    ['q' => 'Do you work with businesses outside Port Moresby?', 'a' => 'Yes. Because we work in the cloud, we can support businesses anywhere in Papua New Guinea.'],
                ],
                'related' => [
                    ['label' => 'AI-aided financial analytics', 'path' => '/services/ai-financial-analytics'],
                    ['label' => 'NGOs and not-for-profits', 'path' => '/industries/ngos-not-for-profit-png'],
                ],
            ],
        ];
    }

    /**
     * Database columns for one default service (seeder and copy migration).
     *
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    public static function serviceRow(array $item): array
    {
        return [
            'slug' => $item['slug'],
            'code' => $item['code'],
            'title' => $item['title'],
            'short_title' => $item['shortTitle'],
            'icon' => $item['icon'],
            'image' => $item['image'],
            'fallback_image' => $item['fallbackImage'],
            'image_alt' => $item['imageAlt'],
            'summary' => $item['summary'],
            'link_label' => $item['linkLabel'],
            'tagline' => $item['tagline'],
            'badge' => $item['badge'],
            'seo_title' => $item['seoTitle'],
            'seo_description' => $item['seoDescription'],
            'highlights' => $item['highlights'],
            'deliverables' => $item['deliverables'],
            'outcomes' => $item['outcomes'],
            'faqs' => $item['faqs'],
            'related' => $item['related'],
        ];
    }

    /**
     * PNG Industry Sectors (DB-backed with cached fallback).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function sectors(): array
    {
        try {
            if (Schema::hasTable('sectors')) {
                $cached = Cache::remember('dk_sectors', 3600, function () {
                    return Sector::query()
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->get()
                        ->map(fn (Sector $sector) => $sector->toViewArray())
                        ->all();
                });

                if ($cached !== []) {
                    return $cached;
                }
            }
        } catch (Throwable) {
        }

        return array_map(fn (array $sector) => $sector + ['seoDescription' => self::sectorSeoDescription($sector)], self::defaultSectors());
    }

    /**
     * The seven industries, worded as in COPY.md. "description" is the focus
     * line from the industries table; pain points are plain-language
     * rewrites approved on 7 December 2026.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaultSectors(): array
    {
        return [
            [
                'id' => 'retail',
                'slug' => 'retail-trade-services-png',
                'name' => 'Retail, trade and services',
                'shortName' => 'Retail, trade and services',
                'description' => 'Point-of-sale records, stock, daily bank reconciliations and margins',
                'icon' => 'store',
                'kpiFocus' => '',
                'image' => '/images/sectors/retail.webp',
                'fallbackImage' => '/images/sectors/retail.jpg',
                'seoTitle' => 'Bookkeeping for retail and trade in PNG | Das Kapital',
                'painPoints' => [
                    "Cash and EFTPOS takings that don't match what reaches the bank",
                    'Slow-moving stock tying up cash',
                    'GST worked out by hand, branch by branch',
                ],
                'serviceKeys' => ['cloud-bookkeeping', 'ai-analytics'],
            ],
            [
                'id' => 'import-export',
                'slug' => 'import-export-businesses-png',
                'name' => 'Import and export',
                'shortName' => 'Import and export',
                'description' => 'Landed costs, exchange rates and supplier payments',
                'icon' => 'ship',
                'kpiFocus' => '',
                'image' => '/images/sectors/import-export.webp',
                'fallbackImage' => '/images/sectors/import-export.jpg',
                'seoTitle' => 'Bookkeeping for import and export in PNG | Das Kapital',
                'painPoints' => [
                    'Exchange-rate swings that hide your real margin',
                    'Freight, customs duty and wharf charges not allocated to the goods',
                    'No clear view of what you owe overseas suppliers, and when',
                ],
                'serviceKeys' => ['cloud-bookkeeping', 'ai-analytics', 'advisory-support'],
            ],
            [
                'id' => 'professional',
                'slug' => 'professional-practices-consultancies-png',
                'name' => 'Professional practices and consultancies',
                'shortName' => 'Professional practices',
                'description' => 'Billable time, unpaid invoices and cash flow',
                'icon' => 'briefcase',
                'kpiFocus' => '',
                'image' => '/images/sectors/professional.webp',
                'fallbackImage' => '/images/sectors/professional.jpg',
                'seoTitle' => 'Bookkeeping for professional firms in PNG | Das Kapital',
                'painPoints' => [
                    'Invoices going out late and clients paying later',
                    "Time records that don't connect to your accounts",
                    'No clear view of which clients or services make money',
                ],
                'serviceKeys' => ['cloud-bookkeeping', 'ai-analytics'],
            ],
            [
                'id' => 'hospitality',
                'slug' => 'hospitality-tourism-operators-png',
                'name' => 'Hospitality and tourism',
                'shortName' => 'Hospitality and tourism',
                'description' => 'Seasonal cash flow, payroll and supplier costs',
                'icon' => 'palmtree',
                'kpiFocus' => '',
                'image' => '/images/sectors/hospitality.webp',
                'fallbackImage' => '/images/sectors/hospitality.jpg',
                'seoTitle' => 'Bookkeeping for hospitality and tourism in PNG | Das Kapital',
                'painPoints' => [
                    'Big cash swings between busy and quiet seasons',
                    'Food, drink and casual staff costs creeping up',
                    'Booking-platform payouts that are hard to match, sometimes in more than one currency',
                ],
                'serviceKeys' => ['cloud-bookkeeping', 'ai-analytics'],
            ],
            [
                'id' => 'ngos',
                'slug' => 'ngos-not-for-profit-png',
                'name' => 'NGOs and not-for-profits',
                'shortName' => 'NGOs and not-for-profits',
                'description' => 'Grant tracking, donor reporting and audit readiness',
                'icon' => 'heart-handshake',
                'kpiFocus' => '',
                'image' => '/images/sectors/ngos.webp',
                'fallbackImage' => '/images/sectors/ngos.jpg',
                'seoTitle' => 'Bookkeeping for NGOs in PNG | Das Kapital',
                'painPoints' => [
                    'Expenses typed again into a separate spreadsheet for each donor',
                    'The risk of over- or under-spending a restricted budget',
                    'Audit preparation that takes far too long',
                ],
                'serviceKeys' => ['cloud-bookkeeping', 'advisory-support'],
            ],
            [
                'id' => 'agriculture',
                'slug' => 'agriculture-businesses-png',
                'name' => 'Agriculture',
                'shortName' => 'Agriculture',
                'description' => 'Seasonal income, input costs and cash planning across the year',
                'icon' => 'sprout',
                'kpiFocus' => '',
                'image' => '/images/sectors/agriculture.webp',
                'fallbackImage' => '/images/sectors/agriculture.jpg',
                'seoTitle' => 'Bookkeeping for agriculture in PNG | Das Kapital',
                'painPoints' => [
                    'Paying for inputs long before harvest money comes in',
                    'Many small payments to growers and suppliers',
                    'Little view of remote sites from Port Moresby or overseas',
                ],
                'serviceKeys' => ['cloud-bookkeeping', 'ai-analytics'],
            ],
            [
                'id' => 'startups',
                'slug' => 'startups-moving-off-manual-books-png',
                'name' => 'Start-ups and growing businesses',
                'shortName' => 'Start-ups and growing businesses',
                'description' => 'Moving off manual books and setting up properly from the start',
                'icon' => 'rocket',
                'kpiFocus' => '',
                'image' => '/images/sectors/startups.webp',
                'fallbackImage' => '/images/sectors/startups.jpg',
                'seoTitle' => 'Bookkeeping for start-ups in PNG | Das Kapital',
                'painPoints' => [
                    'Receipts and invoices scattered across spreadsheets and email',
                    'Not knowing monthly spend, profit or tax owed',
                    'No clean statements to show a bank or partner',
                ],
                'serviceKeys' => ['setup-migration', 'cloud-bookkeeping'],
            ],
        ];
    }

    /**
     * "Retail, trade and services" -> "retail, trade and services", for use
     * mid-sentence. Names that start with an acronym keep their capitals.
     */
    public static function inSentence(string $name): string
    {
        return preg_match('/^[A-Z]{2,}/', $name) ? $name : lcfirst($name);
    }

    /**
     * Meta description format approved on 7 December 2026.
     *
     * @param  array<string, mixed>  $sector
     */
    public static function sectorSeoDescription(array $sector): string
    {
        return 'Bookkeeping for '.self::inSentence($sector['name']).' in Papua New Guinea: '.lcfirst($sector['description']).'.';
    }

    /**
     * Database columns for one default industry (seeder and copy migration).
     *
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    public static function sectorRow(array $item): array
    {
        return [
            'slug' => $item['slug'],
            'name' => $item['name'],
            'short_name' => $item['shortName'],
            'description' => $item['description'],
            'icon' => $item['icon'],
            'kpi_focus' => $item['kpiFocus'],
            'image' => $item['image'],
            'fallback_image' => $item['fallbackImage'],
            'seo_title' => $item['seoTitle'],
            'seo_description' => self::sectorSeoDescription($item),
            'pain_points' => $item['painPoints'],
            'service_keys' => $item['serviceKeys'],
        ];
    }

    /**
     * "Why businesses choose Das Kapital Limited".
     *
     * @return array<int, array<string, string>>
     */
    public static function whyChooseUs(): array
    {
        return [
            ['title' => 'A local team.', 'description' => 'Based in Port Moresby and backed by our accounting and advisory experience.'],
            ['title' => 'Built around cloud accounting.', 'description' => 'We specialise in Xero and other cloud platforms.'],
            ['title' => 'Numbers you can understand.', 'description' => 'Every report comes with a plain-language summary.'],
            ['title' => 'Your books, any time.', 'description' => 'Your accounts are current and available from anywhere.'],
            ['title' => 'Scaled to fit.', 'description' => 'From a one-person business to a growing team.'],
            ['title' => 'Confidential and secure.', 'description' => 'Strict confidentiality and secure cloud systems protect your data.'],
        ];
    }

    /**
     * The 5-step process: "description" for the home page, "what" and
     * "needs" for the /how-we-work table.
     *
     * @return array<int, array<string, string>>
     */
    public static function howWeWork(): array
    {
        return [
            ['title' => 'Discovery and assessment', 'description' => 'We review your current bookkeeping, systems and reporting needs.', 'what' => 'Review your current bookkeeping, systems and reporting needs', 'needs' => 'Access to your current records and a short call'],
            ['title' => 'Setup and migration', 'description' => 'We set up or clean up your Xero file, bank feeds and chart of accounts.', 'what' => 'Set up or clean up your Xero file, bank feeds and chart of accounts', 'needs' => 'Bank access approvals and past records'],
            ['title' => 'Ongoing bookkeeping', 'description' => 'We keep your books current on a daily, weekly or monthly cycle.', 'what' => 'Keep your books current on the cycle you choose', 'needs' => 'Receipts and invoices as they come in'],
            ['title' => 'Analytics and reporting', 'description' => 'You get reports and dashboards that show where your business stands.', 'what' => 'Send reports and dashboards with a plain-language summary', 'needs' => 'The questions you want answered'],
            ['title' => 'Advisory check-ins', 'description' => 'We meet regularly to walk through the numbers with you.', 'what' => 'Walk through the numbers with you regularly', 'needs' => 'Time for the check-in'],
        ];
    }

    public static function findServiceBySlug(string $slug): ?array
    {
        foreach (self::services() as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }

    public static function findSectorBySlug(string $slug): ?array
    {
        foreach (self::sectors() as $sector) {
            if ($sector['slug'] === $slug) {
                return $sector;
            }
        }

        return null;
    }
}
